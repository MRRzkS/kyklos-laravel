<?php

use App\Support\RecordStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_order', function (Blueprint $table) {
            $table->id('id_sales_order');
            $table->string('so_no', 30)->unique();
            $table->foreignId('id_customer')->constrained('m_customer', 'id_customer');
            $table->date('order_date');
            $table->date('due_date')->nullable();
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('vat_percent', 5, 2)->default(0);
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);

            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(RecordStatus::ACTIVE);
            $table->timestamps();
            $table->unsignedBigInteger('created_id')->nullable();
            $table->unsignedBigInteger('updated_id')->nullable();
        });

        Schema::create('detail_sales_order', function (Blueprint $table) {
            $table->id('id_detail_sales_order');
            $table->foreignId('id_sales_order')
                ->constrained('sales_order', 'id_sales_order')
                ->cascadeOnDelete();
            $table->foreignId('id_item')->constrained('m_item', 'id_item');
            $table->unsignedInteger('quantity');
            $table->decimal('price', 15, 2);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('line_total', 15, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_sales_order');
        Schema::dropIfExists('sales_order');
    }
};
