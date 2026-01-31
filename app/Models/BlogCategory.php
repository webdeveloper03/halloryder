<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_name',
        'category_slug',
        'created_by',
        'updated_by',
        'category_status',
    ];

    public function categoryBlogsCount(){
        return Blog::where('category_id', $this->id)->count();
    }
}
