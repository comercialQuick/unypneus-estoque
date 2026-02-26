<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'user'])->default('user');
            $table->rememberToken();
            $table->timestamps();
        });

        // Manufacturers (Fabricantes)
        Schema::create('manufacturers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('country', 100)->default('Brasil');
            $table->string('state', 100)->default('');
            $table->boolean('is_imported')->default(false);
            $table->timestamps();
        });

        // Tires (Pneus - Catálogo)
        Schema::create('tires', function (Blueprint $table) {
            $table->id();
            $table->string('brand', 120);
            $table->string('model', 120);
            $table->foreignId('manufacturer_id')->nullable()->constrained('manufacturers')->nullOnDelete();
            $table->integer('width_mm')->nullable();
            $table->integer('aspect_ratio')->nullable();
            $table->string('rim_inch', 10)->nullable();
            $table->string('ply_rating', 50)->default('');
            $table->string('load_index', 20)->default('');
            $table->string('speed_index', 10)->default('');
            $table->string('tread_type', 60)->default('');
            $table->string('segment', 60)->default('');
            $table->string('ean', 14)->default('');
            $table->timestamps();
        });

        // Suppliers (Fornecedores)
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('legal_name', 250);
            $table->string('trade_name', 250)->default('');
            $table->string('cnpj', 18)->default('');
            $table->string('ie', 30)->default('');
            $table->string('address', 250)->default('');
            $table->string('city', 120)->default('');
            $table->string('uf', 2)->default('');
            $table->string('country', 80)->default('BR');
            $table->timestamps();
        });

        // Carriers (Transportadoras)
        Schema::create('carriers', function (Blueprint $table) {
            $table->id();
            $table->string('legal_name', 250);
            $table->string('trade_name', 250)->default('');
            $table->string('cnpj', 18)->default('');
            $table->string('ie', 30)->default('');
            $table->string('address', 250)->default('');
            $table->string('city', 120)->default('');
            $table->string('uf', 2)->default('');
            $table->timestamps();
        });

        // Customers (Clientes)
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 250);
            $table->string('cnpj_cpf', 18)->default('');
            $table->string('email', 320)->default('');
            $table->string('phone', 40)->default('');
            $table->string('address', 250)->default('');
            $table->string('city', 120)->default('');
            $table->string('state', 2)->default('');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Warehouses (Depósitos)
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('city', 120)->default('');
            $table->string('state', 2)->default('');
            $table->string('address', 250)->default('');
            $table->timestamps();
        });

        // NF-e Invoices (Notas Fiscais)
        Schema::create('nfe_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('access_key', 44)->default('');
            $table->string('number', 20)->default('');
            $table->string('series', 10)->default('');
            $table->datetime('issue_datetime')->nullable();
            $table->date('purchase_date')->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->decimal('v_prod', 14, 2)->default(0);
            $table->decimal('v_nf', 14, 2)->default(0);
            $table->decimal('v_frete', 14, 2)->default(0);
            $table->decimal('v_seg', 14, 2)->default(0);
            $table->decimal('v_desc', 14, 2)->default(0);
            $table->decimal('v_outro', 14, 2)->default(0);
            $table->decimal('v_icms', 14, 2)->default(0);
            $table->decimal('v_ipi', 14, 2)->default(0);
            $table->decimal('v_pis', 14, 2)->default(0);
            $table->decimal('v_cofins', 14, 2)->default(0);
            $table->integer('freight_mode')->default(0);
            $table->foreignId('carrier_id')->nullable()->constrained('carriers')->nullOnDelete();
            $table->string('cte_number', 40)->default('');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // NF-e Items (Itens da Nota Fiscal)
        Schema::create('nfe_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('nfe_invoices')->cascadeOnDelete();
            $table->foreignId('tire_id')->nullable()->constrained('tires')->nullOnDelete();
            $table->string('supplier_product_code', 60)->default('');
            $table->string('ean', 14)->default('');
            $table->string('description', 300);
            $table->string('ncm', 20)->default('');
            $table->string('cfop', 10)->default('');
            $table->string('unit', 10)->default('UN');
            $table->decimal('quantity', 14, 3)->default(0);
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->decimal('v_icms', 14, 2)->default(0);
            $table->decimal('v_ipi', 14, 2)->default(0);
            $table->decimal('v_pis', 14, 2)->default(0);
            $table->decimal('v_cofins', 14, 2)->default(0);
            $table->timestamps();
        });

        // Receipts (Recebimentos)
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nfe_invoice_id')->constrained('nfe_invoices');
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->date('receipt_date');
            $table->foreignId('received_by_id')->constrained('users');
            $table->decimal('company_freight_total', 14, 2)->default(0);
            $table->foreignId('company_freight_carrier_id')->nullable()->constrained('carriers')->nullOnDelete();
            $table->string('company_freight_cte', 60)->default('');
            $table->enum('allocation_method', ['per_unit', 'proportional_value'])->default('per_unit');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Stock Lots (Lotes de Estoque)
        Schema::create('stock_lots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receipt_id')->constrained('receipts');
            $table->foreignId('nfe_item_id')->constrained('nfe_items');
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->foreignId('tire_id')->nullable()->constrained('tires')->nullOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->decimal('purchase_unit_price', 14, 2)->default(0);
            $table->decimal('unit_cost_gross', 14, 4)->default(0);
            $table->decimal('allocated_invoice_extra', 14, 4)->default(0);
            $table->decimal('allocated_company_freight', 14, 4)->default(0);
            $table->decimal('quantity_received', 14, 3)->default(0);
            $table->decimal('quantity_available', 14, 3)->default(0);
            $table->timestamps();
        });

        // Stock Movements (Movimentações de Estoque)
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->enum('kind', ['IN', 'OUT', 'TRANSFER', 'ADJUST']);
            $table->datetime('movement_date');
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->foreignId('lot_id')->nullable()->constrained('stock_lots')->nullOnDelete();
            $table->foreignId('tire_id')->nullable()->constrained('tires')->nullOnDelete();
            $table->decimal('quantity', 14, 3)->default(0);
            $table->foreignId('performed_by_id')->constrained('users');
            $table->string('reference', 120)->default('');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Sale Orders (Pedidos de Venda)
        Schema::create('sale_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->foreignId('sold_by_id')->constrained('users');
            $table->datetime('sale_date');
            $table->enum('delivery_type', ['PICKUP', 'UNY_DELIVERY', 'CARRIER_DELIVERY'])->default('PICKUP');
            $table->string('delivery_address', 300)->default('');
            $table->foreignId('carrier_id')->nullable()->constrained('carriers')->nullOnDelete();
            $table->decimal('freight_total', 14, 2)->default(0);
            $table->boolean('freight_is_per_unit')->default(false);
            $table->decimal('freight_unit_value', 14, 2)->default(0);
            $table->string('pickup_by_name', 200)->default('');
            $table->string('pickup_by_document', 50)->default('');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Sale Lines (Itens da Venda)
        Schema::create('sale_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_order_id')->constrained('sale_orders')->cascadeOnDelete();
            $table->foreignId('lot_id')->constrained('stock_lots');
            $table->decimal('quantity', 14, 3)->default(0);
            $table->decimal('unit_sale_price', 14, 2)->default(0);
            $table->timestamps();
        });

        // Password reset tokens
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Sessions
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_lines');
        Schema::dropIfExists('sale_orders');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stock_lots');
        Schema::dropIfExists('receipts');
        Schema::dropIfExists('nfe_items');
        Schema::dropIfExists('nfe_invoices');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('carriers');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('tires');
        Schema::dropIfExists('manufacturers');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
