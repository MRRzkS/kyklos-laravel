<?php

use App\Support\RecordStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_role', function (Blueprint $table) {
            $table->id('id_role');
            $table->string('role_name', 50)->unique();

            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(RecordStatus::ACTIVE);
            $table->timestamps();
            $table->unsignedBigInteger('created_id')->nullable();
            $table->unsignedBigInteger('updated_id')->nullable();
        });

        Schema::create('m_permission', function (Blueprint $table) {
            $table->id('id_permission');
            $table->string('permission_name', 50)->unique();
            $table->string('permission_group', 50);

            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('role_permission', function (Blueprint $table) {
            $table->foreignId('id_role')->constrained('m_role', 'id_role')->cascadeOnDelete();
            $table->foreignId('id_permission')->constrained('m_permission', 'id_permission')->cascadeOnDelete();

            $table->primary(['id_role', 'id_permission']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permission');
        Schema::dropIfExists('m_permission');
        Schema::dropIfExists('m_role');
    }
};
