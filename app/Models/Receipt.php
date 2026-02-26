<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $fillable = [
        'nfe_invoice_id', 'warehouse_id', 'receipt_date', 'received_by_id',
        'company_freight_total', 'company_freight_carrier_id', 'company_freight_cte',
        'allocation_method', 'notes',
    ];

    protected $casts = [
        'receipt_date' => 'date',
        'company_freight_total' => 'decimal:2',
    ];

    public function invoice() { return $this->belongsTo(NfeInvoice::class, 'nfe_invoice_id'); }
    public function warehouse() { return $this->belongsTo(Warehouse::class); }
    public function receivedBy() { return $this->belongsTo(User::class, 'received_by_id'); }
    public function freightCarrier() { return $this->belongsTo(Carrier::class, 'company_freight_carrier_id'); }
    public function stockLots() { return $this->hasMany(StockLot::class); }
}
