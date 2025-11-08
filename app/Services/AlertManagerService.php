<?php

namespace App\Services;

use App\Models\UserAlert; // Model Invoice Anda
use Illuminate\Support\Facades\DB;
use App\Services\TransformerAdapter;

class AlertManagerService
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
    public function manageAlert(
        ?array $request,
    ): UserAlert
    {
        // 2. Konversi Data
        list($alertData) = $this->adapter->transformAlert($request);

        // 3. Logika Transaksi CRUD
        DB::beginTransaction();
        try {
            $alert = UserAlert::create($alertData); 
            
            $alert->users()->attach($alertData['assigned_to_user_id']);
            
            DB::commit();
            return $alert;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}