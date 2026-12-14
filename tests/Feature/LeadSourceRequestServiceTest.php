<?php

namespace Tests\Feature;

use App\Enums\Department;
use App\Enums\LeadSourceType;
use App\Models\AuditEvent;
use App\Models\RentalLeadSource;
use App\Models\ResaleLeadSource;
use App\Models\User;
use App\Services\CustomerService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class LeadSourceRequestServiceTest extends TestCase
{
    use RefreshDatabase;

    private int $phoneSequence = 1000;

    public function test_person_referral_creation_requires_exactly_one_name_or_explicit_unknown_in_both_departments(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);

        foreach ([Department::Rental, Department::Resale] as $department) {
            $source = $this->source($department, LeadSourceType::PersonReferral);

            $this->assertInvalidCreate($manager, $department, [
                'lead_source_id' => $source->id,
            ]);
            $this->assertInvalidCreate($manager, $department, [
                'lead_source_id' => $source->id,
                'lead_source_referrer_name' => 'شخص مُحيل',
                'lead_source_referrer_unknown' => true,
            ]);

            $namedCustomer = $this->createCustomer($manager, $department, [
                'name' => 'أحمد إبراهيم خليل',
                'lead_source_id' => $source->id,
                'lead_source_referrer_name' => 'رئيس مجلس الإدارة',
            ]);
            $this->assertSame('رئيس مجلس الإدارة', $namedCustomer->lead_source_referrer_name);
            $this->assertFalse((bool) $namedCustomer->lead_source_referrer_unknown);

            $unknownCustomer = $this->createCustomer($manager, $department, [
                'name' => 'سارة محمود حسن',
                'lead_source_id' => $source->id,
                'lead_source_referrer_unknown' => true,
            ]);
            $this->assertNull($unknownCustomer->lead_source_referrer_name);
            $this->assertTrue($unknownCustomer->lead_source_referrer_unknown);
        }
    }

    public function test_source_changes_keep_only_submitted_values_compatible_with_the_new_type(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $service = app(CustomerService::class);

        foreach ([Department::Rental, Department::Resale] as $department) {
            $other = $this->source($department, LeadSourceType::Other);
            $personReferral = $this->source($department, LeadSourceType::PersonReferral);
            $awareness = $this->source($department, LeadSourceType::Awareness);
            $customer = $this->createCustomer($manager, $department, [
                'lead_source_id' => $other->id,
                'lead_source_other' => 'وصف سابق',
            ]);

            $service->update($manager, $department, $customer->id, [
                'name' => $customer->name,
                'phones' => $this->phonePayload($customer),
                'lead_source_id' => $personReferral->id,
                'lead_source_referrer_name' => 'الإدارة العليا',
            ]);
            $customer->refresh();
            $this->assertSame('الإدارة العليا', $customer->lead_source_referrer_name);
            $this->assertFalse($customer->lead_source_referrer_unknown);
            $this->assertNull($customer->lead_source_other);

            $service->update($manager, $department, $customer->id, [
                'name' => $customer->name,
                'phones' => $this->phonePayload($customer),
                'lead_source_id' => $other->id,
                'lead_source_other' => 'مصدر موصوف حديثًا',
            ]);
            $customer->refresh();
            $this->assertSame('مصدر موصوف حديثًا', $customer->lead_source_other);
            $this->assertNull($customer->lead_source_referrer_name);
            $this->assertFalse($customer->lead_source_referrer_unknown);

            $service->update($manager, $department, $customer->id, [
                'name' => $customer->name,
                'phones' => $this->phonePayload($customer),
                'lead_source_id' => $awareness->id,
            ]);
            $customer->refresh();
            $this->assertNull($customer->lead_source_other);
            $this->assertNull($customer->lead_source_referrer_name);
            $this->assertFalse($customer->lead_source_referrer_unknown);

            $service->update($manager, $department, $customer->id, [
                'name' => $customer->name,
                'phones' => $this->phonePayload($customer),
                'lead_source_id' => $personReferral->id,
                'lead_source_referrer_unknown' => true,
            ]);
            $customer->refresh();
            $this->assertTrue($customer->lead_source_referrer_unknown);
            $this->assertNull($customer->lead_source_referrer_name);
        }
    }

    public function test_unchanged_historical_referral_nulls_and_inactive_sources_survive_unrelated_edits(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $service = app(CustomerService::class);
        $source = RentalLeadSource::query()->where('type', LeadSourceType::PersonReferral)->firstOrFail();
        $customer = $this->createCustomer($manager, Department::Rental);

        $customer->forceFill([
            'lead_source_id' => $source->id,
            'lead_source_referrer_name' => null,
            'lead_source_referrer_unknown' => false,
        ])->save();
        $source->is_active = false;
        $source->save();

        $service->update($manager, Department::Rental, $customer->id, [
            'name' => 'اسم عميل محدث',
            'phones' => $this->phonePayload($customer),
        ]);
        $customer->refresh();

        $this->assertSame($source->id, $customer->lead_source_id);
        $this->assertNull($customer->lead_source_referrer_name);
        $this->assertFalse($customer->lead_source_referrer_unknown);
        $this->assertSame('اسم عميل محدث', $customer->name);
    }

    public function test_explicit_referrer_changes_require_one_value_and_audit_redacts_the_name(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $service = app(CustomerService::class);
        $source = RentalLeadSource::query()->where('type', LeadSourceType::PersonReferral)->firstOrFail();
        $customer = $this->createCustomer($manager, Department::Rental, [
            'lead_source_id' => $source->id,
            'lead_source_referrer_unknown' => true,
        ]);

        try {
            $service->update($manager, Department::Rental, $customer->id, [
                'name' => $customer->name,
                'phones' => $this->phonePayload($customer),
                'lead_source_referrer_name' => null,
                'lead_source_referrer_unknown' => false,
            ]);
            $this->fail('Clearing both referral values must fail validation.');
        } catch (ValidationException) {
            $this->assertTrue($customer->fresh()->lead_source_referrer_unknown);
        }

        $service->update($manager, Department::Rental, $customer->id, [
            'name' => $customer->name,
            'phones' => $this->phonePayload($customer),
            'lead_source_referrer_name' => 'اسم لا يظهر في سجل التدقيق',
            'lead_source_referrer_unknown' => false,
        ]);

        $audit = AuditEvent::query()
            ->where('event_key', 'customer.updated')
            ->where('subject_id', $customer->id)
            ->latest('id')
            ->first();
        $this->assertNotNull($audit);
        $this->assertSame('[تغير النص؛ المحتوى محفوظ في سجل العميل]', $audit->after_values['lead_source_referrer_name']);
        $this->assertStringNotContainsString('اسم لا يظهر في سجل التدقيق', json_encode($audit->toArray(), JSON_UNESCAPED_UNICODE));
        $this->assertSame('اسم لا يظهر في سجل التدقيق', $customer->fresh()->lead_source_referrer_name);
    }

    private function assertInvalidCreate(User $manager, Department $department, array $sourceData): void
    {
        try {
            $this->createCustomer($manager, $department, $sourceData);
            $this->fail('Invalid referral attribution must fail validation.');
        } catch (ValidationException) {
            $this->assertTrue(true);
        }
    }

    private function createCustomer(User $manager, Department $department, array $attributes = []): Model
    {
        $seq = $this->phoneSequence++;

        return app(CustomerService::class)->create($manager, $department, array_merge([
            'name' => "عميل مصدر {$seq}",
            'phone' => '0101234'.$seq,
            'phone_country' => 'EG',
        ], $attributes));
    }

    /** @return list<array{phone: string, phone_country: string, is_primary: bool}> */
    private function phonePayload(Model $customer): array
    {
        return $customer->phoneNumbers()->get()->map(fn (Model $phone): array => [
            'phone' => (string) $phone->phone_e164,
            'phone_country' => (string) $phone->phone_country,
            'is_primary' => (bool) $phone->is_primary,
        ])->all();
    }

    private function source(Department $department, LeadSourceType $type): Model
    {
        $class = $department === Department::Rental ? RentalLeadSource::class : ResaleLeadSource::class;
        $query = $class::query()->where('type', $type->value)->where('is_active', true);
        if ($type === LeadSourceType::Awareness) {
            $query->where('requires_details', false);
        }

        return $query->firstOrFail();
    }
}
