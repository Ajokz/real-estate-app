// database/migrations/2024_01_01_000003_create_buyer_profiles_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('preferred_location')->nullable();
            $table->decimal('budget_min', 15, 2)->nullable();
            $table->decimal('budget_max', 15, 2)->nullable();
            $table->enum('property_type', ['house', 'apartment', 'condo', 'land', 'commercial'])->nullable();
            $table->integer('bedrooms_min')->nullable();
            $table->integer('bathrooms_min')->nullable();
            $table->text('additional_requirements')->nullable();
            $table->boolean('is_pre_approved')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyer_profiles');
    }
};