<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SalesFavorite extends Model
{
    protected $fillable = [
        'sales_id',
        'product_id',
    ];

    public function product() {
        return $this->belongsTo(Product::class);
    }
}
