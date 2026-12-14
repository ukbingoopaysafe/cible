<?php

namespace App\Filament\Support;

use App\Enums\ContactActivityChannel;
use App\Enums\ContactChangeRequestStatus;
use App\Enums\CustomerFollowUpCategory;
use App\Enums\Department;
use App\Exports\RentalCustomerExporter;
use App\Exports\ResaleCustomerExporter;
use App\Filament\Resources\RentalRequests\RentalRequestResource;
use App\Filament\Resources\ResaleRequests\ResaleRequestResource;
use App\Models\RentalDeal;
use App\Models\RentalLeadSource;
use App\Models\ResaleDeal;
use App\Models\ResaleLeadSource;
use App\Models\User;
use App\Services\CustomerFollowUpService;
use App\Services\CustomerService;
use App\Services\CustomerSpreadsheetImportService;
use App\Support\RecordCode;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ExportAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

/** @extends resource<Model> */
abstract class CustomerResource extends Resource
{
    abstract public static function department(): Department;

    public static function getEloquentQuery(): Builder
    {
        $actor = auth()->user();

        return parent::getEloquentQuery()
            ->with(['customerFollowUps.owner', 'phoneNumbers', 'leadSource'])
            ->withCount('customerFollowUps')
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
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading(static::department() === Department::Rental ? 'عملاء الإيجار' : 'عملاء البيع')
            ->description('إدارة بيانات العملاء، أرقام التواصل، المتابعات، والأرشفة.')
            ->searchPlaceholder('بحث بالكود، الاسم، أو الهاتف...')
            ->defaultSort('id', 'desc')
            ->headerActions([
                self::importCustomersAction(),
                self::downloadImportTemplateAction(),
                ExportAction::make()
                    ->label('تصدير')
                    ->exporter(static::department() === Department::Rental ? RentalCustomerExporter::class : ResaleCustomerExporter::class)
                    ->formats([ExportFormat::Xlsx])
                    ->columnMapping(false)
                    ->options(fn (): array => ['cible_datetime_locale' => app(\App\Support\DateTimeLocale::class)->getRegionalTag()]),
            ])
            ->columns([
                TextColumn::make('code')
                    ->label('الكود')
                    ->state(fn (Model $record): ?string => RecordCode::customer(static::department(), $record->id))
                    ->extraHeaderAttributes(['class' => 'whitespace-nowrap'])
                    ->extraCellAttributes(['class' => 'record-code-cell whitespace-nowrap'])
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderBy('id', $direction))
                    ->searchable(query: fn (Builder $query, string $search): Builder => RecordCode::applySearch($query, $search, static::department(), RecordCode::TYPE_CUSTOMER)),
                TextColumn::make('name')
                    ->label('الاسم')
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
                    ->placeholder('—')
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
                    ->toggleable(),
                TextColumn::make('nationality')->label('الجنسية')->placeholder('—')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('leadSource.name')->label('مصدر الوصول')->placeholder('—')->toggleable(),
                TextColumn::make('requests_count')->label('الطلبات')->sortable()->toggleable(),
                TextColumn::make('customer_follow_ups_count')->label('سجلات المتابعة')->badge()->color('info')->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label('تاريخ التسجيل')->formatStateUsing(fn ($state) => app(\App\Support\DateTimePresenter::class)->bidi(app(\App\Support\DateTimePresenter::class)->formatDateTime($state)))->html()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')->label('الحالة')->badge()
                    ->state(fn (Model $record): string => $record->trashed() ? 'مؤرشف' : 'نشط')
                    ->color(fn (string $state): string => $state === 'مؤرشف' ? 'warning' : 'success')
                    ->visible(fn (): bool => auth()->user()?->canManageDepartment(static::department()) ?? false)
                    ->toggleable(),
            ])
            ->filters([])
            ->columnManagerMaxHeight('24rem')
            ->recordActions([
                Action::make('openWhatsApp')
                    ->label('فتح WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->iconButton()
                    ->tooltip('فتح WhatsApp')
                    ->url(fn (Model $record): string => static::whatsAppUrl($record->primaryPhone()?->phone_e164))
                    ->openUrlInNewTab()
                    ->visible(fn (Model $record): bool => ! $record->trashed() && static::hasValidWhatsAppPhone($record->primaryPhone()?->phone_e164)),
                Action::make('viewCustomerRequests')
                    ->label('طلبات العميل')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->iconButton()
                    ->tooltip('طلبات العميل')
                    ->modalHeading(fn (Model $record): string => "طلبات العميل: {$record->name}")
                    ->modalDescription('سجل الطلبات المرتبطة بهذا العميل في هذا القسم.')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->modalContent(fn (Model $record) => view('filament.modals.customer-requests', [
                        'requests' => $record->requests()->with(['area', 'owner'])->latest()->get(),
                        'requestResource' => static::department() === Department::Rental ? RentalRequestResource::class : ResaleRequestResource::class,
                        'stageOptions' => RequestFormSchema::stageOptions(static::department()),
                    ])),
                static::getCustomerActionsGroup(),
            ])
            ->paginated([10, 25, 50, 100]);
    }

