<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'owner_id',
        'product_name',
        'short_tagline',
        'problem_solved',
        'target_market',
        'status',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function features()
    {
        return $this->hasMany(ProductFeature::class);
    }

    public function pricings()
    {
        return $this->hasMany(ProductPricing::class);
    }

    public function commissions()
    {
        return $this->hasMany(ProductCommission::class);
    }

    public function assets()
    {
        return $this->hasMany(ProductAsset::class);
    }
}
