<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SMSController;

use App\Http\Controllers\BankController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BasicController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\InvestController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\CashbookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ExchangeController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\InvestorController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WarrantyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocalSaleController;
use App\Http\Controllers\PettycashController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\SaleReturnController;
use App\Http\Controllers\OpeningStockController;
use App\Http\Controllers\BorrowHistoryController;
use App\Http\Controllers\CourierPaymentController;
use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\UserPermissionController;
use App\Http\Controllers\WarrantySenderController;
use App\Http\Controllers\BankTransactionController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\WarrantyReceiveProductController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/clear-all', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    return 'All cache cleared successfully!';
});

Route::get('', [FrontendController::class, 'login']);
Route::post('userlogin', [FrontendController::class, 'userlogin'])->name('auth.userlogin');
Route::get('registration', [CustomerController::class, 'registration']);

Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::get('serialproductcheck', [ProductController::class, 'serialproductcheck']);
Route::get('createallpermission', [UserPermissionController::class, 'createallpermission']);


Route::middleware('auth')->group(function () {

    Route::get('/change-language/{lang}', function ($lang) {
        session(['app_locale' => $lang]);
        return back();
    });

    Route::get('dashboard', [DashboardController::class, 'dashboard']);
    Route::get('loginform', [DashboardController::class, 'loginForm']);
    // User Permission Area
    Route::get('user-permission', [UserPermissionController::class, 'UserList'])->name('user-permission');
    Route::get('user-restriction/{id}', [UserPermissionController::class, 'UserRestriction'])->name('user-restriction');
    Route::post('user_restiction/update', [UserPermissionController::class, 'UserRectictionsUpdate'])->name('user_restictions.update');

    Route::get('user_role_list', [UserPermissionController::class, 'userRoleLists'])->name('user_role_list');
    Route::get('user_role/{id?}', [UserPermissionController::class, 'userRole'])->name('user-role');
    Route::post('user_role/update', [UserPermissionController::class, 'userRoleUpdate'])->name('user_role.update');
    // Datatable Simple
    // Route::get('datatable', [UserPermissionController::class, 'Datatable'])->name('datatable');
    Route::get('user', [UserPermissionController::class, 'User'])->name('user');
    Route::post('user_insert', [UserPermissionController::class, 'UserInsert'])->name('user.insert');
    Route::get('datatable_data', [UserPermissionController::class, 'DatatableData'])->name('datatable.data');
    Route::get('user_edit', [UserPermissionController::class, 'UserEdit'])->name('user.edit');

    # CATEGORY
    Route::resource('category', CategoryController::class);
    Route::post('changecategorystatus', [CategoryController::class, 'changecategorystatus']);

    # COMPANY
    Route::resource('company', CompanyController::class);
    Route::post('changecompanystatus', [CompanyController::class, 'changecompanystatus']);

    # COLORS
    Route::resource('warranty', WarrantyController::class);
    Route::resource('product', ProductController::class);
    Route::post('changeproductstatus', [ProductController::class, 'changeproductstatus']);
    Route::get('product_color/{id}', [ProductController::class, 'productcolors'])->name('product.colors');
    Route::post('colorstore/', [ProductController::class, 'colorstore'])->name('product.colorstore');
    Route::delete('colordistory/{id}', [ProductController::class, 'colordistory'])->name('product.colordistory');
    Route::post('changeproductcolorstatus', [ProductController::class, 'changeproductcolorstatus']);
    Route::get('getproductwisecolor', [ProductController::class, 'getproductwisecolor']);
    Route::get('getproductcompanywise', [ProductController::class, 'getproductcompanywise']);
    Route::get('barcode-generate', [ProductController::class, 'barcodegenerate']);
    Route::get('getproductbarcodegenerate', [ProductController::class, 'getproductbarcodegenerate']);
    Route::post('printproductbarcodegenerate', [ProductController::class, 'printproductbarcodegenerate']);
    Route::resource('color', ColorController::class);
    Route::resource('brand', BrandController::class);
    Route::resource('unit', UnitController::class);
    Route::resource('opstock', OpeningStockController::class);
    Route::resource('supplier', SupplierController::class);
    Route::get('printsupplierledger/{id}', [SupplierController::class, 'printsupplierledger'])->name('supplier.printledger');

    Route::get('product-import', [ProductController::class, 'productimport'])->name('product.import');
    Route::post('/import-products', [ProductController::class, 'importProducts'])->name('products.import');

    Route::get('products/export', [ProductController::class, 'export'])->name('product.export');

    #BANK
    Route::get('bank/{bank}/print', [BankController::class, 'print'])->name('bank.print');
    Route::resource('bank', BankController::class);
    Route::resource('purchase', PurchaseController::class);
    Route::get('purchasedata', [PurchaseController::class, 'purchasedata'])->name('purchase.data');
    Route::get('purchase-restore/{id}', [PurchaseController::class, 'restore'])->name('purchase.restore');
    Route::get('checkcolorserial', [ProductController::class, 'checkcolorserial'])->name('check.colorserial');
    Route::get('getproductcolorwiseserial', [ProductController::class, 'getproductcolorwiseserial']);
    Route::get('getserialdetails', [ProductController::class, 'getserialdetails']);
    Route::get('getpurchasereturnableproducts', [ProductController::class, 'getpurchasereturnableproducts']);

    # CUSTOMER
    Route::get('customer-import-form', [CustomerController::class, 'importForm'])->name('customer.import-form');
    Route::post('customer-import', [CustomerController::class, 'import'])->name('customer.import');
    Route::get('customer-download-template', [CustomerController::class, 'downloadTemplate'])->name('customer.download-template');
    Route::resource('customer', CustomerController::class);
    Route::get('printcustomerfullledger/{id}', [CustomerController::class, 'printcustomerfullledger'])->name('customer.printledger');
    Route::get('customerstatuschange/{id}/{status}', [CustomerController::class, 'customerstatuschange'])->name('customer.changestatus');
    # SALE
    Route::resource('sale', SaleController::class);
    Route::get('salelist', [SaleController::class, 'sale_list'])->name('sale.data');
    Route::get('finalsubmit/{id}', [SaleController::class, 'finalsubmit'])->name('sale.finalsubmit');
    Route::post('finalstore', [SaleController::class, 'finalstore'])->name('sale.finalstore');
    Route::get('updateproductsalepurhcaseprice', [SaleController::class, 'updateproductsalepurhcaseprice']);
    Route::post('changeproductcolorstatus', [ProductController::class, 'changeproductcolorstatus']);
    Route::get('updatesalecost', [SaleController::class, 'updatesalecost']);

    # LocalSale  route
    Route::resource('local-sale', LocalSaleController::class);
    Route::get('localsalelist', [LocalSaleController::class, 'local_sale_list'])->name('local_sale.data');

    #Claim
    Route::get('claim/data', [ClaimController::class, 'data'])->name('claim.data');
    Route::resource('claim', ClaimController::class);

    # REPROT
    Route::get('current-stock', [ReportController::class, 'currentstock'])->name('current.stock');
    Route::get('color-stock/{product_id}', [ReportController::class, 'colorstock']);
    Route::get('local-sale-report', [ReportController::class, 'salereport']);
    Route::get('local-sale_product-report', [ReportController::class, 'productsalereport']);
    Route::get('getsalereport', [ReportController::class, 'getsalereport']);
    Route::get('printprofitreport', [ReportController::class, 'printprofitreport']);
    Route::get('collection-report', [ReportController::class, 'collectionreport']);
    Route::get('getcollectionreport', [ReportController::class, 'getcollectionreport']);
    Route::get('commission-report', [ReportController::class, 'commissionreport']);
    Route::get('getcommissionreport', [ReportController::class, 'getcommissionreport']);
    Route::get('profit-report', [ReportController::class, 'profitreport']);
    Route::get('getprofitreport', [ReportController::class, 'getprofitreport']);
    Route::get('purchase-report', [ReportController::class, 'purhcasereport']);
    Route::get('getpurhcasereport', [ReportController::class, 'getpurhcasereport']);
    Route::get('payment-report', [ReportController::class, 'paymentreport']);
    Route::get('getpaymentreport', [ReportController::class, 'getpaymentreport']);
    Route::get('expense-report', [ReportController::class, 'expensereport']);
    Route::get('getexpensereport', [ReportController::class, 'getexpensereport']);
    Route::get('salary-report', [ReportController::class, 'salaryreport']);
    Route::get('getsalaryreport', [ReportController::class, 'getsalaryreport']);

    Route::get('printproductsalereport', [ReportController::class, 'printproductsalereport']);
    Route::get('printproductsalereturnreport', [ReportController::class, 'printproductsalereturnreport']);
    Route::get('printcollectionreport', [ReportController::class, 'printcollectionreport']);
    Route::get('printpurchasereport', [ReportController::class, 'printpurchasereport']);
    Route::get('printpurchasereturnproductreport', [ReportController::class, 'printpurchasereturnproductreport']);
    Route::get('printcommissionreport', [ReportController::class, 'printcommissionreport']);
    Route::get('printexpensereport', [ReportController::class, 'printexpensereport']);

    Route::get('printpurchasereturnreport', [ReportController::class, 'printpurchasereturnreport']);
    Route::get('printstaffcollection', [ReportController::class, 'printstaffcollection']);
    Route::get('printDamageStockReport', [ReportController::class, 'printDamageStockReport']);
    Route::get('printProductSummeryReport', [ReportController::class, 'printProductSummeryReport']);
    Route::get('printDailySummaryReport', [ReportController::class, 'printDailySummaryReport']);
    Route::get('printDailySaleReport', [ReportController::class, 'printDailySaleReport']);
    Route::get('printDailySaleProductReport', [ReportController::class, 'printDailySaleProductReport']);
    Route::get('printSaleReport', [ReportController::class, 'printSaleReport']);
    Route::get('printOpeningStockProductReport', [ReportController::class, 'printOpeningStockProductReport']);
    Route::get('printclaimreport', [ReportController::class, 'printclaimreport']);
    Route::get('printdamagereport', [ReportController::class, 'printdamagereport']);
    Route::get('printpaymentreport', [ReportController::class, 'printpaymentreport']);
    Route::get('printborrowreportview', [ReportController::class, 'printborrowreportview']);
    Route::get('printcustomerledgersummery', [ReportController::class, 'printcustomerledgersummery']);
    Route::post('printcustomerlegderdata', [ReportController::class, 'printcustomerlegderdata']);

    Route::get('getsproductalereport', [ReportController::class, 'getsproductalereport']);
    Route::get('purchase-return-report', [ReportController::class, 'purchasereturnreport']);
    Route::get('getpurchasereturnreport', [ReportController::class, 'getpurchasereturnreport']);
    Route::get('purchase-return-product-report', [ReportController::class, 'purchasereturnproductreport']);
    Route::post('getpurchasereturnproductreport', [ReportController::class, 'getpurchasereturnproductreport']);
    Route::get('printdamagereturnreport', [ReportController::class, 'printdamagereturnreport']);
    Route::resource('pettycash', PettycashController::class);

    Route::get('balancesheet', [PettycashController::class, 'balancesheet']);
    Route::post('getbalancesheet', [PettycashController::class, 'getbalancesheet']);
    Route::get('lowstockdata', [PettycashController::class, 'lowstockdata'])->name('lowstock.data');

    # COLLECTION
    Route::resource('collection', CollectionController::class);
    Route::get('collectiondata', [CollectionController::class, 'collectiondata'])->name('collection.data');
    Route::get('staffcollection/create', [StaffController::class, 'staffcollectioncreate'])->name('staffcollection.create');
    Route::post('staffcollection', [StaffController::class, 'staffcollectionstore'])->name('staffcollection.store');
    Route::get('staffcollection', [StaffController::class, 'staffcollection'])->name('staffcollection.index');
    Route::get('staffcollectiondata', [StaffController::class, 'collectiondata'])->name('staffcollection.data');
    Route::get('staffcollection/{id}', [StaffController::class, 'collectiondestroy'])->name('staffcollection.destroy');

    # PAYMENT
    Route::resource('payment', PaymentController::class);
    Route::get('paymentdata', [PaymentController::class, 'paymentdata'])->name('payment.data');

    # EXPENSE CATEGORY
    Route::resource('expensecategory', ExpenseCategoryController::class);
    Route::resource('expense', ExpenseController::class);
    Route::get('expensedata', [ExpenseController::class, 'expensedata'])->name('expense.data');

    # SETTINGS SECTION
    Route::get('settings', [SettingController::class, 'settings'])->name('setting');
    Route::post('insertorupdatesettings', [SettingController::class, 'insertorupdatesettings'])->name('setting.store');
    Route::get('databasebackup', [SettingController::class, 'databasebackup']);
    Route::resource('investors', InvestorController::class);
    Route::get('printinvestorledger/{id}', [InvestorController::class, 'printInvestorLedger'])->name('investor.printledger');

    # USER CONTROLLER
    Route::get('change-password', [UserController::class, 'changepassword']);
    Route::post('updateuserpassword', [UserController::class, 'updateuserpassword']);

    # INVESTOR
    Route::get('investreceivelist', [InvestController::class, 'investreceivelist'])->name('invest.receivelist');
    Route::get('investreceive', [InvestController::class, 'investreceive'])->name('invest.receive');
    Route::post('receivestore', [InvestController::class, 'receivestore'])->name('invest.receivestore');
    Route::get('investreturnlist', [InvestController::class, 'investreturnlist'])->name('invest.returnlist');
    Route::get('investreturn', [InvestController::class, 'investreturn'])->name('invest.return');
    Route::post('investreturnstore', [InvestController::class, 'investreturnstore'])->name('invest.returnstore');
    Route::get('investdelete/{id}', [InvestController::class, 'investdelete']);

    Route::get('fullcashbook', [CashbookController::class, 'fullcashbook']);
    Route::get('collection_adjust', [CollectionController::class, 'collection_adjust']);
    Route::get('datewisecashbook', [CashbookController::class, 'datewisecashbook']);
    Route::get('getdatewisecashbook', [CashbookController::class, 'getdatewisecashbook']);

    Route::get('bankdeposit', [BankTransactionController::class, 'bankdeposit']);
    Route::get('bankdepositdata', [BankTransactionController::class, 'bankdepositdata'])->name('bank.deposit');
    Route::get('addbankdeposit', [BankTransactionController::class, 'addbankdeposit'])->name('bank.adddeposit');
    Route::post('savebankdeposit', [BankTransactionController::class, 'savebankdeposit'])->name('bank.depositstore');
    Route::get('bankwithdraw', [BankTransactionController::class, 'bankwithdraw']);
    Route::get('bankwithdrawdata', [BankTransactionController::class, 'bankwithdrawdata'])->name('bank.withdraw');
    Route::get('addbankwithdraw', [BankTransactionController::class, 'addbankwithdraw'])->name('bank.addbankwithdraw');
    Route::post('savebankwithdraw', [BankTransactionController::class, 'savebankwithdraw'])->name('bank.withdrawstore');
    Route::get('deletebanktransaction/{id}', [BankTransactionController::class, 'deletebanktransaction'])->name('bank.deletebanktransaction');

    Route::resource('courier', CourierPaymentController::class);
    Route::get('courierpaymentdata', [CourierPaymentController::class, 'courierpaymentdata'])->name('courier.data');
    Route::get('check_unused_cashbook', [ReportController::class, 'check_unused_cashbook']);

    Route::get('due-report', [ReportController::class, 'duereport']);
    Route::get('getduecustomer', [ReportController::class, 'getduecustomer']);
    Route::get('printduecustomer', [ReportController::class, 'printduecustomer']);

    Route::get('serial-check', [ProductController::class, 'serialcheck']);
    Route::get('getserialstatus', [ProductController::class, 'getserialstatus']);
    # Commission
    Route::resource('commission', CommissionController::class);
    Route::resource('borrow', BorrowController::class);
    Route::resource('borrowhistory', BorrowHistoryController::class);
    Route::get('borrowreceivehistory', [BorrowHistoryController::class, 'borrowreceivehistory'])->name('receive.history');
    Route::get('borrowreceive', [BorrowHistoryController::class, 'borrowreceive'])->name('borrow.receive');
    Route::post('borrowreceivestore', [BorrowHistoryController::class, 'borrowreceivestore'])->name('receive.store');
    Route::get('borroreceivedelete/{id}', [BorrowHistoryController::class, 'destroy'])->name('receive.destroy');


    Route::get('borrow-report', [ReportController::class, 'borrowreport']);
    Route::get('getborrowreportview', [ReportController::class, 'getborrowreportview']);
    // Route::get('printBorrowReport', [PrintController::class, 'printBorrowReport']); // Commented out - PrintController not found

    Route::get('product-summery', [ReportController::class, 'productsummery']);
    Route::post('getproductsummeryreport', [ReportController::class, 'getproductsummeryreport']);


    Route::get('daily-summery', [ReportController::class, 'dailysummery']);
    Route::post('getdailysummeryreport', [ReportController::class, 'getdailysummeryreport']);

    Route::resource('warrantysender', WarrantySenderController::class);
    Route::resource('warrantyreceive', WarrantyReceiveProductController::class);

    Route::resource('purchasereturn', PurchaseReturnController::class);
    Route::get('getpurchaseinvoice', [PurchaseReturnController::class, 'getpurchaseinvoice'])->name('purchasereturn.invoice');

    # RETURN SECTION
    Route::resource('salereturn', SaleReturnController::class);
    Route::get('returninvoice', [SaleReturnController::class, 'returninvoice'])->name('salereturn.invoice');
    Route::get('lasteightdaysales', [SaleController::class, 'lasteightdaysales'])->name('sale.lasteightdaysales');
    Route::get('lasteightdayallsales', [SaleController::class, 'lasteightdayallsales'])->name('sale.lasteightdayallsales');
    Route::get('last8dyassalesummery', [SaleController::class, 'last8dyassalesummery'])->name('sale.last8dyassalesummery');

    Route::get('sale-return-report', [ReportController::class, 'salereturnreport']);
    Route::get('getsproductalereturnreport', [ReportController::class, 'getsproductalereturnreport']);

    Route::get('single-sms-send', [SMSController::class, 'singlesmssend'])->name('sms.single');
    Route::get('bulk-sms-send', [SMSController::class, 'bluksmssend'])->name('sms.bulk');

    Route::get('singlepurchaseproducts', [ProductController::class, 'singlepurchaseproducts']);
    Route::get('getpurchasesingleselectedproduct', [ProductController::class, 'getpurchasesingleselectedproduct']);
    Route::get('purchaseproductsearchs', [ProductController::class, 'purchaseproductsearchs']);
    Route::get('getpurchaseselectedproduct', [ProductController::class, 'getpurchaseselectedproduct']);
    Route::get('searchproducts', [ProductController::class, 'searchproducts'])->name('searchproducts');
    Route::get('getcompanywiseproduct', [ProductController::class, 'getcompanywiseproduct']);
    Route::get('getcompanywiseproductwithoutstock', [ProductController::class, 'getcompanywiseproductwithoutstock']);

    Route::get('productdatasearch', [ProductController::class, 'productdatasearch'])->name('product.datasearch');
    Route::get('getselectedproduct', [ProductController::class, 'getselectedproduct']);
    Route::get('singleproductselect', [ProductController::class, 'singleproductselect']);
    Route::get('singleproductsearchs', [ProductController::class, 'singleproductsearchs'])->name('product.sale_products');
    Route::get('singleproductsearchsstock', [ProductController::class, 'singleproductsearchsstock'])->name('product.sale_products_stock');
    Route::get('getbanktypewisebank', [BankController::class, 'getbanktypewisebank'])->name('getbanktypewisebank');

    # Exchange
    Route::resource('exchange', ExchangeController::class);
    Route::get('exchange-invoice', [ExchangeController::class, 'exchangeinvoice'])->name('exchange.invoice');
    Route::get('saleproductsearch', [ProductController::class, 'saleproductsearch']);
    Route::get('getsaleSingleselectedproduct', [ProductController::class, 'getsaleSingleselectedproduct']);
    Route::post('exchangestatuschange', [ExchangeController::class, 'exchangestatuschange'])->name('exchange.statuschange');

    // Old customer import routes - replaced with new import system above
    // Route::get('customerimport', [CustomerController::class, 'customerimport'])->name('customer.import');
    // Route::post('customerimportstore', [CustomerController::class, 'customerimportstore'])->name('customer.importstore');

    Route::get('customer-ledger-report', [ReportController::class, 'customerledgerreport']);
    Route::post('getcustomerlegderdata', [ReportController::class, 'getcustomerlegderdata']);
    Route::post('printCustomerLedgerSummery', [ReportController::class, 'printCustomerLedgerSummery']);
    //Customer Due Report
    Route::get('customer-due-report', [ReportController::class, 'customerduereport']);
    Route::post('getcustomerduedata', [ReportController::class, 'getcustomerduedata']);
    Route::post('printCustomerdueSummery', [ReportController::class, 'printCustomerdueSummery']);
    // Staff Due Report
    Route::get('staff-ledger-report', [ReportController::class, 'Staffledgerreport']);
    Route::post('getStafflegderdata', [ReportController::class, 'getStafflegderdata']);
    Route::post('printStaffLedgerSummery', [ReportController::class, 'printStaffLedgerSummery']);
    Route::get('importopeningstock', [ProductController::class, 'importopeningstock']);

    Route::get('updateproductpurchaseprice/{id}', [ProductController::class, 'updateproductpurchaseprice']);

    Route::get('product-filter-report', [ReportController::class, 'productfilterreport']);
    Route::post('getproductfilterreport', [ReportController::class, 'getproductfilterreport']);


    Route::get('trial-balance', [ReportController::class, 'trialBalance']);
    Route::get('balance-sheet', [ReportController::class, 'balanceSheet']);
    Route::get('/journals', [ReportController::class, 'journals']);


    Route::get('bank-ledger-report/{id}', [ReportController::class, 'bankledgerreport'])->name('bank.ledgerreport');
    Route::get('supplier-ledger-report/{id}', [ReportController::class, 'supplierledgerreport']);
    Route::get('customer-ledger-report/{id}', [ReportController::class, 'customerledgerreport']);
    Route::get('investor-ledger-report/{id}', [ReportController::class, 'investorledgerreport']);
});

require __DIR__ . '/auth.php';
require __DIR__ . '/abdullah.php';
