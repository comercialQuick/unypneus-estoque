<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SaleOrder extends Model
{
    protected $fillable = [
        'customer_id', 'warehouse_id', 'sold_by_id', 'sale_date',
        'delivery_type', 'delivery_address', 'carrier_id',
        'freight_total', 'freight_is_per_unit', 'freight_unit_value',
        'pickup_by_name', 'pickup_by_document', 'notes',
    ];

    protected $casts = [
        'sale_date' => 'datetime',
        'freight_total' => 'decimal:2',
        'freight_unit_value' => 'decimal:2',
        'freight_is_per_unit' => 'boolean',
    ];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function warehouse() { return $this->belongsTo(Warehouse::class); }
    public function soldBy() { return $this->belongsTo(User::class, 'sold_by_id'); }
    public function carrier() { return $this->belongsTo(Carrier::class); }
    public function lines() { return $this->hasMany(SaleLine::class); }

    public function getTotalAttribute(): float
    {
        return $this->lines->sum(fn($l) => $l->quantity * $l->unit_sale_price);
    }

    public function getTotalQuantityAttribute(): float
    {
        return $this->lines->sum('quantity');
    }

    public function getDeliveryTypeLabelAttribute(): string
    {
        return match($this->delivery_type) {
            'PICKUP' => 'Retirada',
            'UNY_DELIVERY' => 'Entrega UnyPneus',
            'CARRIER_DELIVERY' => 'Transportadora',
            default => $this->delivery_type,
        };
    }
}
