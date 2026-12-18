<?php

namespace Tests\Feature;

use App\Models\BankTransaction;
use App\Models\CashMovement;
use App\Models\CashRegister;
use App\Models\Company;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\BankReconciliationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProviderAndReconciliationTest extends TestCase
{
    use RefreshDatabase;

    public function test_bank_transaction_can_be_reconciled_with_cash_movement(): void
    {
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $user = User::factory()->create();
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'P', 'code' => 'P']);
        $register = CashRegister::create(['company_id' => $company->id, 'warehouse_id' => $warehouse->id, 'user_id' => $user->id, 'opening_amount' => 0, 'opened_at' => now()]);
        $movement = CashMovement::create(['company_id' => $company->id, 'cash_register_id' => $register->id, 'type' => 'sale', 'amount' => 50, 'occurred_at' => now()]);
        $transaction = BankTransaction::create(['company_id' => $company->id, 'bank_name' => 'Banco Demo', 'transaction_date' => today(), 'income' => 50]);

        app(BankReconciliationService::class)->reconcile($transaction, $movement);

        $this->assertDatabaseHas('bank_transactions', ['id' => $transaction->id, 'reconciled' => true, 'cash_movement_id' => $movement->id]);
    }

    public function test_bank_transactions_can_be_imported_from_csv(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Empresa CSV', 'slug' => 'empresa-csv']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $csv = "bank_name,transaction_date,income,expense,reference,description\nBanco Demo,2026-11-03,125.50,0,OP-1,Venta POS\n";
        $file = UploadedFile::fake()->createWithContent('movimientos.csv', $csv);

        $this->actingAs($user)->withSession(['company_id' => $company->id])->post(route('bank-transactions.import'), ['file' => $file])->assertRedirect();
        $this->assertDatabaseHas('bank_transactions', ['company_id' => $company->id, 'reference' => 'OP-1', 'income' => 125.50]);
    }

    public function test_purchase_cash_outflow_reconciles_as_bank_expense(): void
    {
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $user = User::factory()->create();
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'P', 'code' => 'P']);
        $register = CashRegister::create(['company_id' => $company->id, 'warehouse_id' => $warehouse->id, 'user_id' => $user->id, 'opening_amount' => 0, 'opened_at' => now()]);
        $movement = CashMovement::create(['company_id' => $company->id, 'cash_register_id' => $register->id, 'type' => 'purchase', 'amount' => 50, 'occurred_at' => now()]);
        $transaction = BankTransaction::create(['company_id' => $company->id, 'bank_name' => 'Banco Demo', 'transaction_date' => today(), 'expense' => 50]);

        $updated = app(BankReconciliationService::class)->reconcile($transaction, $movement);

        $this->assertTrue($updated->reconciled);
    }

    public function test_bank_csv_rejects_negative_amounts(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Empresa CSV', 'slug' => 'empresa-csv']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $file = UploadedFile::fake()->createWithContent('movimientos.csv', "bank_name,transaction_date,income,expense\nBanco Demo,2026-11-03,-10,0\n");

        $this->actingAs($user)->withSession(['company_id' => $company->id])->post(route('bank-transactions.import'), ['file' => $file])->assertRedirect()->assertSessionHasErrors('file');
        $this->assertDatabaseCount('bank_transactions', 0);
    }

    public function test_reimporting_same_bank_csv_does_not_duplicate_transactions(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Empresa CSV', 'slug' => 'empresa-csv']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $csv = "bank_name,transaction_date,income,expense,reference\nBanco Demo,2026-11-03,125.50,0,OP-1\n";
        $file = UploadedFile::fake()->createWithContent('movimientos.csv', $csv);
        $this->actingAs($user)->withSession(['company_id' => $company->id])->post(route('bank-transactions.import'), ['file' => $file])->assertRedirect();
        $file = UploadedFile::fake()->createWithContent('movimientos.csv', $csv);
        $this->actingAs($user)->withSession(['company_id' => $company->id])->post(route('bank-transactions.import'), ['file' => $file])->assertRedirect();

        $this->assertDatabaseCount('bank_transactions', 1);
    }
}
