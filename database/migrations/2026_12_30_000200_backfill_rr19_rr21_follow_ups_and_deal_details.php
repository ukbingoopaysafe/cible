<?php

use App\Enums\CustomerFollowUpCategory;
use App\Models\RentalCustomerFollowUp;
use App\Models\RentalRequest;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $r19 = RentalRequest::query()->with('deal')->find(19);
        if ($r19 && $r19->deal) {
            $fu19 = RentalCustomerFollowUp::query()->firstOrCreate(
                ['request_id' => 19],
                [
                    'customer_id' => $r19->customer_id,
                    'owner_user_id' => $r19->owner_user_id,
                    'deal_id' => $r19->deal->id,
                    'category' => CustomerFollowUpCategory::Successful,
                ],
            );

            if ($fu19->deal_id !== $r19->deal->id) {
                $fu19->update(['deal_id' => $r19->deal->id]);
            }
        }

        $r21 = RentalRequest::query()->with('deal')->find(21);
        if ($r21 && $r21->deal) {
            $fu21 = RentalCustomerFollowUp::query()->firstOrCreate(
                ['request_id' => 21],
                [
                    'customer_id' => $r21->customer_id,
                    'owner_user_id' => $r21->owner_user_id,
                    'deal_id' => $r21->deal->id,
                    'category' => CustomerFollowUpCategory::Successful,
                ],
            );

            if ($fu21->deal_id !== $r21->deal->id) {
                $fu21->update(['deal_id' => $r21->deal->id]);
            }

            $contact = json_decode('"\u0631\u062d\u0645\u0629 \u0637\u0627\u0631\u0642"');
            $agent = json_decode('"\u0634\u0647\u0627\u0628"');
            $comm = json_decode('"\u0643\u0644 \u0648\u0627\u062d\u062f \u0628\u0639\u0645\u064a\u0644\u0647"');

            $r21->deal->update([
                'contact_representative' => $contact,
                'field_agent_name' => $agent,
            ]);

            $r21->deal->commissions()->delete();
            $r21->deal->commissions()->create([
                'payer' => $comm,
                'recipient' => $comm,
                'calculation_type' => 'amount',
                'agreed_value' => null,
                'conditions' => $comm,
            ]);
        }
    }

    public function down(): void
    {
        // Data backfill migration; no destructive rollback.
    }
};
