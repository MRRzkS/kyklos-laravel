<?php

use App\Support\RecordStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_vendor', function (Blueprint $table) {
            $table->id('id_vendor');
            $table->string('vendor_name', 100);
            $table->string('contact_person', 100)->nullable();
            $table->string('phone', 25)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('address', 255)->nullable();

            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(RecordStatus::ACTIVE);
            $table->timestamps();
            $table->unsignedBigInteger('created_id')->nullable();
            $table->unsignedBigInteger('updated_id')->nullable();
        });

        Schema::create('m_customer', function (Blueprint $table) {
            $table->id('id_customer');
            $table->string('customer_name', 100);
            $table->string('contact_person', 100)->nullable();
            $table->string('phone', 25)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('address', 255)->nullable();

            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(RecordStatus::ACTIVE);
            $table->timestamps();
            $table->unsignedBigInteger('created_id')->nullable();
            $table->unsignedBigInteger('updated_id')->nullable();
        });

        Schema::create('m_item', function (Blueprint $table) {
            $table->id('id_item');
            $table->string('sku', 30)->unique();
            $table->string('item_name', 100);
            $table->string('unit', 20);
            $table->decimal('purchase_price', 15, 2)->default(0);
            $table->decimal('selling_price', 15, 2)->default(0);

            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(RecordStatus::ACTIVE);
            $table->timestamps();
            $table->unsignedBigInteger('created_id')->nullable();
            $table->unsignedBigInteger('updated_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_item');
        Schema::dropIfExists('m_customer');
        Schema::dropIfExists('m_vendor');
    }
};
