<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use DB;
use Exception;
use App\Models\Sale;
use App\Models\Unit;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Stock;
use App\Models\Company;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Warranty;
use App\Models\ColorStock;
use Illuminate\Support\Str;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use App\Imports\ProductImport;
use App\Models\DamageStock;
use App\Models\OpeningStock;
use App\Models\Product_serial;
use App\Models\ProductLedger;
use App\Models\PurchaseProduct;
use App\Models\SaleProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data   = Product::orderBy('product_name', 'asc')->get();
        return view('product.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $all_unit               = Unit::where('status', 1)->orderBy('unit_name', 'asc')->get();
        $all_category           = Category::where('status', 1)->orderBy('category_name', 'asc')->get();
        $all_brand      = Company::where('status', 1)->orderBy('company_name', 'asc')->get();
        $product_serial_info    = Product::orderBy('id', 'desc')->first();

        return view('product.create', compact('all_unit', 'all_category', 'all_brand', 'product_serial_info'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'company_id'       => 'required',
            'category_id'       => 'required',
            'unit_id'           => 'required',
            'product_name'      => 'required|unique:products',
            'purchase_price'    => 'required|numeric',
            'sale_price'        => 'required|numeric',
            'retail_price'      => 'required|numeric',
            'image'             => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048', // max 2MB
        ]);

        $latestId       = Product::lockForUpdate()->max('id');
        $nextId         = $latestId ? $latestId + 1 : 1;
        $productCode    = str_pad($nextId, 8, '0', STR_PAD_LEFT);

        // Keep incrementing until we find a unique product code
        while (Product::where('product_code', $productCode)->exists()) {
            $nextId++;
            $productCode = str_pad($nextId, 8, '0', STR_PAD_LEFT);
        }

        $inputs             = $request->all();
        $inputs['product_code']   = $productCode;
        $inputs['status']   = 1;
        $inputs['user_id']  = Auth::id();

        if ($request->image) {
            $image_name = Str::slug($request->product_name) . '-' . time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/product/'), $image_name);
            $inputs['image'] = $image_name;
        }

        Product::create($inputs);

        return back()->with('success', 'Thanks! Proudct Add Successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $all_unit       = Unit::where('status', 1)->orderBy('unit_name', 'asc')->get();
        $all_category   = Category::where('status', 1)->orderBy('category_name', 'asc')->get();
        $all_brand      = Company::where('status', 1)->orderBy('company_name', 'asc')->get();
        $info           = Product::find($id);


        return view('product.edit', compact('all_unit', 'all_category', 'all_brand', 'info'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'company_id'       => 'required',
            'category_id'       => 'required',
            'unit_id'           => 'required',
            'product_name'      => 'required|unique:products,product_name,' . $id,
            'purchase_price'    => 'required|numeric',
            'sale_price'        => 'required|numeric',
            'retail_price'      => 'required|numeric',
            'image'             => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048', // max 2MB
        ]);

        $info               = Product::find($id);
        $inputs             = $request->all();
        if ($request->image) {

            if ($info->image) {
                $image_link = "public/images/product/" . $info->image;

                if (file_exists($image_link)) {
                    unlink($image_link);
                }
            }

            $image_name = Str::slug($request->product_name) . '-' . time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/product/'), $image_name);
            $inputs['image'] = $image_name;
        }
        $info->update($inputs);


        $stock_data                     = array();
        $stock_data['sale_price']       = $info->sale_price;
        DB::table('stocks')->where('product_id', $id)->update($stock_data);

        // $stock_info         = Stock::where('product_id', $id)->first();

        // if ($stock_info) {
        //     $stock_info->purchase_price = $purchase_price;
        //     $stock_info->save();
        // }

        return redirect()->route('product.index')->with('success', 'Thanks! Proudct Update Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $company = Product::find($id);
        if (!$company) {
            return redirect()->route('product.index')->with('failed', 'Company not found.');
        }
        $relations = [
            'sale_product',
            'purchase_products',
            'opstock',
            'damage_stock',
            'stock',
        ];

        foreach ($relations as $relation) {
            if ($company->$relation()->exists()) {
                return redirect()->route('product.index')
                    ->with('failed', "Cannot delete product because it has associated {$relation}.");
            }
        }
        $company->delete();
        return redirect()->route('product.index')->with('success', 'Product deleted successfully.');
    }

    public function changeproductstatus(Request $request)
    {
        $id = $request->id;

        $product_info = Product::find($id);
        if ($product_info->status == 1) {
            $product_info->status = 2;
        } else {
            $product_info->status = 1;
        }
        $product_info->save();

        return "success";
    }

    public function productcolors($id)
    {
        $product_info = Product::with('product_color')->find($id);
        $all_color    = Color::where('status', 1)->orderBy('color_name', 'asc')->get();

        return view('product.productcolors', compact('product_info', 'all_color'));
    }

    public function colorstore(Request $request)
    {
        $this->validate($request, [
            'color_id' => 'required'
        ]);

        $product_id = $request->product_id;
        $color_id   = $request->color_id;

        $check_count = ProductColor::where('product_id', $product_id)->where('color_id', $color_id)->count();
        if ($check_count > 0) {
            return back()->with('failed', 'Sorry! Color Already Exist For This Product.');
        }

        $inputs = $request->all();
        $inputs['status'] = 1;

        ProductColor::create($inputs);

        return back()->with('success', 'Thanks! Product Color Add Successfully.');
    }

    public function changeproductcolorstatus(Request $request)
    {
        $id             = $request->id;
        $product_info   = ProductColor::find($id);
        if ($product_info->status == 1) {
            $product_info->status = 2;
        } else {
            $product_info->status = 1;
        }
        $product_info->save();

        return "success";
    }

    public function getproductwisecolor(Request $request)
    {
        $product_id = $request->product_id;
        $all_colors = ProductColor::with('color')->where('product_id', $product_id)->where('status', 1)->get();
        $all_serial = Product_serial::where('product_id', $product_id)->where('status', 0)->get();
        $stock_info = Stock::where('product_id', $product_id)->first() ? Stock::where('product_id', $product_id)->first()->available_stock : 0;

        if (count($all_colors)) {
            $status = 1;
        } else {
            $status = 2;
        }

        if ($stock_info) {
            $stock_not_added = 1;
        } else {
            $stock_not_added = 2;
        }

        $data = [
            'status'     => $status,
            'all_colors' => $all_colors,
            'stock_info' => $stock_info,
            'stock_not_added' => $stock_not_added,
            'all_serial' => $all_serial,
        ];

        return response()->json($data);
    }


    public function getproductcolorwiseserial(Request $request)
    {
        $product_id = $request->product_id;
        $color_id   = $request->color_id;

        $all_serial     = Product_serial::where('product_id', $product_id)->where('color_id', $color_id)->where('status', 0)->get();
        $color_stock    = ColorStock::where('product_id', $product_id)->where('color_id', $color_id)->first();

        if ($color_stock) {
            $status = 1;
        } else {
            $status = 2;
        }

        $data = [
            'status'     => $status,
            'stock_info' => $color_stock,
            'all_serial' => $all_serial,
        ];

        return response()->json($data);
    }

    public function getserialdetails(Request $request)
    {
        $serial = $request->serial;

        $serial_info = Product_serial::with('product', 'color')->where('serial', $serial)->where('status', 0)->first();
        if ($serial_info) {
            $status = 1;
            $main_serial_data = $serial_info;
        } else {
            $status = 2;
            $main_serial_data = $serial_info;
        }

        $data = [
            'status' => $status,
            'main_data' => $main_serial_data
        ];

        return response()->json($data, 200);
    }

    public function checkcolorserial(Request $request)
    {
        $product_id = $request->product_id;
        $color_id   = $request->color_id;
        $all_serial = $request->arr;

        $explode_seiral = explode("\n", $all_serial);
        $not_matched    = array();

        foreach ($explode_seiral as $key => $value) {
            $check_count = Product_serial::where('product_id', $product_id)
                ->where('color_id', $color_id)
                ->where('serial', $value)
                ->where('status', 0)
                ->count();

            if ($check_count == 0) {
                $not_matched[] = $value;
            }
        }

        if (count($not_matched) > 0) {
            $status = count($not_matched);
        } else {
            $status = 2;
        }

        $data = [
            'status' => $status,
            'main_data' => implode(",", $not_matched)
        ];

        return response()->json($data, 200);
    }

    public function barcodegenerate()
    {
        $data = Product::orderBy('product_name', 'asc')->get();

        return view('product.barcodegenerate', compact('data'));
    }


    public function getproductbarcodegenerate(Request $request)
    {
        $product_id = $request->product_id;
        $color_id   = $request->color_id;
        $quantity   = $request->quantity;

        $product_info = Product::find($product_id);
        $color_info   = Color::where('id', $color_id)->first();

        return view('product.getproductbarcodegenerate', compact('product_info', 'color_info', 'product_id', 'color_id', 'quantity'));
    }

    public function printproductbarcodegenerate(Request $request)
    {
        $product_id = $request->product_id;
        $color_id   = $request->color_id;
        $quantity   = $request->quantity;

        $product_info = Product::find($product_id);
        $color_info   = Color::where('id', $color_id)->first();
        $settings       = Setting::first();

        return view('product.printproductbarcodegenerate', compact('product_info', 'color_info', 'product_id', 'color_id', 'quantity', 'settings'));
    }

    public function serialcheck()
    {
        return view('product.serialcheck');
    }

    public function getserialstatus(Request $request)
    {
        $serial_number = $request->serial_number;
        $serial_info = Product_serial::with('product', 'color', 'sale', 'purchase')->where('serial', $serial_number)->first();

        if ($serial_info) {
            return view('product.getserialstatus', compact('serial_info'));
        } else {
            echo "f1";
        }
    }


    public function serialproductcheck()
    {
        // $product_serials = Product_serial::where('status', 1)->get();
        // $not_in_sale_array = [];
        // foreach ($product_serials as $key => $value) {
        //     $sale_data_count = DB::table('delete_sale_products')->where('sale_id', $value->sale_id)->count();
        //     if($sale_data_count == 0){
        //         $not_in_sale_array[] = [
        //             'product_id'   => $value->product_id,  // Product number
        //             'color_id'     => $value->color_id // Corresponding color number
        //         ];
        //     }
        // }

        // // $serial_update              = array();
        // // $serial_update['status']    = 0;
        // // $serial_update['sale_id']    = null;
        // // $not_in_sale_products = Product_serial::whereIn('id', $not_in_sale_array)->update($serial_update);

        $stock_data = Stock::whereHas('product', function ($q) {
            $q->where('serial_status', 1);
        })->get();
        $sal = 1;
        foreach ($stock_data as $key => $stockvalue) {
            $total_serial_count     = Product_serial::where('product_id', $stockvalue->product_id)->where('status', 0)->count();
            $only_seiral            = Product_serial::where('product_id', $stockvalue->product_id)->where('status', 0)->pluck('serial')->toArray();
            $stock_seiral           = implode(", ", $only_seiral);

            if ($total_serial_count != $stockvalue->available_stock) {
                echo $sal++ . "  " . $stockvalue->product->product_name . " Product Code :" . $stockvalue->product->product_code . " Available Stock : " . $stockvalue->available_stock . " Serials :" . $stock_seiral . "<br/>";
            }
        }

        // $matches = [];

        // // Loop through first array
        // foreach ($not_in_sale_array as $item1) {
        //     // Loop through second array
        //     foreach ($match_stock_match as $item2) {
        //         // Check if product_id and color_id match
        //         if ($item1['product_id'] == $item2['product_id'] && $item1['color_id'] == $item2['color_id']) {
        //             // If they match, add to the matches array
        //             $matches[] = $item1;
        //         }
        //     }
        // }


        // foreach($matches as $key=>$matchvalue){
        //    $product_id  =  $matchvalue['product_id'];
        //    $color_id    = $matchvalue['color_id'];

        // //    echo $product_id." ".$color_id."<br/>";

        //    $match_data = DB::table('delete_sale_products')
        //     ->where('product_id', $product_id)
        //     ->where('color_id', $color_id)
        //     ->sum('quantity');

        //     $active_serial_count = Product_serial::where('product_id', $product_id)->where('color_id', $color_id)->where('status', 0)->count();
        //     $stock_info          = Stock::where('product_id', $product_id)->sum('available_stock');

        //     echo $active_serial_count." ".$match_data." ".$stock_info."<br />";
        // }


        $sale_delete_seiral = [];
        $not_match_seiral   = [];
        $sale_delete_data = DB::table('delete_sale_products')->whereNotNull('serial')->get();
        foreach ($sale_delete_data as $key => $value) {

            if ($value->serial) {
                if (strpos($value->serial, ",") !== false) {
                    $product_serial          = explode(",", $colorvalue->serial);

                    foreach ($product_serial as $key => $serialvalue) {
                        $check_count             = Product_serial::where('product_id', $value->product_id)
                            ->where('color_id', $value->color_id)
                            ->whereIn('serial', trim($serialvalue))
                            ->first();

                        if ($check_count) {
                            if ($check_count->status == 1 && $check_count->sale_id != $value->sale_id) {
                                $sale_delete_seiral[] = $serialvalue;
                            }
                        } else {
                            $not_match_seiral[] = $serialvalue;
                        }
                    }
                } else {
                    $check_counts             = Product_serial::where('product_id', $value->product_id)
                        ->where('color_id', $value->color_id)
                        ->where('serial', $value->serial)
                        ->first();


                    if ($check_counts) {
                        if ($check_counts->status == 1 && $check_counts->sale_id != $value->sale_id) {
                            $sale_delete_seiral[] = $value->serial;
                        }
                    } else {
                        $not_match_seiral[] = $value->serial;
                    }
                }
            }
        }

        // foreach ($sale_delete_seiral as $key => $deletevalue) {
        //     $serial_info    = Product_serial::where('serial', $deletevalue)->first();
        //     $product_stock  = Stock::where('product_id', $serial_info->product_id)->first();
        //     $active_seiral  = Product_serial::where('product_id', $product_stock->product_id)->where('status', 0)->get();
        //     if($active_seiral){
        //         $all_seiral = implode(',', $active_seiral->serial);
        //     }else{
        //         $all_seiral = "";
        //     }

        //     echo $product_stock->available_stock."All Serial : ".$all_seiral;

        //     $serial_info->status = 0;
        //     $serial_info->sale_id = null;
        //     $serial_info->save();


        //     $product_stocks = Stock::where('product_id', $serial_info->product_id)->first();
        //     $active_seirals  = Product_serial::where('product_id', $product_stock->product_id)->where('status', 0)->get();
        //     if($active_seirals){
        //         $all_seirals = implode(',', $active_seirals->serial);
        //     }else{
        //         $all_seirals = "";
        //     }

        //     echo 'New Updated: '.$product_stocks->available_stock."All Serial : ".$all_seirals .'<br>';

        // }

        // foreach ($sale_delete_seiral as $key => $deletevalue) {
        //     // Get serial information for the product
        //     $serial_info = Product_serial::where('serial', $deletevalue)->first();

        //     // Get product stock related to the serial
        //     $product_stock = Stock::where('product_id', $serial_info->product_id)->first();

        //     // Get active serials for the product (status = 0)
        //     $active_seiral = Product_serial::where('product_id', $product_stock->product_id)->where('status', 0)->get();

        //     // Convert serial collection into an array of serial numbers
        //     if(!$active_seiral->isEmpty()) {
        //         $all_seiral = implode(',', $active_seiral->pluck('serial')->toArray());
        //     } else {
        //         $all_seiral = "";
        //     }

        //     // Output the available stock and active serials before update
        //     echo $product_stock->available_stock . " All Serial: " . $all_seiral . "<br>";

        //     // Update the serial information (set status to 0 and remove sale_id)
        //     $serial_info->status = 0;
        //     $serial_info->sale_id = null;
        //     $serial_info->save();

        //     // Get updated product stock after the serial update
        //     $product_stocks = Stock::where('product_id', $serial_info->product_id)->first();

        //     // Get active serials again after the update
        //     $active_seirals = Product_serial::where('product_id', $product_stocks->product_id)->where('status', 0)->get();

        //     // Convert active serial collection into an array of serial numbers
        //     if(!$active_seirals->isEmpty()) {
        //         $all_seirals = implode(',', $active_seirals->pluck('serial')->toArray());
        //     } else {
        //         $all_seirals = "";
        //     }

        //     // Output the updated available stock and active serials after update
        //     echo 'New Updated: ' . $product_stocks->available_stock . " All Serial: " . $all_seirals . "<br>";
        // }

    }

    public function singlepurchaseproducts(Request $request)
    {
        $barcode        = $request->barcode;
        $branch_id      = $request->branch_id;

        $single_product_color = ProductColor::with(['color', 'product', 'product.unit'])->where('color_code', $barcode)->first();

        if ($single_product_color) {
            $stock = ColorStock::with(['color', 'product', 'product.unit'])
                ->select('color_stocks.*') // Select all columns of color_stocks table
                ->selectRaw('SUM(available_stock) as total_quantity')
                ->where('product_id', $single_product_color->product_id)
                ->where('color_id', $single_product_color->color_id)
                ->groupBy('product_id', 'color_id') // Group by product and color
                ->first();

            if ($stock) {

                $main_data =  [
                    'color_id'          => $stock->color_id,
                    'product_id'        => $stock->product_id,
                    'product_name'      => $stock->product->product_name,
                    'product_code'      => $stock->product->product_code,
                    'unit_name'         => $stock->product->unit->unit_name,
                    'stock'             => $stock->total_quantity,
                    'sale_price'        => $stock->purchase_price,
                    'color_name'        => $stock->color->color_name,
                    'discountAmount'    => 0,
                    'color_code'        => $single_product_color->color_code, // Include pivot data
                ];
            } else {

                $main_data =  [
                    'color_id'          => $single_product_color->color_id,
                    'product_id'        => $single_product_color->product_id,
                    'product_name'      => $single_product_color->product->product_name,
                    'product_code'      => $single_product_color->product->product_code,
                    'unit_name'         => $single_product_color->product->unit->unit_name,
                    'stock'             => 0,
                    'sale_price'        => $single_product_color->purchase_price,
                    'color_name'        => $single_product_color->color->color_name,
                    'discountAmount'    => 0,
                    'color_code'        => $single_product_color->color_code, // Include pivot data
                ];
            }

            $data = [
                'single_data'       => $main_data,
                'status'            => 'colo_datas',
            ];
        } else {

            $products = ProductColor::with(['color', 'product'])
                ->whereHas('product', function ($q) use ($barcode) {
                    $q->where('products.product_name', 'like', '%' . $barcode . '%');
                });

            $products = $products->get();

            $data = [
                'products_data'     => $products,
                'status'            => 'success',
            ];
        }
        return response()->json($data);
    }

    public function getpurchasesingleselectedproduct(Request $request)
    {
        $color_column_id        = $request->color_column_id;

        $single_product_color = ProductColor::with(['color', 'product', 'product.unit'])->where('id', $color_column_id)->first();

        $stock = ColorStock::with(['color', 'product', 'product.unit'])
            ->select('color_stocks.*') // Select all columns of color_stocks table
            ->selectRaw('SUM(available_stock) as total_quantity')
            ->where('product_id', $single_product_color->product_id)
            ->where('color_id', $single_product_color->color_id)
            ->groupBy('product_id', 'color_id') // Group by product and color
            ->first();

        if ($stock) {
            $main_data =  [
                'color_id'          => $stock->color_id,
                'product_id'        => $stock->product_id,
                'product_name'      => $stock->product->product_name,
                'product_code'      => $stock->product->product_code,
                'unit_name'         => $stock->product->unit->unit_name,
                'stock'             => $stock->total_quantity,
                'sale_price'        => $stock->purchase_price,
                'color_name'        => $stock->color->color_name,
                'discountAmount'    => $stock->discount,
                'color_code'        => $single_product_color->color_code, // Include pivot data
            ];
        } else {
            $main_data =  [
                'color_id'          => $single_product_color->color_id,
                'product_id'        => $single_product_color->product_id,
                'product_name'      => $single_product_color->product->product_name,
                'product_code'      => $single_product_color->product->product_code,
                'unit_name'         => $single_product_color->product->unit->unit_name,
                'stock'             => 0,
                'sale_price'        => $single_product_color->purchase_price,
                'color_name'        => $single_product_color->color->color_name,
                'discountAmount'    => 0,
                'color_code'        => $single_product_color->color_code, // Include pivot data
            ];
        }

        $data = [
            'single_data'       => $main_data,
            'status'            => 'success',
        ];

        return response()->json($data);
    }

    public function purchaseproductsearchs(Request $request)
    {
        $company_id = $request->company_id;

        $product = Product::when($company_id > 0, function ($query) use ($company_id) {
            return $query->where('company_id', $company_id);
        })->where('status', 1)->get();


        $data = [
            'data'          => $product,
            'status'        => 'success',
        ];

        return response()->json($data);
    }


    public function getpurchaseselectedproduct(Request $request)
    {
        $product_id = $request->product_id;
        $branch_id  = $request->branch_id;

        // Fetch the product with its colors
        $single_product = Product::with('unit', 'stock', 'damage_stock')->where('id', $product_id)->get();

        if (!$single_product) {
            return response()->json(['status' => 'error', 'message' => 'Product not found'], 404);
        }

        // Prepare response
        $data = [
            'color_stock_data' => $single_product,
            'status'           => 'success',
        ];

        return response()->json($data);
    }

    public function searchproducts(Request $request)
    {
        $brand_id       = $request->brand_id;
        $category_id    = $request->category_id;
        $sku_search     = $request->sku_search;

        // Initialize the query with relationships
        $query = Product::with(['stock', 'product_color'])->whereHas('stock', function ($q) {
            $q->where('available_stock', '>', 0); // Adjust the condition to check stock as needed
        });

        // Filter by brand
        if ($brand_id) {
            $query->where('brand_id', $brand_id);
        }

        // Filter by SKU search
        if ($sku_search) {
            $query->where(function ($q) use ($sku_search) {
                $q->where('product_code', 'like', '%' . $sku_search . '%')
                    ->orWhere('product_name', 'like', '%' . $sku_search . '%');
            });
        }

        // Filter by category
        if ($category_id) {
            $query->whereHas('categories', function ($q) use ($category_id) {
                $q->where('category_id', $category_id);
            });
        }

        // Paginate the results, adjusting the number per page as needed
        $all_product = $query->paginate(10);

        // Check if the request is AJAX
        if ($request->ajax()) {
            // Render the view for the products list
            $view = view('product.searchproducts', compact('all_product', 'category_id', 'brand_id', 'sku_search'))->render();

            // Generate pagination links with Bootstrap 4 styling
            $pagination = $all_product->onEachSide(2)->links('pagination::bootstrap-4')->toHtml();

            // Return the response in JSON format
            return response()->json([
                'html' => $view,
                'pagination' => $pagination,
            ]);
        }
    }

    public function productdatasearch(Request $request)
    {
        $branch_id  = $request->branch_id;
        $barcode   = $request->barcode;


        $product_color_info = ProductColor::with('product', 'color')->where('color_code', $barcode)->first();

        if (!$product_color_info) {
            $data = [
                'status'            => 'failed',
                'message'           => 'Invalid barcode',
            ];
            return response()->json($data);
        }

        $color_stock_info = ColorStock::where('branch_id', $branch_id)->where('product_id', $product_color_info->product_id)->where('color_id', $product_color_info->color_id)->first();
        if (!$color_stock_info) {
            $data = [
                'status'            => 'failed',
                'message'           => 'No stock available for this product.',
            ];
            return response()->json($data);
        }

        $sale_price         = $color_stock_info->sale_price;
        $discount_amount    = $color_stock_info->discount ?? 0;
        $available_sotck    = $color_stock_info->available_stock;

        $data = [
            'status'            => 'success',
            'product_data'      => $product_color_info->product,
            'color_info'        => $product_color_info,
            'stock_info'        => $color_stock_info,
            'sale_price'        => $sale_price,
            'discount_amount'   => $discount_amount,
            'available_sotck'   => $available_sotck,
        ];


        return response()->json($data);
    }

    public function productsearchs(Request $request)
    {
        $barcode    = $request->barcode;
        $branch_id  = $request->branch_id;

        $product        = Product::where('product_name', 'like', '%' . $barcode . '%')->orWhere('product_code', 'like', '%' . $barcode . '%')->get();
        $single_product = Product::with('colors')->Where('product_code', $barcode)->first();
        if ($single_product) {
            $get_all_colors = $single_product->colors->pluck('pivot.color_id')->toArray();
            // $single_product_color_stock = ColorStock::with(['color', 'color.', 'product', 'product.colors'])->where('branch_id', $branch_id)->where('product_id', $single_product->id)->whereIn('color_id', $get_all_colors)->get();

            $single_product_color_stock = ColorStock::with([
                'color', // Load the Color model
                'product', // Load the Product model
                'product.colors'
            ])
                ->where('branch_id', $branch_id)
                ->where('product_id', $single_product->id)
                ->whereIn('color_id', $get_all_colors)
                ->get();


            if ($single_product_color_stock->count() > 0) {


                $processedData = $single_product_color_stock->map(function ($stock) {
                    // Find the color_code from the product.colors pivot data
                    $colorCode = $stock->product->colors->firstWhere('id', $stock->color_id)->pivot->color_code ?? null;

                    return [
                        'color_id' => $stock->color_id,
                        'product_id' => $stock->product_id,
                        'product_name' => $stock->product->product_name,
                        'product_code' => $stock->product->product_code,
                        'stock' => $stock->available_stock,
                        'sale_price' => $stock->wholesale_price,
                        'color_name' => $stock->color->color_name,
                        'discountAmount' => $stock->discount,
                        'color_code' => $colorCode, // Include pivot data
                    ];
                });

                $data = [
                    'color_stock_data' => $processedData,
                    'status'           => 'color_stock_success',
                ];
            } else {
                $data = [
                    'message'       => 'Sorry! Stock data is not available',
                    'status'        => 'failed',
                ];
            }
        } else {

            if ($product) {
                $data = [
                    'data'          => $product,
                    'status'        => 'success',
                ];
            } else {
                $data = [
                    'message' => 'Sorry! No product found',
                    'status'  => 'failed',
                ];
            }
        }


        return response()->json($data);
    }

    public function getselectedproduct(Request $request)
    {
        $product_id     = $request->product_id;
        $branch_id      = $request->branch_id;

        $single_product = Product::with('colors')->Where('id', $product_id)->first();
        $get_all_colors = $single_product->colors->pluck('pivot.color_id')->toArray();
        $single_product_color_stock = ColorStock::with([
            'color', // Load the Color model
            'product', // Load the Product model
            'product.colors'
        ])
            ->where('branch_id', $branch_id)
            ->where('product_id', $single_product->id)
            ->whereIn('color_id', $get_all_colors)
            ->get();


        if ($single_product_color_stock->count() > 0) {

            $processedData = $single_product_color_stock->map(function ($stock) {
                // Find the color_code from the product.colors pivot data
                $colorCode = $stock->product->colors->firstWhere('id', $stock->color_id)->pivot->color_code ?? null;

                return [
                    'color_id'          => $stock->color_id,
                    'product_id'        => $stock->product_id,
                    'product_name'      => $stock->product->product_name,
                    'product_code'      => $stock->product->product_code,
                    'stock'             => $stock->available_stock,
                    'sale_price'        => $stock->wholesale_price,
                    'color_name'        => $stock->color->color_name,
                    'discountAmount'    => $stock->discount,
                    'color_code'        => $colorCode, // Include pivot data
                ];
            });

            $data = [
                'color_stock_data' => $processedData,
                'status'           => 'success',
            ];
        } else {
            $data = [
                'message'       => 'Sorry! Stock data is not available',
                'status'        => 'failed',
            ];
        }


        return response()->json($data);
    }


    public function singleproductsearchs(Request $request)
    {
        $barcode                = $request->barcode;

        $products = Product::where('products.product_name', 'like', '%' . $barcode . '%')
            ->get();

        $data = [
            'products_data'     => $products,
            'status'            => 'success',
        ];

        return response()->json($data);
    }
    public function singleproductsearchsstock(Request $request)
    {
        $barcode                = $request->barcode;

        // $products = Product::where('products.product_name', 'like', '%' . $barcode . '%')
        //     ->get();
        $products = Product::with('stock')->where('product_name', 'like', '%' . $barcode . '%')
            ->whereHas('stock', function ($query) {
                $query->where('available_stock', '>', 0);
            })->get();

        $data = [
            'products_data'     => $products,
            'status'            => 'success',
        ];

        return response()->json($data);
    }

    public function getsingleselectedproduct(Request $request)
    {
        $product_id        = $request->color_column_id;
        $branch_id              = $request->branch_id;

        $stock = Stock::with(['product'])
            ->where('product_id', $product_id)
            ->first();


        if ($stock) {

            $main_data =  [
                'color_id'          => $stock->color_id,
                'product_id'        => $stock->product_id,
                'product_name'      => $stock->product->product_name,
                'product_code'      => $stock->product->product_code,
                'stock'             => $stock->available_stock,
                'sale_price'        => $stock->wholesale_price,
                'color_name'        => $stock->color->color_name,
                'discountAmount'    => $stock->discount,
                'color_code'        => $single_product_color->color_code, // Include pivot data
            ];

            $data = [
                'single_data'       => $main_data,
                'status'            => 'success',
            ];
        } else {
            $data = [
                'message'       => 'Sorry! Stock data is not available',
                'status'        => 'failed',
            ];
        }

        return response()->json($data);
    }

    public function singleproductselect(Request $request)
    {
        $product_id        = $request->color_column_id;

        $main_data = array();

        $stock = Stock::with(['product', 'product.unit'])
            ->where('product_id', $product_id)
            ->first();

        if ($stock) {
            $main_data =  [

                'product_id'        => $stock->product_id,
                'product_name'      => $stock->product->product_name,
                'product_code'      => $stock->product->product_code,
                'unit_name'         => $stock->product->unit->unit_name,
                'stock'             => $stock->available_stock,
                'sale_price'        => $stock->sale_price,
            ];
        }

        $data = [
            'single_data'       => $main_data,
            'status'            => 'success',
        ];

        return response()->json($data);
    }

    public function getcompanywiseproduct(Request $request)
    {
        $company_id = $request->company_id;

        // Fetch the product with its colors
        $single_product = Product::with('unit', 'stock', 'damage_stock')->where('company_id', $company_id)->where('status', 1)->wherehas('stock', function ($query) {
            $query->where('available_stock', '>', 0);
        })->get();

        // Fetch the product with its colors
        $damageStockProduct = Product::with('unit', 'stock', 'damage_stock')->where('company_id', $company_id)->where('status', 1)->wherehas('damage_stock', function ($query) {
            $query->where('available_quantity', '>', 0);
        })->get();


        if (!$single_product) {
            return response()->json(['status' => 'error', 'message' => 'Product not found'], 404);
        }

        // Prepare response
        $data = [
            'color_stock_data' => $single_product,
            'damage_stock'     => $damageStockProduct,
            'status'           => 'success',
        ];

        return response()->json($data);
    }
    public function getcompanywiseproductwithoutstock(Request $request)
    {
        $company_id = $request->company_id;

        // Fetch the product with its colors
        $single_product = Product::with('unit', 'stock', 'damage_stock')->where('company_id', $company_id)->where('status', 1)->get();


        if (!$single_product) {
            return response()->json(['status' => 'error', 'message' => 'Product not found'], 404);
        }

        // Prepare response
        $data = [
            'color_stock_data' => $single_product,
            'status'           => 'success',
        ];

        return response()->json($data);
    }


    public function getproductcompanywise(Request $request)
    {
        $company_id                = $request->company_id;

        $products = Product::where('company_id', $company_id)->wherehas('stock', function ($query) {
            $query->where('available_stock', '>', 0);
        })->where('status', 1)->get();

        $data = [
            'products'     => $products,
            'status'            => 'success',
        ];

        return response()->json($data);
    }
    public function productimport()
    {
        return view('product.productimport');
    }

    public function importProducts(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        try {
            Excel::import(new ProductImport, $request->file('file'));
            return back()->with('success', 'Products imported successfully!');
        } catch (Exception $e) {
            return back()->with('failed', 'Import failed: ' . $e->getMessage());
        }
    }

    public function export()
    {
        return Excel::download(new ProductsExport, 'products.xlsx');
    }


    public function importopeningstock()
    {

        $all_stock = Stock::get();
        foreach ($all_stock as $stock) {
            ProductLedger::create([
                'user_id' => Auth::id(),
                'product_id' => $stock->product_id,
                'buy_cost' => $stock->purchase_price,
                'avarage_cost' => $stock->purchase_price,
                'in' => $stock->available_stock,
                'purpose' => 'Opening Stock',
                'transaction_date' => date("Y-m-d"),
                'on_transaction_date' => date("Y-m-d H:i:s"),
            ]);
        }

        $damage_stock = DamageStock::get();
        foreach ($damage_stock as $dstock) {
            ProductLedger::create([
                'user_id'               => Auth::id(),
                'product_id'            => $dstock->product_id,
                'buy_cost'              => $dstock->purchase_price,
                'avarage_cost'          => $dstock->purchase_price,
                'in'                    => $dstock->available_quantity,
                'purpose'               => 'Opening Stock',
                'transaction_date'      => date("Y-m-d"),
                'on_transaction_date'   => date("Y-m-d H:i:s"),
            ]);
        }

        echo "Opening Stock Imported Successfully";
    }


    public function getpurchasereturnableproducts(Request $request)
    {
        $company_id = $request->company_id;
        $suppplier_id = $request->supplier_id;

        $purchase_products = PurchaseProduct::with('product.unit', 'product.stock')
            ->whereHas('purchase_product', function ($query) use ($suppplier_id) {
                $query->where('supplier_id', $suppplier_id);
            })
            ->pluck('product_id')->unique()->toArray();


        // Fetch the product with its colors
        $single_product = Product::with('unit', 'stock', 'damage_stock')
            ->where('company_id', $company_id)
            ->whereIn('id', $purchase_products)
            ->where('status', 1)
            ->wherehas('stock', function ($query) {
                $query->where('available_stock', '>', 0);
            })
            ->get();

        // Fetch the product with its colors
        $damageStockProduct = Product::with('unit', 'stock', 'damage_stock')
            ->whereIn('id', $purchase_products)
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->wherehas('damage_stock', function ($query) {
                $query->where('available_quantity', '>', 0);
            })
            ->get();


        if (!$single_product) {
            return response()->json(['status' => 'error', 'message' => 'Product not found'], 404);
        }

        // Prepare response
        $data = [
            'color_stock_data' => $single_product,
            'damage_stock'     => $damageStockProduct,
            'status'           => 'success',
        ];

        return response()->json($data);
    }

    public function updateproductpurchaseprice($product_id)
    {

        $product_ledger = ProductLedger::where('product_id', $product_id)
            ->orderBy('on_transaction_date', 'asc')
            ->get();


        $final_purchase_price        = 0;
        foreach ($product_ledger as $ledger) {

            $product_ledger_data = ProductLedger::where('product_id', $product_id)
                ->where('id', '<', $ledger->id)
                ->orderBy('on_transaction_date', 'asc')
                ->get();

            $db_stock_value                 = 0;
            $current_stock                  = 0;
            foreach ($product_ledger_data as $key => $value) {

                $history_data_2           = $this->getTransactionDetails($value);
                $type_parts_2             = explode('\\', $value->transactionable_type);
                $type_name_2              = end($type_parts_2);


                $ledger_transaction_able_id = $value->transactionable_id;
                if ($type_name_2 == 'OpeningStock') {

                    $purchase_product               = OpeningStock::with('product')->find($ledger_transaction_able_id);
                    if ($purchase_product) {
                        $db_stock_value                 += $purchase_product->total_purhcase_price;
                        $current_stock                  += $purchase_product->quantity + ($purchase_product->box_quantity * $purchase_product->product->box_size);
                    }
                }
                if ($type_name_2 == 'PurchaseProduct') {

                    $purchase_product                   = PurchaseProduct::find($ledger_transaction_able_id);
                    if ($purchase_product) {

                        $total_qty                     = $purchase_product->quantity + ($purchase_product->box_quantity * $purchase_product->product->box_size) + $purchase_product->free_qty;

                        $db_stock_value                 += $purchase_product->total_price;
                        $current_stock                  += $total_qty;

                        // Log::info('PurchaseProduct Total Qty: ', ['total_qty' => $total_qty]);
                    }
                }

                if ($type_name_2 == "SaleProduct") {
                    $purchase_product                       = SaleProduct::find($ledger_transaction_able_id);
                    if ($purchase_product) {

                        $total_sold_qty                            = $purchase_product->quantity + $purchase_product->free_quantity - ($purchase_product->box_quantity * $purchase_product->product->box_size);
                        $current_stock                            -= $total_sold_qty;

                        $total_sold_qty_purchase_price             = $total_sold_qty * $purchase_product->purchase_price;
                        $db_stock_value                            -= $total_sold_qty_purchase_price;

                        $current_stock                              += $purchase_product->return_quantity + $purchase_product->return_free_quantity;
                        $db_stock_value                             += $total_qty * $purchase_product->purchase_price;
                    }
                }

                // Log::info('Processing Ledger ID: ' . $value->id, ['type_name' => $type_name_2, 'db_stock_value' => $db_stock_value, 'current_stock' => $current_stock]);
            }

            Log::info('Processing Ledger ID: ', ['db_stock_value' => $db_stock_value, 'current_stock' => $current_stock]);
            $test_avg_purchase_price = $db_stock_value / ($current_stock > 0 ? $current_stock : 1);


            $history_data           = $this->getTransactionDetails($ledger);

            $type_parts             = explode('\\', $ledger->transactionable_type);
            $type_name              = end($type_parts);
            $main_stock            = Stock::where('product_id', $product_id)->first();


            $ledger_transaction_able_id = $ledger->transactionable_id;
            if ($type_name == 'OpeningStock') {

                $purchase_product               = OpeningStock::with('product')->find($ledger_transaction_able_id);
                $total_current_purhcase_price   = $purchase_product->total_purhcase_price;
                $total_qty                      = $purchase_product->quantity + ($purchase_product->box_quantity * $purchase_product->product->box_size);
            }
            if ($type_name == 'PurchaseProduct') {

                $purchase_product               = PurchaseProduct::find($ledger_transaction_able_id);
                $total_current_purhcase_price   = $purchase_product->total_price;
                $total_qty                      = $purchase_product->quantity + ($purchase_product->box_quantity * $purchase_product->product->box_size) + $purchase_product->free_qty;
            }

            if ($type_name == "SaleProduct") {
                $purchase_product                       = SaleProduct::find($ledger_transaction_able_id);
                $purchase_product->purchase_price       = $test_avg_purchase_price;
                $purchase_product->save();
                $total_qty                              = $purchase_product->return_quantity + $purchase_product->return_free_quantity;
                $total_current_purhcase_price           = $total_qty * $purchase_product->purchase_price;
            }


            $total_purchase_price       = $db_stock_value + $total_current_purhcase_price;
            $total_available_stock      = $current_stock + $total_qty;

            if ($total_available_stock > 0) {
                $avarage_purchase_price     = $total_purchase_price / $total_available_stock;
            } else {
                $avarage_purchase_price     = 0;
            }
            $final_purchase_price = $avarage_purchase_price;
        }


        $main_stock->purchase_price = $final_purchase_price;
        $main_stock->save();

        echo "Product Purchase Price Updated Successfully";
    }


    private function getTransactionDetails($ledger)
    {
        if (!$ledger->transactionable_id || !$ledger->transactionable_type) {
            return null;
        }

        // Use cached relationship loading to avoid duplicate queries
        static $transactionCache = [];
        $cacheKey = $ledger->transactionable_type . '_' . $ledger->transactionable_id;

        if (isset($transactionCache[$cacheKey])) {
            return $transactionCache[$cacheKey];
        }

        try {
            $transaction = null;

            switch ($ledger->transactionable_type) {
                case 'App\Models\PurchaseProduct':
                    if (class_exists('App\Models\PurchaseProduct')) {
                        $transaction = \App\Models\PurchaseProduct::join('purchases', 'purchase_products.purchase_id', '=', 'purchases.id')
                            ->join('suppliers', 'purchases.supplier_id', '=', 'suppliers.id')
                            ->select('purchase_products.*', 'purchase_products.purchase_id', 'purchases.supplier_id', 'purchases.invoice as invoice_no', 'suppliers.supplier_name')
                            ->find($ledger->transactionable_id);
                    }
                    break;

                case 'App\Models\SaleProduct':
                    if (class_exists('App\Models\SaleProduct')) {
                        $transaction = \App\Models\SaleProduct::join('sales', 'sale_products.sale_id', '=', 'sales.id')
                            ->select('sale_products.*', 'sale_products.sale_id', 'sales.invoice as invoice_no')
                            ->find($ledger->transactionable_id);
                    }
                    break;

                case 'App\Models\LocalSaleProduct':
                    if (class_exists('App\Models\LocalSaleProduct')) {
                        $transaction = \App\Models\LocalSaleProduct::join('local_sales', 'local_sale_products.sale_id', '=', 'local_sales.id')
                            ->join('customers', 'local_sales.customer_id', '=', 'customers.id')
                            ->select('local_sale_products.*', 'local_sale_products.sale_id', 'local_sales.invoice as invoice_no', 'local_sales.customer_id', 'customers.full_name as customer_name')
                            ->find($ledger->transactionable_id);
                    }
                    break;


                default:
                    // Generic fallback - try to load the relationship
                    try {
                        $transaction = $ledger->transactionable;
                    } catch (\Exception $e) {
                        $transaction = null;
                    }
                    break;
            }

            $transactionCache[$cacheKey] = $transaction;
            return $transaction;
        } catch (\Exception $e) {
            \Log::error('Error fetching transaction details: ' . $e->getMessage());
            return null;
        }
    }
}
