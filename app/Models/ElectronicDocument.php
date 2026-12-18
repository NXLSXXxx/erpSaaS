<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ElectronicDocument extends Model
{
    protected $fillable = ['company_id', 'sale_id', 'sale_return_id', 'customer_id', 'reference_document_id', 'document_type', 'series', 'correlative', 'status', 'provider', 'provider_id', 'xml_content', 'cdr_content', 'error_message', 'note_reason', 'sent_at', 'accepted_at'];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime', 'accepted_at' => 'datetime'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function saleReturn(): BelongsTo
    {
        return $this->belongsTo(SaleReturn::class);
    }

    public function referenceDocument(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reference_document_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ElectronicDocumentItem::class);
    }
}
