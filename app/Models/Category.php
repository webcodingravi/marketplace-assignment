<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function subCategory()
    {
        return $this->hasMany(SubCategory::class);
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }
}
