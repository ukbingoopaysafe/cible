<?php

namespace App\Filament\Support;

use App\Enums\Department;
use App\Enums\ContactChangeRequestStatus;
use App\Models\RentalActivity;
use App\Models\ResaleActivity;
use App\Models\User;
use App\Services\BrokerService;
use App\Support\PhoneCountries;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Hidden;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** @extends resource<Model> */
abstract class BrokerResource extends Resource
{
    abstract public static function department(): Department;

    public static function getEloquentQuery(): Builder
    {
        $actor = auth()->user();

        return parent::getEloquentQuery()
            ->with('phoneNumbers')
            ->withCount('requests')
            ->withCount(['contactChangeRequests as pending_contact_change_requests_count' => fn (Builder $query): Builder => $query->where('status', ContactChangeRequestStatus::Pending->value)])
            ->when(
                ! $actor instanceof User || ! $actor->canWorkInDepartment(static::department()),
                fn (Builder $query): Builder => $query->whereRaw('1 = 0'),
            );
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->canWorkInDepartment(static::department()) ?? false;
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit(Model $record): bool
    {
        $modelClass = static::getModel();

        return static::canViewAny() && $record instanceof $modelClass;
    }

    public static function canDelete(Model $record): bool
    {
        $modelClass = static::getModel();
        $actor = auth()->user();

        return static::canViewAny() && $actor instanceof User && $actor->canManageDepartment(static::department()) && $record instanceof $modelClass;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading(static::department() === Department::Rental ? 'وسطاء الإيجار' : 'وسطاء البيع')
            ->description('إدارة بيانات الوسطاء وأرقام التواصل ومتابعة الطلبات المرتبطة بهم.')
            ->searchPlaceholder('بحث بالاسم أو الهاتف...')
            ->defaultSort('id', 'desc')
            ->columnManagerMaxHeight('24rem')
            ->columns([
                TextColumn::make('name')
                    ->label('اسم الوسيط')
                    ->description(fn (Model $record): ?string => (int) ($record->pending_contact_change_requests_count ?? 0) > 0 ? 'طلب تعديل بانتظار المدير' : null)
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('primary_phone')
                    ->label('الهاتف الأساسي')
                    ->state(fn (Model $record): ?string => $record->primaryPhone()?->phone_e164)
                    ->formatStateUsing(fn (?string $state): ?Htmlable => SectionRequestResource::formatPhoneForDisplay($state))
                    ->description(fn (Model $record): ?string => ($count = $record->phoneNumbers->where('is_primary', false)->count()) > 0
                        ? "{$count} رقم إضافي"
                        : null)
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        $trimmed = trim($search);
                        $normalizedLocal = ltrim($trimmed, '0');

                        return $query->whereHas('phoneNumbers', function (Builder $phones) use ($trimmed, $normalizedLocal): void {
                            $phones->where('phone_e164', 'like', "%{$trimmed}%");
                            if ($normalizedLocal !== '' && $normalizedLocal !== $trimmed) {
                                $phones->orWhere('phone_e164', 'like', "%{$normalizedLocal}%");
                            }
                        });
                    })
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('primary_phone_country')
                    ->label('الدولة')
                    ->state(fn (Model $record): ?string => PhoneCountries::display($record->primaryPhone()?->phone_country))
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('nationality')
                    ->label('الجنسية')
                    ->placeholder('—')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('dealing_method')
                    ->label('طريقة التعامل')
                    ->placeholder('—')
                    ->wrap()
                    ->limit(60)
                    ->tooltip(fn (Model $record): ?string => $record->dealing_method)
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('requests_count')->label('عدد الطلبات')->sortable()->toggleable(),
                TextColumn::make('created_at')->label('تاريخ التسجيل')->formatStateUsing(fn ($state) => app(\App\Support\DateTimePresenter::class)->bidi(app(\App\Support\DateTimePresenter::class)->formatDateTime($state)))->html()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('openWhatsApp')
                    ->label('فتح WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->iconButton()
                    ->tooltip('فتح WhatsApp')
                    ->url(fn (Model $record): string => static::whatsAppUrl($record->primaryPhone()?->phone_e164))
                    ->openUrlInNewTab()
                    ->visible(fn (Model $record): bool => static::hasValidWhatsAppPhone($record->primaryPhone()?->phone_e164)),
                Action::make('viewBrokerRequests')
                    ->label('طلبات الوسيط')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->iconButton()
                    ->tooltip('طلبات الوسيط')
                    ->modalHeading(fn (Model $record): string => "طلبات الوسيط: {$record->name}")
                    ->modalDescription('سجل للقراءة فقط بالطلبات المرتبطة بهذا الوسيط في هذا القسم.')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->modalContent(fn (Model $record) => view('filament.modals.broker-requests', [
                        'requests' => $record->requests()->with(['customer', 'area', 'owner'])->latest()->get(),
                        'department' => static::department(),
                    ]))
                    ->visible(fn (Model $record): bool => (int) ($record->requests_count ?? 0) > 0),
                static::getBrokerActionsGroup(),
            ]);
    }

