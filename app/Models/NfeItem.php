<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NfeItem extends Model
{
    protected $fillable = [
        'invoice_id', 'tire_id', 'supplier_product_code', 'ean', 'description',
        'ncm', 'cfop', 'unit', 'quantity', 'unit_price', 'total',
        'v_icms', 'v_ipi', 'v_pis', 'v_cofins',
    ];

    protected $casts = [
        'quantity' => 'decimal:3', 'unit_price' => 'decimal:2', 'total' => 'decimal:2',
        'v_icms' => 'decimal:2', 'v_ipi' => 'decimal:2',
        'v_pis' => 'decimal:2', 'v_cofins' => 'decimal:2',
    ];

    public function invoice() { return $this->belongsTo(NfeInvoice::class, 'invoice_id'); }
    public function tire() { return $this->belongsTo(Tire::class); }
}
