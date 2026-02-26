<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = ['name', 'city', 'state', 'address'];

    public function stockLots() { return $this->hasMany(StockLot::class); }

    public function getTotalStockAttribute(): float
    {
        return $this->stockLots()->sum('quantity_available');
    }
}
