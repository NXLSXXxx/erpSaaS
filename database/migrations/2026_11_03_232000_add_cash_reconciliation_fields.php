<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cash_registers', function (Blueprint $table) {
            $table->decimal('expected_closing_amount', 12, 2)->nullable()->after('closing_amount');
            $table->decimal('difference_amount', 12, 2)->nullable()->after('expected_closing_amount');
        });
    }

    public function down(): void
    {
        Schema::table('cash_registers', function (Blueprint $table) {
            $table->dropColumn(['expected_closing_amount', 'difference_amount']);
        });
    }
};
