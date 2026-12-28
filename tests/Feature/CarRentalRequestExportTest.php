<?php

namespace Tests\Feature;

use App\Enums\CarRentalBudgetBasis;
use App\Enums\CarRentalDriverOption;
use App\Enums\CarRentalRequestStage;
use App\Enums\RentalRequestServiceType;
use App\Exports\RentalRequestExporter;
use App\Exports\ResaleRequestExporter;
use App\Models\RentalRequest;
use Filament\Actions\Exports\ExportColumn;
use Tests\TestCase;

class CarRentalRequestExportTest extends TestCase
{
    public function test_rental_export_includes_service_and_car_budget_basis_fields(): void
    {
        $request = new RentalRequest;
        $request->forceFill([
            'service_type' => RentalRequestServiceType::Car->value,
            'car_stage' => CarRentalRequestStage::FollowUp->value,
            'car_driver_option' => CarRentalDriverOption::WithDriver->value,
            'car_pickup_date' => '2026-12-25',
            'car_return_date' => '2026-12-27',
            'car_type_preference' => 'عائلية',
            'car_budget_declared' => 3000,
            'car_budget_targeted' => 2500,
            'car_budget_currency' => 'EGP',
            'car_budget_basis' => CarRentalBudgetBasis::Total->value,
        ]);

        $expected = [
            'service_type' => ['نوع الخدمة', 'تأجير سيارة'],
            'car_stage' => ['مرحلة السيارة', 'متابعة'],
            'car_driver_option' => ['خدمة السائق', 'بسائق'],
            'car_pickup_date' => ['تاريخ استلام السيارة', '2026-12-25'],
            'car_return_date' => ['تاريخ إعادة السيارة', '2026-12-27'],
            'car_type_preference' => ['نوع السيارة المفضل', 'عائلية'],
            'car_budget_declared' => ['ميزانية السيارة التي ذكرها العميل', '3000.00'],
            'car_budget_targeted' => ['تقدير ميزانية السيارة', '2500.00'],
            'car_budget_currency' => ['عملة ميزانية السيارة', 'EGP'],
            'car_budget_basis' => ['طريقة احتساب ميزانية السيارة', 'إجمالي مدة الإيجار'],
        ];

        foreach ($expected as $name => [$label, $value]) {
            $column = $this->column(RentalRequestExporter::getColumns(), $name);

            $this->assertSame($label, $column->getLabel());
            $this->assertSame($value, $this->exportedValue($column, $request), $name);
        }
    }

    public function test_car_export_fields_stay_blank_for_property_requests(): void
    {
        $request = new RentalRequest;
        $request->forceFill([
            'service_type' => RentalRequestServiceType::Property->value,
            'car_stage' => CarRentalRequestStage::FollowUp->value,
            'car_driver_option' => CarRentalDriverOption::WithDriver->value,
            'car_pickup_date' => '2026-12-25',
            'car_return_date' => '2026-12-27',
            'car_type_preference' => 'عائلية',
            'car_budget_declared' => 3000,
            'car_budget_targeted' => 2500,
            'car_budget_currency' => 'EGP',
            'car_budget_basis' => CarRentalBudgetBasis::Total->value,
        ]);

        foreach ([
            'car_stage',
            'car_driver_option',
            'car_pickup_date',
            'car_return_date',
            'car_type_preference',
            'car_budget_declared',
            'car_budget_targeted',
            'car_budget_currency',
            'car_budget_basis',
        ] as $name) {
            $this->assertEmpty($this->exportedValue($this->column(RentalRequestExporter::getColumns(), $name), $request), $name);
        }
    }

    public function test_resale_export_never_contains_rental_car_fields(): void
    {
        $carFields = [
            'service_type',
            'car_stage',
            'car_driver_option',
            'car_pickup_date',
            'car_return_date',
            'car_type_preference',
            'car_budget_declared',
            'car_budget_targeted',
            'car_budget_currency',
            'car_budget_basis',
        ];
        $columns = ResaleRequestExporter::getColumns();

        foreach ($columns as $column) {
            $this->assertNotContains($column->getName(), $carFields);
            $this->assertStringNotContainsString('السيارة', (string) $column->getLabel());
        }
    }

    /** @param array<int, ExportColumn> $columns */
    private function column(array $columns, string $name): ExportColumn
    {
        foreach ($columns as $column) {
            if ($column->getName() === $name) {
                return $column;
            }
        }

        $this->fail("Missing export column [{$name}].");
    }

    private function exportedValue(ExportColumn $column, RentalRequest $request): mixed
    {
        $stateCallback = $column->getGetStateUsingCallback();
        $state = $stateCallback
            ? $stateCallback($request)
            : $request->getAttribute($column->getName());

        return $column->formatState($state);
    }
}
