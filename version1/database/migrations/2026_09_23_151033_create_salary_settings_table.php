<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_settings', function (Blueprint $table) {
            $table->id();

            $table->decimal('basic_salary_percentage', 5, 2)
                ->default(50.00);

            $table->decimal('da_percentage', 5, 2)
                ->default(40.00);

            $table->decimal('minimum_salary', 12, 2)
                ->default(0.00);

            $table->decimal('epf_percentage', 5, 2)
                ->default(12.00);

            $table->decimal('esi_percentage', 5, 2)
                ->default(0.75);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_settings');
    }
};