    public static function getBrokerActionsGroup(): ActionGroup
    {
        $categoryGroups = [
            'broker-profile' => ActionGroup::make([
                Action::make('viewContactPhoneNumbers')
                    ->label('أرقام الهاتف')
                    ->icon('heroicon-o-phone')
                    ->modalHeading(fn (Model $record): string => "أرقام الهاتف: {$record->name}")
                    ->modalContent(fn (Model $record) => view('filament.modals.contact-phone-numbers', [
                        'phones' => $record->phoneNumbers,
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->action(fn () => null),
                Action::make('viewBrokerRequests')
                    ->label('طلبات الوسيط')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->modalHeading(fn (Model $record): string => "طلبات الوسيط: {$record->name}")
                    ->modalDescription('سجل للقراءة فقط بالطلبات المرتبطة بهذا الوسيط في هذا القسم.')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->modalContent(fn (Model $record) => view('filament.modals.broker-requests', [
                        'requests' => $record->requests()->with(['customer', 'area', 'owner'])->latest()->get(),
                        'department' => static::department(),
                    ]))
                    ->visible(fn (Model $record): bool => (int) ($record->requests_count ?? 0) > 0),
                Action::make('editBroker')
                    ->label('تعديل الوسيط')
                    ->icon('heroicon-o-pencil-square')
                    ->modalHeading('تعديل بيانات الوسيط')
                    ->modalDescription('حدّث اسم الوسيط وأرقام هاتفه. أول رقم في القائمة هو الأساسي تلقائيًا.')
                    ->modalSubmitActionLabel('حفظ التعديلات')
                    ->disabled(fn (Model $record): bool => ! (auth()->user()?->is_company_manager ?? false)
                        && (int) ($record->pending_contact_change_requests_count ?? 0) > 0)
                    ->tooltip(fn (Model $record): ?string => ! (auth()->user()?->is_company_manager ?? false)
                        && (int) ($record->pending_contact_change_requests_count ?? 0) > 0 ? 'يوجد طلب تعديل بانتظار قرار المدير.' : null)
                    ->schema(array_merge(
                        [Hidden::make('record_snapshot')->dehydrated()],
                        BrokerFormSchema::fields(static::department(), editing: true),
                    ))
                    ->fillForm(fn (Model $record): array => [
                        'name' => $record->name,
                        'nationality' => $record->nationality,
                        'dealing_method' => $record->dealing_method,
                        'record_snapshot' => json_encode(app(BrokerService::class)->auditValues($record), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    ] + ContactPhonesField::fromContact($record))
                    ->action(function (Model $record, array $data, Schema $schema): void {
                        $actor = auth()->user();
                        abort_unless($actor instanceof User, 403);
                        $snapshot = json_decode((string) ($data['record_snapshot'] ?? ''), true);
                        $expectedSnapshot = is_array($snapshot) ? $snapshot : null;
                        unset($data['record_snapshot']);
                        $data = ContactPhonesField::toServiceData($data);
                        $reviewed = (bool) ($data['reviewed_similar_names'] ?? false);
                        unset($data['reviewed_similar_names']);

                        FilamentValidationHandler::run(
                            fn () => app(BrokerService::class)->update(
                                $actor,
                                static::department(),
                                (int) $record->getKey(),
                                $data,
                                $reviewed,
                                $expectedSnapshot,
                            ),
                            $schema,
                            'تعذر تحديث بيانات الوسيط'
                        );
                    })
                    ->successNotificationTitle(fn (): string => auth()->user()?->is_company_manager ? 'تم تحديث بيانات الوسيط' : 'تم إرسال طلب التعديل للمدير'),
            ])
                ->label('بيانات الوسيط')
                ->icon('heroicon-o-user')
                ->dropdown(false),

            'broker-delete' => ActionGroup::make([
                Action::make('deleteBroker')
                    ->label('حذف الوسيط نهائيًا')
                    ->color('danger')
                    ->icon('heroicon-o-trash')
                    ->visible(fn (Model $record): bool => static::canDelete($record))
                    ->modalHeading('تأكيد حذف الوسيط نهائيًا')
                    ->modalDescription(fn (Model $record): string => "سيتم حذف {$record->name} نهائيًا. الطلبات المرتبطة: {$record->requests()->count()}، أنشطة التواصل مع الوسيط: ".static::activityCount($record).'. لا يمكن التراجع عن هذا الإجراء؛ تُحفظ بيانات الوسيط التاريخية على الطلبات المغلقة.')
                    ->modalSubmitActionLabel('حذف الوسيط')
                    ->schema([
                        Textarea::make('reason')
                            ->label('سبب الحذف')
                            ->required()
                            ->maxLength(2000)
                            ->helperText('سيُسجَّل سبب الحذف في سجل التدقيق.'),
                    ])
                    ->requiresConfirmation()
                    ->action(function (Model $record, array $data, Schema $schema): void {
                        $actor = auth()->user();
                        abort_unless($actor instanceof User, 403);
                        FilamentValidationHandler::run(
                            fn () => app(BrokerService::class)->delete($actor, static::department(), (int) $record->getKey(), $data['reason']),
                            $schema,
                            'تعذر حذف الوسيط'
                        );
                    })
                    ->successNotificationTitle('تم حذف الوسيط وتسجيل العملية'),
            ])
                ->label('الحذف')
                ->icon('heroicon-o-trash')
                ->dropdown(false),
        ];

        // The admin theme attaches the category heading to its actions, so
        // headings stay correct when a whole category is hidden.
        foreach ($categoryGroups as $category => $categoryGroup) {
            foreach ($categoryGroup->getActions() as $action) {
                $action->extraAttributes([
                    'data-action-category' => $category,
                ]);
            }
        }

        return ActionGroup::make(array_values($categoryGroups))
            ->label('المزيد')
            ->icon('heroicon-m-ellipsis-vertical')
            ->iconButton()
            ->color('gray')
            ->tooltip('خيارات الوسيط')
            ->dropdownMaxHeight('18rem')
            ->dropdownTeleport()
            ->dropdownFlip()
            ->extraDropdownAttributes(['class' => 'fi-broker-actions-dropdown']);
    }

    private static function activityCount(Model $broker): int
    {
        $requestIds = $broker->requests()->pluck($broker->requests()->getRelated()->getQualifiedKeyName());
        $activityClass = static::department() === Department::Rental ? RentalActivity::class : ResaleActivity::class;
        $foreignKey = static::department() === Department::Rental ? 'rental_request_id' : 'resale_request_id';

        return $activityClass::query()->where(function ($query) use ($broker, $requestIds, $foreignKey): void {
            $query->where('broker_id_snapshot', $broker->getKey())
                ->orWhere(function ($legacy) use ($broker, $requestIds, $foreignKey): void {
                    $legacy->whereNull('broker_id_snapshot')->whereIn($foreignKey, $requestIds)
                        ->where('contact_party', 'broker')->where('contact_name_snapshot', $broker->name);
                });
        })->count();
    }

    public static function createBrokerAction(): Action
    {
        return Action::make('createBroker')
            ->label('إضافة وسيط')
            ->modalHeading('إضافة وسيط')
            ->modalDescription('أضف بيانات الوسيط وأرقامه. أول رقم في القائمة هو الأساسي تلقائيًا.')
            ->modalSubmitActionLabel('إضافة الوسيط')
            ->schema(BrokerFormSchema::fields(static::department()))
            ->action(function (array $data, Schema $schema): void {
                $actor = auth()->user();
                abort_unless($actor instanceof User, 403);
                $data = ContactPhonesField::toServiceData($data);
                $reviewed = (bool) ($data['reviewed_similar_names'] ?? false);
                unset($data['reviewed_similar_names']);

                FilamentValidationHandler::run(
                    fn () => app(BrokerService::class)->create($actor, static::department(), $data, $reviewed),
                    $schema,
                    'تعذر إضافة الوسيط'
                );
            })
            ->successNotificationTitle('تمت إضافة الوسيط');
    }

    private static function hasValidWhatsAppPhone(?string $phone): bool
    {
        return is_string($phone) && preg_match('/^\+[1-9]\d{7,14}$/', $phone) === 1;
    }

    private static function whatsAppUrl(string $phone): string
    {
        abort_unless(static::hasValidWhatsAppPhone($phone), 404);

        return 'https://wa.me/'.substr($phone, 1);
    }

}
