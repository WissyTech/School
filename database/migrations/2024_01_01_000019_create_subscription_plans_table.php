<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->decimal('price_naira', 10, 2);
            $table->integer('duration_days')->default(365);
            $table->text('description')->nullable();
            $table->integer('max_students')->default(0);
            $table->integer('max_teachers')->default(0);
            $table->integer('max_classes')->default(0);
            $table->boolean('has_api')->default(false);
            $table->boolean('has_reports')->default(false);
            $table->boolean('has_mobile_app')->default(false);
            $table->json('features')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