    public static function getCustomerActionsGroup(): ActionGroup
    {
        $categoryGroups = [
            'profile' => ActionGroup::make([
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
                Action::make('editCustomer')
                    ->label('تعديل العميل')
                    ->icon('heroicon-o-pencil-square')
                    ->modalHeading(fn (Model $record): string => "تعديل بيانات: {$record->name}")
                    ->modalDescription('حدّث بيانات العميل وأرقام هاتفه. أول رقم في القائمة هو الأساسي تلقائيًا.')
                    ->schema(static::formFields(editing: true))
                    ->modalSubmitActionLabel('حفظ التعديلات')
                    ->disabled(fn (Model $record): bool => ! (auth()->user()?->is_company_manager ?? false)
                        && (int) ($record->pending_contact_change_requests_count ?? 0) > 0)
                    ->tooltip(fn (Model $record): ?string => ! (auth()->user()?->is_company_manager ?? false)
                        && (int) ($record->pending_contact_change_requests_count ?? 0) > 0 ? 'يوجد طلب تعديل بانتظار قرار المدير.' : null)
                    ->visible(fn (Model $record): bool => ! $record->trashed())
                    ->fillForm(fn (Model $record): array => [
                        'name' => $record->name,
                        'nationality' => $record->nationality,
                        'lead_source_id' => $record->lead_source_id,
                        'lead_source_other' => $record->lead_source_other,
                        'lead_source_referrer_name' => $record->lead_source_referrer_name,
                        'lead_source_referrer_unknown' => (bool) $record->lead_source_referrer_unknown,
                        'record_snapshot' => json_encode(app(CustomerService::class)->auditValues($record), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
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
                            fn () => app(CustomerService::class)->update(
                                $actor,
                                static::department(),
                                (int) $record->getKey(),
                                $data,
                                $reviewed,
                                $expectedSnapshot,
                            ),
                            $schema,
                            'تعذر تحديث بيانات العميل'
                        );
                    })
                    ->successNotificationTitle(fn (): string => auth()->user()?->is_company_manager ? 'تم حفظ التعديلات' : 'تم إرسال طلب التعديل للمدير'),
                Action::make('createCustomerRequest')
                    ->label(static::department() === Department::Rental ? 'إنشاء طلب إيجار' : 'إنشاء طلب بيع')
                    ->icon('heroicon-o-plus-circle')
                    ->visible(fn (Model $record): bool => ! $record->trashed())
                    ->url(fn (Model $record): string => (static::department() === Department::Rental ? RentalRequestResource::class : ResaleRequestResource::class)::getUrl('create', ['customer_id' => $record->getKey()])),
            ])
                ->label('بيانات العميل')
                ->icon('heroicon-o-user')
                ->dropdown(false),

            'customer-follow-up' => ActionGroup::make([
                Action::make('startCustomerFollowUp')
                    ->label('بدء متابعة العميل')
                    ->icon('heroicon-o-heart')
                    ->action(function (Model $record): void {
                        $actor = auth()->user();
                        abort_unless($actor instanceof User, 403);
                        FilamentValidationHandler::run(
                            fn () => app(CustomerFollowUpService::class)->startForCustomer($actor, static::department(), (int) $record->getKey()),
                            errorTitle: 'تعذر بدء المتابعة'
                        );
                    })
                    ->visible(function (Model $record): bool {
                        if ($record->trashed()) {
                            return false;
                        }

                        return (int) ($record->requests_count ?? 0) === 0
                            && ! $record->customerFollowUps->contains(fn (Model $followUp): bool => $followUp->legacy_customer_id !== null);
                    })
                    ->successNotificationTitle('تم بدء سجل متابعة العميل'),
                Action::make('recordCustomerFollowUpActivity')
                    ->label('تسجيل تواصل')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->modalHeading('تسجيل تواصل')
                    ->modalDescription('سيُسجَّل التواصل ويُحدَّث موعد المتابعة القادمة لهذا العميل.')
                    ->modalSubmitActionLabel('تسجيل التواصل')
                    ->schema([
                        Grid::make(['default' => 1, 'sm' => 2])
                            ->schema([
                                Select::make('follow_up_id')
                                    ->label('سجل المتابعة')
                                    ->options(fn (Model $record): array => self::actionableCustomerFollowUps($record)
                                        ->with('request')->orderByDesc('id')->get()
                                        ->mapWithKeys(fn (Model $followUp): array => [$followUp->id => $followUp->category->label().($followUp->request_id ? ' — طلب '.RecordCode::request(static::department(), $followUp->request_id) : '')])
                                        ->all())
                                    ->live()
                                    ->searchable()
                                    ->required(),
                                Select::make('deal_id')
                                    ->label('الصفقة المرتبطة')
                                    ->options(fn (Get $get, Model $record): array => self::followUpDealOptions($record, $get('follow_up_id')))
                                    ->visible(fn (Get $get, Model $record): bool => self::followUpHasDeal($record, $get('follow_up_id')))
                                    ->searchable(),
                                Select::make('channel')->label('وسيلة التواصل')->options(collect(ContactActivityChannel::cases())->mapWithKeys(fn (ContactActivityChannel $channel): array => [$channel->value => $channel->label()])->all())->required(),
                                DateTimePicker::make('occurred_at')->label('وقت التواصل')->default(now())->native(false)->seconds(false)->maxDate(now())->required(),
                                DateTimePicker::make('next_follow_up_at')->label('المتابعة القادمة')->native(false)->seconds(false)->minDate(now()->addMinute()),
                                Textarea::make('result')->label('نتيجة التواصل')->rows(3)->required()->maxLength(10000)->columnSpanFull(),
                                Textarea::make('notes')->label('ملاحظات')->rows(2)->maxLength(10000),
                                Textarea::make('referral_details')->label('إحالة أو فرصة مستقبلية')->rows(2)->maxLength(10000),
                            ]),
                    ])
                    ->action(function (Model $record, array $data, Schema $schema): void {
                        $actor = auth()->user();
                        abort_unless($actor instanceof User, 403);
                        FilamentValidationHandler::run(
                            fn () => app(CustomerFollowUpService::class)->recordActivity($actor, static::department(), (int) $record->getKey(), (int) $data['follow_up_id'], $data),
                            $schema,
                            'تعذر تسجيل التواصل'
                        );
                    })
                    ->visible(fn (Model $record): bool => ! $record->trashed()
                        && $record->customerFollowUps->contains(fn (Model $followUp): bool => $followUp->category !== null
                            && ($followUp->legacy_customer_id === null || (int) ($record->requests_count ?? 0) === 0)))
                    ->successNotificationTitle('تم تسجيل التواصل وتحديث موعد المتابعة'),
                Action::make('customerFollowUpHistory')
                    ->label('سجل متابعة العميل')
                    ->icon('heroicon-o-clock')
                    ->modalHeading(fn (Model $record): string => "سجل متابعة العميل: {$record->name}")
                    ->modalDescription('ملخص المتابعة وآخر التفاعلات المسجلة مع العميل.')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->modalContent(fn (Model $record) => view('filament.modals.customer-follow-up-history', [
                        'customerFollowUps' => $record->customerFollowUps()->with(['owner', 'request', 'deal', 'activities.actor', 'activities.deal'])->orderByDesc('id')->get(),
                    ]))
                    ->visible(fn (Model $record): bool => (int) ($record->customer_follow_ups_count ?? 0) > 0),
            ])
                ->label('متابعة العميل')
                ->icon('heroicon-o-heart')
                ->dropdown(false),

            'archive' => ActionGroup::make([
                Action::make('archiveCustomer')
                    ->label('أرشفة العميل')
                    ->icon('heroicon-o-archive-box')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading(fn (Model $record): string => "أرشفة العميل: {$record->name}")
                    ->modalSubmitActionLabel('أرشفة العميل')
                    ->modalDescription('سيتم نقل العميل إلى تبويب «المؤرشفون» مع الاحتفاظ بسجل طلباته، ويمكنك استعادته من هناك في أي وقت.')
                    ->visible(fn (Model $record): bool => ! $record->trashed()
                        && (auth()->user()?->canManageDepartment(static::department()) ?? false))
                    ->action(function (Model $record): void {
                        $actor = auth()->user();
                        abort_unless($actor instanceof User, 403);
                        FilamentValidationHandler::run(
                            function () use ($actor, $record): void {
                                app(CustomerService::class)->archive($actor, static::department(), (int) $record->getKey());
                                Notification::make()->title('تمت أرشفة العميل — يمكنك استعادته من تبويب «المؤرشفون»')->success()->send();
                            },
                            errorTitle: 'تعذر أرشفة العميل'
                        );
                    }),
                Action::make('restoreCustomer')
                    ->label('استعادة العميل')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading(fn (Model $record): string => "استعادة العميل: {$record->name}")
                    ->modalDescription('سيعود العميل إلى قائمة العملاء النشطين.')
                    ->modalSubmitActionLabel('استعادة العميل')
                    ->visible(fn (Model $record): bool => $record->trashed()
                        && (auth()->user()?->canManageDepartment(static::department()) ?? false))
                    ->action(function (Model $record): void {
                        $actor = auth()->user();
                        abort_unless($actor instanceof User, 403);
                        FilamentValidationHandler::run(
                            function () use ($actor, $record): void {
                                app(CustomerService::class)->restore($actor, static::department(), (int) $record->getKey());
                                Notification::make()->title('تمت استعادة العميل إلى النشطين')->success()->send();
                            },
                            errorTitle: 'تعذر استعادة العميل'
                        );
                    }),
            ])
                ->label('الأرشفة')
                ->icon('heroicon-o-archive-box')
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
            ->tooltip('خيارات العميل')
            ->dropdownMaxHeight('22rem')
            ->dropdownTeleport()
            ->dropdownFlip()
            ->extraDropdownAttributes(['class' => 'fi-customer-actions-dropdown']);
    }

    private static function importCustomersAction(): Action
    {
        return Action::make('importCustomers')
            ->label('استيراد Excel')
            ->icon('heroicon-o-arrow-up-tray')
            ->modalSubmitActionLabel('بدء الاستيراد')
            ->schema([
                FileUpload::make('file')
                    ->label('ملف الإكسيل (XLSX)')
                    ->required()
                    ->storeFiles(false)
                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                    ->rules(['extensions:xlsx', 'max:10240'])
                    ->helperText('بحد أقصى 10 ميجابايت و5,000 صف. يجب مطابقة أعمدة القالب.'),
            ])
            ->action(function (array $data, Schema $schema) {
                $actor = auth()->user();
                abort_unless($actor instanceof User && $data['file'] instanceof TemporaryUploadedFile, 403);
                $path = $data['file']->getRealPath();
                abort_unless(is_string($path), 422, 'تعذر الوصول إلى الملف المرفوع.');

                $result = FilamentValidationHandler::run(
                    fn () => app(CustomerSpreadsheetImportService::class)->import($actor, static::department(), $path),
                    $schema,
                    'تعذر استيراد ملف العملاء'
                );
                if (! is_array($result)) {
                    return;
                }

                Notification::make()
                    ->title('اكتمل استيراد العملاء')
                    ->body('تم استيراد '.$result['successful'].' صف، وتعذر استيراد '.count($result['failed']).' صف.')
                    ->color($result['failed'] === [] ? 'success' : 'warning')
                    ->send();

                if ($result['failed'] === []) {
                    return;
                }

                $stream = fopen('php://temp', 'r+');
                fwrite($stream, "\xEF\xBB\xBF");
                fputcsv($stream, ['رقم الصف', ...['اسم العميل', 'رقم الهاتف', 'رمز الدولة', 'الجنسية'], 'سبب الخطأ'], ';', '"', '\\');
                foreach ($result['failed'] as $failure) {
                    $safeValues = array_map(static fn (string $value): string => preg_match('/^[\x00-\x20]*[=+\-@]/u', $value) === 1 ? "'{$value}" : $value, $failure['data']);
                    $safeError = preg_match('/^[\x00-\x20]*[=+\-@]/u', $failure['error']) === 1 ? "'{$failure['error']}" : $failure['error'];
                    fputcsv($stream, [$failure['row'], ...$safeValues, $safeError], ';', '"', '\\');
                }
                rewind($stream);
                $csv = stream_get_contents($stream);
                fclose($stream);

                return response()->streamDownload(static function () use ($csv): void {
                    echo $csv;
                }, 'customer-import-failures.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
            });
    }

    private static function downloadImportTemplateAction(): Action
    {
        return Action::make('downloadImportTemplate')
            ->label('تحميل القالب')
            ->icon('heroicon-o-document-arrow-down')
            ->color('gray')
            ->action(function () {
                $path = tempnam(sys_get_temp_dir(), 'cible-import-template-');
                abort_unless(is_string($path), 500);
                $writer = new Writer;
                $writer->openToFile($path);
                $writer->addRow(Row::fromValues(['اسم العميل', 'رقم الهاتف', 'رمز الدولة', 'الجنسية']));
                $writer->close();

                return response()->download($path, 'customer-import-template.xlsx')->deleteFileAfterSend();
            });
    }

    public static function createCustomerAction(): Action
    {
        return Action::make('createCustomer')
            ->label('إضافة عميل')
            ->modalHeading('إضافة عميل جديد')
            ->modalDescription('أدخل بيانات العميل وأرقام التواصل. أول رقم في القائمة هو الأساسي تلقائيًا.')
            ->modalSubmitActionLabel('إضافة العميل')
            ->schema(static::formFields())
            ->action(function (array $data, Schema $schema): void {
                $actor = auth()->user();
                abort_unless($actor instanceof User, 403);
                $data = ContactPhonesField::toServiceData($data);
                $reviewed = (bool) ($data['reviewed_similar_names'] ?? false);
                unset($data['reviewed_similar_names']);

                FilamentValidationHandler::run(
                    fn () => app(CustomerService::class)->create($actor, static::department(), $data, $reviewed),
                    $schema,
                    'تعذر إضافة العميل'
                );
            })
            ->successNotificationTitle('تمت إضافة العميل');
    }

    private static function actionableCustomerFollowUps(Model $record): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $record->customerFollowUps()
            ->whereNotNull('category')
            ->where(function (Builder $query): void {
                $query->whereNull('legacy_customer_id')
                    ->orWhereDoesntHave('customer.requests');
            });
    }

    private static function followUpHasDeal(Model $record, mixed $followUpId): bool
    {
        $followUp = self::actionableCustomerFollowUps($record)->whereKey($followUpId)->first();

        return $followUp?->category === CustomerFollowUpCategory::Successful && (bool) $followUp->request_id;
    }

    /** @return array<int, string> */
    private static function followUpDealOptions(Model $record, mixed $followUpId): array
    {
        $followUp = self::actionableCustomerFollowUps($record)->whereKey($followUpId)->first();
        if ($followUp?->category !== CustomerFollowUpCategory::Successful || ! $followUp->request_id) {
            return [];
        }

        $dealClass = static::department() === Department::Rental ? RentalDeal::class : ResaleDeal::class;

        return $dealClass::query()
            ->where('customer_id', $record->getKey())
            ->where('request_id', $followUp->request_id)
            ->orderByDesc('deal_date')
            ->get()
            ->mapWithKeys(fn (Model $deal): array => [$deal->id => app(\App\Support\DateTimePresenter::class)->bidiText(app(\App\Support\DateTimePresenter::class)->formatDate($deal->deal_date)).' — '.number_format((float) $deal->agreed_total_value, 2).' '.$deal->currency])
            ->all();
    }

    /** @return array<int, Component> */
    private static function formFields(bool $editing = false): array
    {
        $fields = [
            Grid::make(['default' => 1, 'sm' => 2])
                ->schema([
                    TextInput::make('name')
                        ->label('الاسم')
                        ->required()
                        ->maxLength(255)
                        ->live(debounce: 500)
                        ->afterStateUpdated(function (Set $set): void {
                            $set('reviewed_similar_names', false);
                        }),
                    TextInput::make('nationality')->label('الجنسية')->maxLength(100),
                ]),
            ContactPhonesField::make(required: true),
            ...LeadSourceFormFields::make(
                static::department() === Department::Rental ? RentalLeadSource::class : ResaleLeadSource::class,
                $editing,
            ),
            Checkbox::make('reviewed_similar_names')
                ->label('تأكيد: هذا عميل مختلف رغم تشابه الاسم.')
                ->helperText('يظهر التنبيه عند وجود عميل آخر باسم مشابه لتجنب التكرار.')
                ->visible(fn (Get $get, ?Model $record = null): bool => auth()->user() instanceof User
                    && app(CustomerService::class)->hasSimilarNames(
                        static::department(),
                        (string) $get('name'),
                        $record ? (int) $record->getKey() : null,
                    ))
                ->columnSpanFull(),
        ];

        if ($editing) {
            array_unshift($fields, Hidden::make('record_snapshot')->dehydrated());
        }

        return $fields;
    }

    private static function hasValidWhatsAppPhone(?string $phone): bool
    {
        return is_string($phone) && preg_match('/^\\+[1-9]\\d{7,14}$/', $phone) === 1;
    }

    private static function whatsAppUrl(string $phone): string
    {
        abort_unless(static::hasValidWhatsAppPhone($phone), 404);

        return 'https://wa.me/'.substr($phone, 1);
    }
}
