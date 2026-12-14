<?php

namespace Tests\Feature;

use App\Enums\Department;
use App\Enums\LeadSourceType;
use App\Filament\Resources\RentalCustomers\Pages\ListRentalCustomers;
use App\Filament\Resources\RentalRequests\Pages\CreateRentalRequest;
use App\Filament\Resources\RentalRequests\Pages\EditRentalRequest;
use App\Filament\Resources\RentalRequests\Pages\ViewRentalRequest;
use App\Models\RentalArea;
use App\Models\RentalCustomer;
use App\Models\RentalLeadSource;
use App\Models\RentalRequest;
use App\Models\User;
use App\Services\CustomerService;
use App\Services\RequestService;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LeadSourceRequestFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_create_form_saves_person_referrer_name_or_explicit_unknown_and_request_view_displays_it(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $source = RentalLeadSource::query()->where('name', 'الإدارة العليا')->firstOrFail();

        Livewire::actingAs($manager)
            ->test(ListRentalCustomers::class)
            ->callAction('createCustomer', [
                'name' => 'أحمد مصطفى علي',
                'phones' => [[
                    'phone' => '01012345681',
                    'phone_country' => 'EG',
                ]],
                'lead_source_id' => $source->id,
                'lead_source_referrer_name' => 'نائب رئيس مجلس الإدارة',
            ])
            ->assertHasNoActionErrors();

        $namedCustomer = RentalCustomer::query()->latest('id')->firstOrFail();
        $this->assertSame($source->id, $namedCustomer->lead_source_id);
        $this->assertSame('نائب رئيس مجلس الإدارة', $namedCustomer->lead_source_referrer_name);
        $this->assertFalse($namedCustomer->lead_source_referrer_unknown);
        $this->assertNull($namedCustomer->lead_source_other);

        Livewire::actingAs($manager)
            ->test(ListRentalCustomers::class)
            ->callAction('createCustomer', [
                'name' => 'فاطمة سعيد حسن',
                'phones' => [[
                    'phone' => '01012345682',
                    'phone_country' => 'EG',
                ]],
                'lead_source_id' => $source->id,
                'lead_source_referrer_unknown' => true,
            ])
            ->assertHasNoActionErrors();

        $unknownCustomer = RentalCustomer::query()->latest('id')->firstOrFail();
        $this->assertNull($unknownCustomer->lead_source_referrer_name);
        $this->assertTrue($unknownCustomer->lead_source_referrer_unknown);

        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $namedCustomer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        Livewire::actingAs($manager)
            ->test(ViewRentalRequest::class, ['record' => $request->id])
            ->assertSee('الإدارة العليا')
            ->assertSee('نائب رئيس مجلس الإدارة');
    }

    public function test_editing_historical_customer_referral_preserves_untouched_nulls(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $source = RentalLeadSource::query()->where('type', LeadSourceType::PersonReferral)->firstOrFail();
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل مصدر تاريخي',
            'phone' => '01012345683',
            'phone_country' => 'EG',
        ]);
        $customer->forceFill([
            'lead_source_id' => $source->id,
            'lead_source_referrer_name' => null,
            'lead_source_referrer_unknown' => false,
        ])->save();

        Livewire::actingAs($manager)
            ->test(ListRentalCustomers::class)
            ->callAction(TestAction::make('editCustomer')->table($customer), [
                'name' => 'عميل مصدر تاريخي محدث',
                'phones' => [[
                    'phone' => '+201012345683',
                    'phone_country' => 'EG',
                ]],
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_customers', [
            'id' => $customer->id,
            'name' => 'عميل مصدر تاريخي محدث',
            'lead_source_id' => $source->id,
            'lead_source_referrer_name' => null,
            'lead_source_referrer_unknown' => false,
        ]);
    }

    public function test_edit_customer_switches_source_type_and_clears_incompatible_details(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $other = RentalLeadSource::query()->where('type', LeadSourceType::Other)->firstOrFail();
        $referral = RentalLeadSource::query()->where('name', 'الإدارة العليا')->firstOrFail();
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل تغيير المصدر',
            'phone' => '01012345684',
            'phone_country' => 'EG',
            'lead_source_id' => $other->id,
            'lead_source_other' => 'إعلان غير معروف',
        ]);

        Livewire::actingAs($manager)
            ->test(ListRentalCustomers::class)
            ->callAction(TestAction::make('editCustomer')->table($customer), [
                'name' => $customer->name,
                'phones' => [[
                    'phone' => '+201012345684',
                    'phone_country' => 'EG',
                ]],
                'lead_source_id' => $referral->id,
                'lead_source_referrer_name' => 'رئيس مجلس الإدارة',
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_customers', [
            'id' => $customer->id,
            'lead_source_id' => $referral->id,
            'lead_source_other' => null,
            'lead_source_referrer_name' => 'رئيس مجلس الإدارة',
        ]);
    }

    public function test_request_create_and_edit_forms_also_support_independent_lead_source(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $source = RentalLeadSource::query()->where('name', 'الإدارة العليا')->firstOrFail();
        $other = RentalLeadSource::query()->where('type', LeadSourceType::Other)->firstOrFail();
        $area = RentalArea::query()->firstOrFail();
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل بمصدر مستقل',
            'phone' => '01012345685',
            'phone_country' => 'EG',
            'lead_source_id' => $other->id,
            'lead_source_other' => 'مصدر العميل الأصلي',
        ]);

        Livewire::actingAs($manager)
            ->test(CreateRentalRequest::class)
            ->fillForm([
                'customer_id' => $customer->id,
                'area_id' => $area->id,
                'owner_user_id' => $manager->id,
                'next_follow_up_at' => now()->addDay()->toDateTimeString(),
            ])
            ->set('data.lead_source_id', $source->id)
            ->set('data.lead_source_referrer_name', 'مُحيل الطلب')
            ->call('create')
            ->assertHasNoFormErrors();

        $request = RentalRequest::query()->latest('id')->firstOrFail();
        $this->assertSame($source->id, $request->lead_source_id);
        $this->assertSame('مُحيل الطلب', $request->lead_source_referrer_name);

        Livewire::actingAs($manager)
            ->test(ViewRentalRequest::class, ['record' => $request->id])
            ->assertSee('مُحيل الطلب')
            ->assertSee('مصدر العميل الأصلي');
    }
}
