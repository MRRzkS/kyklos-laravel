<?php

use App\Support\RecordStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_user', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('full_name', 100);
            $table->string('email', 100)->unique();
            $table->string('password');
            $table->foreignId('id_role')->nullable()->constrained('m_role', 'id_role');
            $table->rememberToken();

            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(RecordStatus::ACTIVE);
            $table->timestamps();
            $table->unsignedBigInteger('created_id')->nullable();
            $table->unsignedBigInteger('updated_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_user');
    }
};
