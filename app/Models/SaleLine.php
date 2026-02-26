<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SaleLine extends Model
{
    protected $fillable = ['sale_order_id', 'lot_id', 'quantity', 'unit_sale_price'];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_sale_price' => 'decimal:2',
    ];

    public function saleOrder() { return $this->belongsTo(SaleOrder::class); }
    public function lot() { return $this->belongsTo(StockLot::class, 'lot_id'); }

    public function getSubtotalAttribute(): float
    {
        return round($this->quantity * $this->unit_sale_price, 2);
    }
}
