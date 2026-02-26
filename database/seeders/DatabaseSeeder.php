<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Manufacturer, Tire, Supplier, Carrier, Customer, Warehouse};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@unypneus.com.br'], [
            'name' => 'Administrador',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $bridgestone = Manufacturer::firstOrCreate(['name' => 'Bridgestone'], ['country' => 'Brasil', 'state' => 'SP']);
        $pirelli = Manufacturer::firstOrCreate(['name' => 'Pirelli'], ['country' => 'Brasil', 'state' => 'SP']);
        $goodyear = Manufacturer::firstOrCreate(['name' => 'Goodyear'], ['country' => 'Brasil', 'state' => 'SP']);
        $michelin = Manufacturer::firstOrCreate(['name' => 'Michelin'], ['country' => 'Brasil', 'state' => 'RJ']);
        $continental = Manufacturer::firstOrCreate(['name' => 'Continental'], ['country' => 'Brasil', 'state' => 'BA']);
        $firestone = Manufacturer::firstOrCreate(['name' => 'Firestone'], ['country' => 'Brasil', 'state' => 'SP']);

        Tire::firstOrCreate(['brand' => 'Bridgestone', 'model' => 'R268'], ['manufacturer_id' => $bridgestone->id, 'width_mm' => 295, 'aspect_ratio' => 80, 'rim_inch' => '22.5', 'segment' => 'Carga']);
        Tire::firstOrCreate(['brand' => 'Bridgestone', 'model' => 'R269'], ['manufacturer_id' => $bridgestone->id, 'width_mm' => 295, 'aspect_ratio' => 80, 'rim_inch' => '22.5', 'segment' => 'Carga']);
        Tire::firstOrCreate(['brand' => 'Bridgestone', 'model' => 'R283A'], ['manufacturer_id' => $bridgestone->id, 'width_mm' => 295, 'aspect_ratio' => 80, 'rim_inch' => '22.5', 'segment' => 'Carga']);
        Tire::firstOrCreate(['brand' => 'Bridgestone', 'model' => 'R250'], ['manufacturer_id' => $bridgestone->id, 'width_mm' => 275, 'aspect_ratio' => 80, 'rim_inch' => '22.5', 'segment' => 'Carga']);
        Tire::firstOrCreate(['brand' => 'Firestone', 'model' => 'FS561'], ['manufacturer_id' => $firestone->id, 'width_mm' => 295, 'aspect_ratio' => 80, 'rim_inch' => '22.5', 'segment' => 'Carga']);
        Tire::firstOrCreate(['brand' => 'Firestone', 'model' => 'FD663'], ['manufacturer_id' => $firestone->id, 'width_mm' => 295, 'aspect_ratio' => 80, 'rim_inch' => '22.5', 'segment' => 'Carga']);
        Tire::firstOrCreate(['brand' => 'Firestone', 'model' => 'FS557'], ['manufacturer_id' => $firestone->id, 'width_mm' => 275, 'aspect_ratio' => 80, 'rim_inch' => '22.5', 'segment' => 'Carga']);
        Tire::firstOrCreate(['brand' => 'Pirelli', 'model' => 'FR01'], ['manufacturer_id' => $pirelli->id, 'width_mm' => 295, 'aspect_ratio' => 80, 'rim_inch' => '22.5', 'segment' => 'Carga']);
        Tire::firstOrCreate(['brand' => 'Goodyear', 'model' => 'KMAX S'], ['manufacturer_id' => $goodyear->id, 'width_mm' => 295, 'aspect_ratio' => 80, 'rim_inch' => '22.5', 'segment' => 'Carga']);

        Supplier::firstOrCreate(['legal_name' => 'BRIDGESTONE DO BRASIL INDUSTRIA E COMERCIO LTDA'], [
            'trade_name' => 'Bridgestone', 'cnpj' => '45.987.005/0311-58',
            'city' => 'Santo André', 'uf' => 'SP', 'country' => 'BR',
        ]);

        Carrier::firstOrCreate(['legal_name' => 'FERNANDO DIAS LOGISTICA LTDA'], [
            'trade_name' => 'Fernando Dias', 'cnpj' => '08.070.984/0002-70',
            'city' => 'São Paulo', 'uf' => 'SP',
        ]);
        Carrier::firstOrCreate(['legal_name' => 'H I TRANSPORTES LTDA'], [
            'trade_name' => 'HI Transportes', 'cnpj' => '57.497.539/0001-44',
            'city' => 'Perdões', 'uf' => 'MG',
        ]);

        Customer::firstOrCreate(['name' => 'Thiago - Perdões'], ['city' => 'Perdões', 'state' => 'MG']);
        Customer::firstOrCreate(['name' => 'Cliente Betim'], ['city' => 'Betim', 'state' => 'MG']);

        Warehouse::firstOrCreate(['name' => 'Depósito Perdões'], ['city' => 'Perdões', 'state' => 'MG']);
        Warehouse::firstOrCreate(['name' => 'Depósito Betim'], ['city' => 'Betim', 'state' => 'MG']);
    }
}
