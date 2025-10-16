<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'price', 'category', 'description', 'image'];
    protected $primaryKey = 'id';

public function histories()
{
    return $this->hasMany(History::class, 'product_id');
}

}
