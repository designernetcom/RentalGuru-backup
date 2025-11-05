<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'thumb_image',
        'name',
        'slug',
        'vendor_id',
        'category_id',
        'sub_category_id',
        'child_category_id',
        'brand_id',
        'qty',
        'short_description',
        'long_description',
        'video_link',
        'sku',
        'price',
        'offer_price',
        'offer_start_date',
        'offer_end_date',
        'product_type',
        'status',
        'is_approved',
        'is_featured',
        'seo_title',
        'seo_description',
        'is_rentable',
        'rent_price_1_month',
        'rent_price_6_months',
        'rent_price_12_months',
        'rent_qty',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function productImageGalleries()
    {
        return $this->hasMany(ProductImageGallery::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function childCategory()
    {
        return $this->belongsTo(ChildCategory::class, 'child_category_id');
    }
    public function scopeForPurchase($query)
    {
        return $query->whereNotNull('price')->orWhereNotNull('offer_price');
    }

    // Scope for rent products (has any rental price)
    public function scopeForRent($query)
    {
        return $query->whereNotNull('rent_price_1_month')
                     ->orWhereNotNull('rent_price_6_months')
                     ->orWhereNotNull('rent_price_12_months');
    }
}