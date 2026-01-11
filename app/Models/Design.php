<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Design extends Model
{
    /** @use HasFactory<\Database\Factories\DesignFactory> */
    use HasFactory; 
    protected $fillable = [
        'category_id',
        'title',
        'image',
        'description',
        'views_count',
    ]; 
    public function category()
{
    return $this->belongsTo(Category::class);
}
} 

