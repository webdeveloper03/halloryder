<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'blog_title',
        'category_id',
        'blog_tags',
        'blog_slug',
        'blog_featured_image',
        'blog_description',
        'meta_title',
        'created_by',
        'updated_by',
        'blog_status',
    ];

    public function blog_category_details(){
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function categoryPproductsCount($category_id){
        return Blog::where('blog_category', $category_id)->count();
    }

    public function addedby_details(){
        return $this->belongsTo(Admin::class, 'created_by');
    }
}
