<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;

class Product extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'title',
        'brand_id',
        'category_id',
        'content',
        'price',
        'status',
    ];

    // علاقة مع البراند
    public function brand()
    {
       return $this->belongsTo(Brand::class);
    }

    // علاقة مع التصنيف
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
{
    return $this->belongsToMany(Order::class)
                ->withPivot('quantity','price')
                ->withTimestamps();
}

    // تعريف مجموعات الصور
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('main_image')->singleFile();
        $this->addMediaCollection('gallery');
    }
}
