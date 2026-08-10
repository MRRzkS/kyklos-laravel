<?php

use App\Support\RecordStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment', function (Blueprint $table) {
            $table->id('id_payment');
            $table->foreignId('id_sales_order')->constrained('sales_order', 'id_sales_order');
            $table->string('payment_channel', 20);
            $table->string('channel_code', 30)->nullable();

            // The reference we send to Xendit; also the key its callbacks come back with.
            $table->string('external_id', 60)->unique();
            $table->string('xendit_reference', 60)->nullable();

            $table->decimal('amount', 15, 2);
            $table->string('payment_status', 20);

            // Only one of these two is ever filled: a channel either hands the payer
            // a page to open or an account number to transfer to.
            $table->string('checkout_url', 500)->nullable();
            $table->string('virtual_account_number', 40)->nullable();

            $table->dateTime('expires_at')->nullable();

            // Kept whole because Xendit's payload carries channel-specific detail
            // that no fixed set of columns would hold.
            $table->json('gateway_response');

            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(RecordStatus::ACTIVE);
            $table->timestamps();
            $table->unsignedBigInteger('created_id')->nullable();
            $table->unsignedBigInteger('updated_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment');
    }
};
