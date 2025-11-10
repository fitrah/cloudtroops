<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LeadIntent extends Model
{
    protected $fillable = [
        'sales_id',
        'product_id',
        'prospect_description',
        'status',
    ];

    public function product() {
        return $this->belongsTo(Product::class);
    }
}
