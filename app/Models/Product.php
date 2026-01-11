<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_name',
        'product_code',
        'weight',
        'category_id',
        'brand_id',
        'unit_id',
        'area_id',
        'warranty_id',
        'purchase_price',
        'sale_price',
        'status',
        'serial_status',
        'image',
        'company_id',
        'retail_price',
        'referral_amount',
        'box_size'
    ];

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function warranty()
    {
        return $this->belongsTo(Warranty::class, 'warranty_id', 'id');
    }

    public function product_color()
    {
        return $this->belongsToMany(Color::class, 'product_colors')->withPivot('color_code', 'purchase_price', 'sale_price', 'discount', 'discount_type', 'status')->withTimestamps();
    }

    public function stock()
    {
        return $this->hasOne(Stock::class, 'product_id', 'id');
    }

    public function damage_stock()
    {
        return $this->hasOne(DamageStock::class, 'product_id', 'id');
    }

    public function opstock()
    {
        return $this->hasMany(OpeningStock::class, 'product_id', 'id');
    }

    public function purchase_products()
    {
        return $this->hasMany(PurchaseProduct::class, 'product_id', 'id');
    }

    public function sale_product()
    {
        return $this->hasMany(SaleProduct::class, 'product_id', 'id');
    }


    public function serial_product()
    {
        return $this->hasMany(Product_serial::class, 'product_id', 'id');
    }

}
