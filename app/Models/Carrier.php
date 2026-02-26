<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Carrier extends Model
{
    protected $fillable = ['legal_name', 'trade_name', 'cnpj', 'ie', 'address', 'city', 'uf'];

    public function getDisplayNameAttribute(): string
    {
        return $this->trade_name ?: $this->legal_name;
    }
}
