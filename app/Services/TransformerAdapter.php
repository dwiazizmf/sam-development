<?php

namespace App\Services;

class TransformerAdapter
{
    // 1. Adapter untuk Polis Travel (dengan kolom unik 'destination_fee')
    public function transformPolicy($polis, $polis_items): array
    {
        $now = date('Y-m-d');
        $invoiceData = [
            'polis_id' => $polis_items['id_policies_id'], 
            'invoice_number' => $polis['policy_number'],
            'total_amount' => $polis['sum_insured'],
            'subtotal_amount' => $polis['premium_amount'],
            'tax_amount' => 0,
            'discount_amount' => $polis['discount_total'],
            'status' => 'paid',
            'due_date' => $now,
            'paid_at' => $now,
            'payment_method' => '',
            'notes' => $polis_items['notes'],
            'reference_no' => $polis['policy_number_external'],
            'created_by_id' => $polis['created_by_id'],
        ];

        return [$invoiceData];
    }

    public function transformAlert($request): array
    {
        $alertData = [
            'alert_text' => $request['alert_text'], 
            'alert_link' => $request['alert_link'],
            'assigned_to_user_id' => $request['assigned_to_user_id'],
        ];

        return [$alertData];
    }
}