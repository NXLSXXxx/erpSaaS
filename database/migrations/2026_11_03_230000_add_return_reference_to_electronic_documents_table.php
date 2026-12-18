<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('electronic_documents', function (Blueprint $table) {
            $table->foreignId('sale_return_id')->nullable()->after('sale_id')->constrained('sale_returns')->nullOnDelete();
            $table->foreignId('reference_document_id')->nullable()->after('sale_return_id')->constrained('electronic_documents')->nullOnDelete();
            $table->string('note_reason')->nullable()->after('error_message');
            $table->index(['company_id', 'sale_return_id']);
        });
    }

    public function down(): void
    {
        Schema::table('electronic_documents', function (Blueprint $table) {
            $table->dropForeign(['sale_return_id']);
            $table->dropForeign(['reference_document_id']);
            $table->dropIndex(['company_id', 'sale_return_id']);
            $table->dropColumn(['sale_return_id', 'reference_document_id', 'note_reason']);
        });
    }
};
