<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasUuids;

        protected $table = 'books';

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'stock',
        'isbn',
        'category',
        'description',
        'cover_image',
        'language',
        'shelf_location',
        'status',
    ];

    protected $keyType = 'string';
    public $incrementing = false;
}
