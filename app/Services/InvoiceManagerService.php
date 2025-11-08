<?php

namespace App\Services;

use App\Models\Invoice; // Model Invoice Anda
use Illuminate\Support\Facades\DB;
use App\Services\TransformerAdapter;

class InvoiceManagerService
{
    protected $adapter;

    // Inject Adapter ke dalam Service ini
    public function __construct(TransformerAdapter $adapter)
    {
        $this->adapter = $adapter;
    }

    /**
     * Metode utama untuk membuat atau memperbarui Invoice.
     * @param array $polis dan polis_items Semua data request dari user
     * @param Bill|null $existingInvoice Objek Bill (untuk operasi UPDATE)
     * @return Bill
     */
    public function manageInvoice(
        ?array $polis,
        ?array $polis_items, 
        ?Invoice $existingInvoice = null,
        ?string $proses = '',
    ): Invoice
    {
        // 2. Konversi Data
        list($invoiceData) = $this->adapter->transformPolicy($polis, $polis_items);

        // 3. Logika Transaksi CRUD
        DB::beginTransaction();
        try {
            // INSERT atau UPDATE Header
            if ($proses == 'update' && $existingInvoice) {
                $existingInvoice->update($invoiceData);
                $invoice = $existingInvoice;
            } elseif ($proses == 'insert') {
                $invoice = Invoice::create($invoiceData);
            }else {
                $invoice = Invoice::destroy($existingInvoice);
            }
            
            DB::commit();
            return $invoice;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}