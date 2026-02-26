<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'cnpj_cpf', 'email', 'phone', 'address', 'city', 'state', 'notes'];

    public function saleOrders() { return $this->hasMany(SaleOrder::class); }
}
