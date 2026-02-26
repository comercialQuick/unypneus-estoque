<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Tire extends Model
{
    protected $fillable = [
        'brand', 'model', 'manufacturer_id', 'width_mm', 'aspect_ratio',
        'rim_inch', 'ply_rating', 'load_index', 'speed_index',
        'tread_type', 'segment', 'ean',
    ];

    public function manufacturer() { return $this->belongsTo(Manufacturer::class); }
    public function stockLots() { return $this->hasMany(StockLot::class); }

    public function getSizeAttribute(): string
    {
        $parts = [];
        if ($this->width_mm) $parts[] = $this->width_mm;
        if ($this->aspect_ratio) $parts[] = '/' . $this->aspect_ratio;
        if ($this->rim_inch) $parts[] = ' R' . $this->rim_inch;
        return implode('', $parts) ?: '-';
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->brand} {$this->model} {$this->size}";
    }
}
