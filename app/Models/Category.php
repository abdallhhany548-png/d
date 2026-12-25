<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasImage;

    protected $fillable = ['name', 'description', 'image'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
