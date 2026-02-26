<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{NfeInvoice, NfeItem, Receipt, StockLot, StockMovement, SaleOrder, SaleLine, Tire, Supplier, Carrier, Warehouse, Customer, User};

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $supplier = Supplier::first();
        $carrier = Carrier::first();
        $user = User::first();
        $warehouse1 = Warehouse::where('name', 'like', '%Perd%')->first();
        $warehouse2 = Warehouse::where('name', 'like', '%Betim%')->first();
        $customer = Customer::first();
        $tires = Tire::all();

        // NF-e 1 - Bridgestone (Received)
        $nfe1 = NfeInvoice::create([
            'access_key' => '32260245987005031158550010000405831799399508',
            'number' => '2712303',
            'series' => '1',
            'issue_datetime' => '2026-02-14 11:58:07',
            'purchase_date' => '2026-02-14',
            'supplier_id' => $supplier->id,
            'carrier_id' => $carrier->id,
            'v_prod' => 374796.00,
            'v_nf' => 379659.43,
            'v_frete' => 4872.34,
            'freight_mode' => 'CIF',
        ]);

        // NF-e Items
        $items = [
            ['desc' => 'PNEU 295/80R22.5 R268 152/148M TL', 'qty' => 60, 'price' => 1345.71, 'tire_idx' => 1],
            ['desc' => 'PNEU 295/80R22.5 R269 152/148L TL', 'qty' => 40, 'price' => 1456.90, 'tire_idx' => 2],
            ['desc' => 'PNEU 295/80R22.5 R283A 152/148L TL', 'qty' => 50, 'price' => 1389.50, 'tire_idx' => 3],
            ['desc' => 'PNEU 275/80R22.5 R250 149/146L TL', 'qty' => 30, 'price' => 1267.80, 'tire_idx' => 0],
            ['desc' => 'PNEU 295/80R22.5 FD663 152/148L TL', 'qty' => 25, 'price' => 1198.45, 'tire_idx' => 4],
            ['desc' => 'PNEU 295/80R22.5 FS561 152/148L TL', 'qty' => 20, 'price' => 1156.30, 'tire_idx' => 6],
        ];

        $nfeItems = [];
        foreach ($items as $i => $item) {
            $nfeItems[] = NfeItem::create([
                'invoice_id' => $nfe1->id,
                'tire_id' => $tires[$item['tire_idx']]->id ?? null,
                'description' => $item['desc'],
                'ncm' => '40111000',
                'cfop' => '6101',
                'unit' => 'UN',
                'quantity' => $item['qty'],
                'unit_price' => $item['price'],
                'total' => $item['qty'] * $item['price'],
            ]);
        }

        // Receipt
        $receipt = Receipt::create([
            'nfe_invoice_id' => $nfe1->id,
            'warehouse_id' => $warehouse1->id,
            'receipt_date' => '2026-02-15',
            'received_by_id' => $user->id,
            'company_freight_total' => 4872.34,
            'company_freight_carrier_id' => $carrier->id,
            'allocation_method' => 'proportional_value',
            'notes' => 'Recebimento NF-e 2712303 - Bridgestone',
        ]);

        // Stock Lots
        $lotData = [
            ['item_idx' => 0, 'tire_idx' => 1, 'qty' => 60, 'cost' => 1345.71, 'wh' => $warehouse1->id],
            ['item_idx' => 1, 'tire_idx' => 2, 'qty' => 40, 'cost' => 1456.90, 'wh' => $warehouse1->id],
            ['item_idx' => 2, 'tire_idx' => 3, 'qty' => 50, 'cost' => 1389.50, 'wh' => $warehouse2->id],
            ['item_idx' => 3, 'tire_idx' => 0, 'qty' => 30, 'cost' => 1267.80, 'wh' => $warehouse2->id],
            ['item_idx' => 4, 'tire_idx' => 4, 'qty' => 25, 'cost' => 1198.45, 'wh' => $warehouse1->id],
            ['item_idx' => 5, 'tire_idx' => 6, 'qty' => 20, 'cost' => 1156.30, 'wh' => $warehouse2->id],
        ];

        $lots = [];
        foreach ($lotData as $l) {
            $tire = $tires[$l['tire_idx']];
            $lot = StockLot::create([
                'receipt_id' => $receipt->id,
                'nfe_item_id' => $nfeItems[$l['item_idx']]->id,
                'supplier_id' => $supplier->id,
                'tire_id' => $tire->id,
                'warehouse_id' => $l['wh'],
                'purchase_unit_price' => $l['cost'],
                'unit_cost_gross' => $l['cost'],
                'allocated_invoice_extra' => 0,
                'allocated_company_freight' => round(4872.34 / 225 * $l['qty'] / $l['qty'], 4),
                'quantity_received' => $l['qty'],
                'quantity_available' => $l['qty'],
            ]);
            $lots[] = $lot;

            StockMovement::create([
                'kind' => 'IN',
                'movement_date' => '2026-02-15 10:30:00',
                'warehouse_id' => $l['wh'],
                'lot_id' => $lot->id,
                'tire_id' => $tire->id,
                'quantity' => $l['qty'],
                'performed_by_id' => $user->id,
                'reference' => 'NF-e #2712303',
                'notes' => 'Entrada via recebimento',
            ]);
        }

        // NF-e 2 - Pending
        $nfe2 = NfeInvoice::create([
            'access_key' => '32260245987005031158550010000412111799399509',
            'number' => '2712411',
            'series' => '1',
            'issue_datetime' => '2026-02-22 14:32:07',
            'purchase_date' => '2026-02-22',
            'supplier_id' => $supplier->id,
            'carrier_id' => $carrier->id,
            'v_prod' => 174896.74,
            'v_nf' => 178965.49,
            'v_frete' => 3200.00,
            'freight_mode' => 'CIF',
        ]);

        NfeItem::create([
            'invoice_id' => $nfe2->id,
            'tire_id' => $tires[7]->id ?? null,
            'description' => 'PNEU 295/80R22.5 KMAX S 152/148M TL',
            'ncm' => '40111000',
            'cfop' => '6101',
            'unit' => 'UN',
            'quantity' => 80,
            'unit_price' => 1298.50,
            'total' => 103880.00,
        ]);

        NfeItem::create([
            'invoice_id' => $nfe2->id,
            'tire_id' => $tires[8]->id ?? null,
            'description' => 'PNEU 295/80R22.5 FR01 152/148M TL',
            'ncm' => '40111000',
            'cfop' => '6101',
            'unit' => 'UN',
            'quantity' => 50,
            'unit_price' => 1420.33,
            'total' => 71016.74,
        ]);

        // Sale
        $sale = SaleOrder::create([
            'customer_id' => $customer->id,
            'warehouse_id' => $warehouse1->id,
            'sold_by_id' => $user->id,
            'sale_date' => '2026-02-20 09:15:00',
            'delivery_type' => 'UNY_DELIVERY',
            'delivery_address' => 'Av. Papa João XXIII, 2843 - Perdões/MG',
            'notes' => 'Pedido 843 - H.I. Transportes',
        ]);

        SaleLine::create([
            'sale_order_id' => $sale->id,
            'lot_id' => $lots[0]->id,
            'quantity' => 10,
            'unit_sale_price' => 1749.42,
        ]);

        $lots[0]->decrement('quantity_available', 10);

        SaleLine::create([
            'sale_order_id' => $sale->id,
            'lot_id' => $lots[1]->id,
            'quantity' => 8,
            'unit_sale_price' => 1893.97,
        ]);

        $lots[1]->decrement('quantity_available', 8);

        // Exit movements
        StockMovement::create([
            'kind' => 'OUT',
            'movement_date' => '2026-02-20 09:15:00',
            'warehouse_id' => $warehouse1->id,
            'lot_id' => $lots[0]->id,
            'tire_id' => $lots[0]->tire_id,
            'quantity' => -10,
            'performed_by_id' => $user->id,
            'reference' => 'Venda #' . $sale->id,
        ]);

        StockMovement::create([
            'kind' => 'OUT',
            'movement_date' => '2026-02-20 09:15:00',
            'warehouse_id' => $warehouse1->id,
            'lot_id' => $lots[1]->id,
            'tire_id' => $lots[1]->tire_id,
            'quantity' => -8,
            'performed_by_id' => $user->id,
            'reference' => 'Venda #' . $sale->id,
        ]);

        echo "Demo data created successfully!\n";
    }
}
