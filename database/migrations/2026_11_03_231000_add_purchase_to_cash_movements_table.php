<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cash_movements', function (Blueprint $table) {
            $table->foreignId('purchase_id')->nullable()->after('sale_id')->constrained()->nullOnDelete();
            $table->index(['company_id', 'purchase_id']);
        });
    }

    public function down(): void
    {
        Schema::table('cash_movements', function (Blueprint $table) {
            $table->dropForeign(['purchase_id']);
            $table->dropIndex(['company_id', 'purchase_id']);
            $table->dropColumn('purchase_id');
        });
    }
};
