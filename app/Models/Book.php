<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category',
        'quantity',
        'price',
        'publication_year',
        'description',
        'image', // Add this field
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'publication_year' => 'integer',
    ];

    /**
     
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return Storage::url($this->image);
        }
        return asset('images/no-book-cover.png'); 
    }

    
    protected static function booted()
    {
        static::forceDeleted(function ($book) {
            if ($book->image) {
                Storage::delete($book->image);
            }
        });
    }
}