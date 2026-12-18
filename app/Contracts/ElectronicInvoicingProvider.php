<?php

namespace App\Contracts;

use App\Models\ElectronicDocument;

interface ElectronicInvoicingProvider
{
    public function send(ElectronicDocument $document): ElectronicDocument;
}
