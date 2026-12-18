<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\ElectronicDocumentService;
use App\Services\HttpElectronicInvoicingProvider;
use App\Services\InventoryService;
use App\Services\SaleReturnService;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BranchesAndElectronicDocumentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_branch_links_warehouse_and_sale_can_be_queued_for_electronic_invoicing(): void
    {
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $branch = Branch::create(['company_id' => $company->id, 'name' => 'Centro', 'code' => 'CENTRO', 'is_main' => true]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branch->id, 'name' => 'Principal', 'code' => 'P']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'P-1', 'name' => 'Producto', 'sale_price' => 10]);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 5);
        $sale = app(SaleService::class)->create($company, $warehouse, [['product' => $product, 'quantity' => 1]], [['method' => 'cash', 'amount' => 10]]);

        $document = app(ElectronicDocumentService::class)->queueFromSale($sale);

        $this->assertSame('pending', $document->status);
        $this->assertSame('B001', $document->series);
        $this->assertDatabaseHas('electronic_document_items', ['electronic_document_id' => $document->id, 'product_id' => $product->id]);
    }

    public function test_same_sale_does_not_receive_duplicate_pending_document(): void
    {
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $branch = Branch::create(['company_id' => $company->id, 'name' => 'Centro', 'code' => 'CENTRO', 'is_main' => true]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branch->id, 'name' => 'Principal', 'code' => 'P']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'P-2', 'name' => 'Producto', 'sale_price' => 10]);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 5);
        $sale = app(SaleService::class)->create($company, $warehouse, [['product' => $product, 'quantity' => 1]], [['method' => 'cash', 'amount' => 10]]);

        $first = app(ElectronicDocumentService::class)->queueFromSale($sale);
        $second = app(ElectronicDocumentService::class)->queueFromSale($sale);

        $this->assertSame($first->id, $second->id);
        $this->assertDatabaseCount('electronic_documents', 1);
    }

    public function test_provider_response_marks_document_as_accepted(): void
    {
        config()->set('services.electronic_invoicing.url', 'https://provider.test/invoices');
        config()->set('services.electronic_invoicing.token', 'local-token');
        config()->set('services.electronic_invoicing.provider', 'demo-provider');
        Http::fake(['https://provider.test/*' => Http::response(['status' => 'accepted', 'id' => 'DOC-1', 'cdr' => 'OK'], 200)]);

        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $branch = Branch::create(['company_id' => $company->id, 'name' => 'Centro', 'code' => 'CENTRO', 'is_main' => true]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branch->id, 'name' => 'Principal', 'code' => 'P']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'P-3', 'name' => 'Producto', 'sale_price' => 10]);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 5);
        $sale = app(SaleService::class)->create($company, $warehouse, [['product' => $product, 'quantity' => 1]], [['method' => 'cash', 'amount' => 10]]);
        $document = app(ElectronicDocumentService::class)->queueFromSale($sale);

        $updated = app(HttpElectronicInvoicingProvider::class)->send($document);

        $this->assertSame('accepted', $updated->status);
        $this->assertSame('DOC-1', $updated->provider_id);
        $this->assertNotNull($updated->accepted_at);
        Http::assertSentCount(1);
    }

    public function test_ruc_customer_is_queued_as_invoice_with_company_series(): void
    {
        $user = User::factory()->create(['is_platform_admin' => true]);
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $company->settings()->create(['key' => 'documents', 'value' => ['invoice_series' => 'F009', 'receipt_series' => 'B009']]);
        $branch = Branch::create(['company_id' => $company->id, 'name' => 'Centro', 'code' => 'CENTRO', 'is_main' => true]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branch->id, 'name' => 'Principal', 'code' => 'P']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'P-4', 'name' => 'Producto', 'sale_price' => 10]);
        $customer = $company->customers()->create(['document_type' => 'RUC', 'document_number' => '20123456789', 'name' => 'Cliente empresa', 'active' => true]);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 5);
        $sale = app(SaleService::class)->create($company, $warehouse, [['product' => $product, 'quantity' => 1]], [['method' => 'cash', 'amount' => 10]], $user, $customer);

        $this->actingAs($user)->withSession(['company_id' => $company->id])->post(route('electronic-documents.queue', $sale))->assertRedirect();

        $this->assertDatabaseHas('electronic_documents', ['sale_id' => $sale->id, 'document_type' => '01', 'series' => 'F009']);
    }

    public function test_return_can_be_queued_as_credit_note_referencing_accepted_document(): void
    {
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $branch = Branch::create(['company_id' => $company->id, 'name' => 'Centro', 'code' => 'CENTRO', 'is_main' => true]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branch->id, 'name' => 'Principal', 'code' => 'P']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'P-5', 'name' => 'Producto', 'sale_price' => 10]);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 5);
        $sale = app(SaleService::class)->create($company, $warehouse, [['product' => $product, 'quantity' => 1]], [['method' => 'cash', 'amount' => 10]]);
        $reference = app(ElectronicDocumentService::class)->queueFromSale($sale);
        $reference->update(['status' => 'accepted']);
        $return = app(SaleReturnService::class)->create($company, $sale, [['product_id' => $product->id, 'quantity' => 1]], null, 'Producto defectuoso');

        $creditNote = app(ElectronicDocumentService::class)->queueFromReturn($return, $reference);

        $this->assertSame('07', $creditNote->document_type);
        $this->assertSame('BC01', $creditNote->series);
        $this->assertSame($reference->id, $creditNote->reference_document_id);
        $this->assertSame('Producto defectuoso', $creditNote->note_reason);
        $this->assertDatabaseHas('electronic_documents', ['sale_return_id' => $return->id, 'document_type' => '07']);
    }
}
