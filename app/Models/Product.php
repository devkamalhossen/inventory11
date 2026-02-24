<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];
    
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function brand(){
        return $this->belongsTo(Brand::class, 'brand_id', 'id');
    }

    public function category(){
        return $this->belongsTo(Category::class, 'category_id','id');
    }

    public function warehouse(){
        return $this->belongsTo(Warehouse::class, 'warehouse_id','id');
    }

    public function supplier(){
        return $this->belongsTo(Supplier::class, 'supplier_id','id');
    }
    

    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class, 'product_id');
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'product_id');
    }
}
