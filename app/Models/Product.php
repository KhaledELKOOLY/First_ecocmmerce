<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'description',
        'category_id',
        'storage'
    ];


    protected function casts()
    {
        return [
            'price' => 'float'
        ];
    }

    public function category()
    {
        return $this->has(Category::class);
    }
}
