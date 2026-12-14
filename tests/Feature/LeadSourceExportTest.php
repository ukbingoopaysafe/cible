<?php

namespace Tests\Feature;

use App\Exports\RentalCustomerExporter;
use App\Exports\RentalRequestExporter;
use App\Exports\ResaleCustomerExporter;
use App\Exports\ResaleRequestExporter;
use App\Models\RentalCustomer;
use App\Models\RentalRequest;
use App\Models\ResaleCustomer;
use App\Models\ResaleRequest;
use Filament\Actions\Exports\ExportColumn;
use Illuminate\Database\Eloquent\Model;
use Tests\TestCase;

class LeadSourceExportTest extends TestCase
{
    public function test_rental_and_resale_exports_include_referrer_name_unknown_and_historical_blank(): void
    {
        foreach ([
            [RentalRequestExporter::class, RentalRequest::class, RentalCustomer::class],
            [ResaleRequestExporter::class, ResaleRequest::class, ResaleCustomer::class],
        ] as [$exporterClass, $requestClass, $customerClass]) {
            $column = collect($exporterClass::getColumns())->first(
                fn (ExportColumn $column): bool => $column->getName() === 'lead_source_referrer_export',
            );

            $this->assertNotNull($column);
            $this->assertSame('الشخص المُحيل', $column->getLabel());

            $this->assertSame('رئيس مجلس الإدارة', $this->exportedRequestReferrer($column, $requestClass, $customerClass, [
                'lead_source_referrer_name' => 'رئيس مجلس الإدارة',
                'lead_source_referrer_unknown' => null,
            ]));
            $this->assertSame('غير معروف', $this->exportedRequestReferrer($column, $requestClass, $customerClass, [
                'lead_source_referrer_name' => null,
                'lead_source_referrer_unknown' => true,
            ]));
            $this->assertSame('', $this->exportedRequestReferrer($column, $requestClass, $customerClass, [
                'lead_source_referrer_name' => null,
                'lead_source_referrer_unknown' => null,
            ]));
        }

        foreach ([
            [RentalCustomerExporter::class, RentalCustomer::class],
            [ResaleCustomerExporter::class, ResaleCustomer::class],
        ] as [$exporterClass, $customerClass]) {
            $column = collect($exporterClass::getColumns())->first(
                fn (ExportColumn $column): bool => $column->getName() === 'lead_source_referrer_export',
            );

            $this->assertNotNull($column);
            $this->assertSame('رئيس مجلس الإدارة', $this->exportedCustomerReferrer($column, $customerClass, [
                'lead_source_referrer_name' => 'رئيس مجلس الإدارة',
                'lead_source_referrer_unknown' => false,
            ]));
        }
    }

    /**
     * @param class-string<Model> $requestClass
     * @param class-string<Model> $customerClass
     */
    private function exportedRequestReferrer(ExportColumn $column, string $requestClass, string $customerClass, array $attributes): mixed
    {
        $request = new $requestClass;
        $request->forceFill($attributes);
        $state = ($column->getGetStateUsingCallback())($request);

        return $column->formatState($state);
    }

    /** @param class-string<Model> $customerClass */
    private function exportedCustomerReferrer(ExportColumn $column, string $customerClass, array $customerAttributes): mixed
    {
        $customer = new $customerClass;
        $customer->forceFill($customerAttributes);
        $state = ($column->getGetStateUsingCallback())($customer);

        return $column->formatState($state);
    }
}
