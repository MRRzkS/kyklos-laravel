<?php

use App\Support\RecordStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_order', function (Blueprint $table) {
            $table->id('id_purchase_order');
            $table->string('po_no', 30)->unique();
            $table->foreignId('id_vendor')->constrained('m_vendor', 'id_vendor');
            $table->date('order_date');
            $table->date('expected_date')->nullable();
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

        Schema::create('detail_purchase_order', function (Blueprint $table) {
            $table->id('id_detail_purchase_order');
            $table->foreignId('id_purchase_order')
                ->constrained('purchase_order', 'id_purchase_order')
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
        Schema::dropIfExists('detail_purchase_order');
        Schema::dropIfExists('purchase_order');
    }
};
