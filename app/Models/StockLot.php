<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockLot extends Model
{
    protected $fillable = [
        'receipt_id', 'nfe_item_id', 'supplier_id', 'tire_id', 'warehouse_id',
        'purchase_unit_price', 'unit_cost_gross', 'allocated_invoice_extra',
        'allocated_company_freight', 'quantity_received', 'quantity_available',
    ];

    protected $casts = [
        'purchase_unit_price' => 'decimal:2', 'unit_cost_gross' => 'decimal:4',
        'allocated_invoice_extra' => 'decimal:4', 'allocated_company_freight' => 'decimal:4',
        'quantity_received' => 'decimal:3', 'quantity_available' => 'decimal:3',
    ];

    public function receipt() { return $this->belongsTo(Receipt::class); }
    public function nfeItem() { return $this->belongsTo(NfeItem::class, 'nfe_item_id'); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function tire() { return $this->belongsTo(Tire::class); }
    public function warehouse() { return $this->belongsTo(Warehouse::class); }
    public function saleLines() { return $this->hasMany(SaleLine::class, 'lot_id'); }

    public function getSuggestedPriceAttribute(): float
    {
        return round($this->unit_cost_gross * 1.3, 2);
    }
}
