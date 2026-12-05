<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;
    protected $fillable = ['category_id', 'title', 'content', 'slug'];

    public function category()
    {
         return $this->belongsTo(Category::class);
    }
}
