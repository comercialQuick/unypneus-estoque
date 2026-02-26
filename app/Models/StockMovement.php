<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'kind', 'movement_date', 'warehouse_id', 'lot_id', 'tire_id',
        'quantity', 'performed_by_id', 'reference', 'notes',
    ];

    protected $casts = [
        'movement_date' => 'datetime',
        'quantity' => 'decimal:3',
    ];

    public function warehouse() { return $this->belongsTo(Warehouse::class); }
    public function lot() { return $this->belongsTo(StockLot::class, 'lot_id'); }
    public function tire() { return $this->belongsTo(Tire::class); }
    public function performedBy() { return $this->belongsTo(User::class, 'performed_by_id'); }
}
