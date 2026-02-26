<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['legal_name', 'trade_name', 'cnpj', 'ie', 'address', 'city', 'uf', 'country'];

    public function invoices() { return $this->hasMany(NfeInvoice::class); }

    public function getDisplayNameAttribute(): string
    {
        return $this->trade_name ?: $this->legal_name;
    }
}
