<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Manufacturer extends Model
{
    protected $fillable = ['name', 'country', 'state', 'is_imported'];
    protected $casts = ['is_imported' => 'boolean'];

    public function tires() { return $this->hasMany(Tire::class); }
}
