<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->foreignId('template_id')->nullable()->constrained('school_templates')->onDelete('set null');
            $table->foreignId('subscription_plan_id')->constrained('subscription_plans');
            $table->json('website_settings')->nullable();
            $table->boolean('website_enabled')->default(true);
            $table->string('registration_type')->default('closed'); // open, closed, by_invite
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropForeignIdFor('school_templates');
            $table->dropForeignIdFor('subscription_plans');
            $table->dropColumn(['template_id', 'subscription_plan_id', 'website_settings', 'website_enabled', 'registration_type']);
        });
    }
};
