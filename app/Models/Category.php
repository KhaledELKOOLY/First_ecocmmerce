<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
        'type'

    ];

    protected function casts()
    {
        return [
            'is_active' => 'boolean'
        ];
    }


    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
