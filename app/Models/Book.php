<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category',
        'quantity',
        'price',
        'publication_year'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'publication_year' => 'integer'
    ];
}