<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NfeInvoice extends Model
{
    protected $fillable = [
        'access_key', 'number', 'series', 'issue_datetime', 'purchase_date',
        'supplier_id', 'v_prod', 'v_nf', 'v_frete', 'v_seg', 'v_desc', 'v_outro',
        'v_icms', 'v_ipi', 'v_pis', 'v_cofins',
        'freight_mode', 'carrier_id', 'cte_number', 'notes',
    ];

    protected $casts = [
        'issue_datetime' => 'datetime',
        'purchase_date' => 'date',
        'v_prod' => 'decimal:2', 'v_nf' => 'decimal:2', 'v_frete' => 'decimal:2',
        'v_seg' => 'decimal:2', 'v_desc' => 'decimal:2', 'v_outro' => 'decimal:2',
        'v_icms' => 'decimal:2', 'v_ipi' => 'decimal:2',
        'v_pis' => 'decimal:2', 'v_cofins' => 'decimal:2',
    ];

    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function carrier() { return $this->belongsTo(Carrier::class); }
    public function items() { return $this->hasMany(NfeItem::class, 'invoice_id'); }
    public function receipts() { return $this->hasMany(Receipt::class, 'nfe_invoice_id'); }

    public function getIsReceivedAttribute(): bool
    {
        return $this->receipts()->exists();
    }
}
