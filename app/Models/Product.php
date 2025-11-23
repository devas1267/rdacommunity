<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

   protected $fillable = [
    'name',
    'description',
    'price',
    'cv_percentage',
    'commissionable_value',
    'image',
    'file_path',
];

}
