<?php

namespace App\Filament\Resources\Staff;

use App\Enums\Department;
use App\Enums\RequestStatus;
use App\Filament\Resources\Staff\Pages\ListStaff;
use App\Filament\Support\FilamentValidationHandler;
use App\Models\User;
use App\Services\StaffManagementService;
use Filament\Actions\Action;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class StaffResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'موظف';

    protected static ?string $pluralModelLabel = 'فريق العمل';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|\UnitEnum|null $navigationGroup = 'إدارة الشركة';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('departmentMemberships')
            ->withCount([
                'rentalRequests as open_rental_requests_count' => fn (Builder $query): Builder => $query->where('status', '!=', RequestStatus::Closed->value),
                'resaleRequests as open_resale_requests_count' => fn (Builder $query): Builder => $query->where('status', '!=', RequestStatus::Closed->value),
            ]);
    }

    public static function canViewAny(): bool
    {
        return auth()->user() instanceof User && auth()->user()->is_company_manager;
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    /** @return array<string, PageRegistration> */
    public static function getPages(): array
    {
        return ['index' => ListStaff::route('/')];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading('فريق العمل والصلاحيات')
            ->description('إدارة حسابات الموظفين والمديرين، صلاحيات الأقسام، المصادقة الثنائية، وحالة الحسابات.')
            ->searchPlaceholder('ابحث بالاسم أو البريد الإلكتروني...')
            ->defaultSort('name', 'asc')
            ->columnManagerMaxHeight('24rem')
            ->columns([
                ImageColumn::make('avatar_url')
                    ->label('الصورة')
                    ->circular()
                    ->disk('public')
                    ->defaultImageUrl(asset('images/brand/default-avatar.svg')),
                TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable()
                    ->weight(\Filament\Support\Enums\FontWeight::Medium),
                TextColumn::make('email')
                    ->label('البريد الإلكتروني')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->formatStateUsing(fn (?string $state): string => filled($state)
                        ? '<bdi dir="ltr" class="bidi-isolate">'.e($state).'</bdi>'
                        : '—')
                    ->html(),
                TextColumn::make('is_active')
                    ->label('الحالة')
                    ->badge()
                    ->sortable()
                    ->state(fn (User $record): string => $record->is_active ? 'نشط' : 'معطل')
                    ->color(fn (User $record): string => $record->is_active ? 'success' : 'danger')
                    ->icon(fn (User $record): string => $record->is_active ? 'heroicon-m-check-circle' : 'heroicon-m-no-symbol'),
                TextColumn::make('is_company_manager')
                    ->label('الدور والصلاحية')
                    ->badge()
                    ->sortable()
                    ->state(fn (User $record): string => $record->is_company_manager ? 'مدير' : 'موظف')
                    ->color(fn (User $record): string => $record->is_company_manager ? 'warning' : 'gray')
                    ->icon(fn (User $record): string => $record->is_company_manager ? 'heroicon-m-shield-check' : 'heroicon-m-user'),
                TextColumn::make('departments')
                    ->label('الأقسام')
                    ->badge()
                    ->color('info')
                    ->placeholder('—')
                    ->state(function (User $record): array {
                        if ($record->is_company_manager) {
                            return ['كافة الأقسام'];
                        }

                        return $record->departmentMemberships
                            ->map(fn ($membership): string => $membership->department->label())
                            ->values()
                            ->all();
                    }),
                TextColumn::make('open_rental_requests_count')
                    ->label('طلبات الإيجار المفتوحة')
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'primary' : 'gray')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('open_resale_requests_count')
                    ->label('طلبات البيع المفتوحة')
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'primary' : 'gray')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('can_add_rental_areas')
                    ->label('إضافة مناطق')
                    ->badge()
                    ->toggleable()
                    ->state(function (User $record): string {
                        if ($record->is_company_manager) {
                            return 'مسموح تلقائيًا';
                        }

                        return $record->can_add_rental_areas ? 'مسموح' : 'غير مسموح';
                    })
                    ->color(fn (User $record): string => ($record->is_company_manager || $record->can_add_rental_areas) ? 'success' : 'gray'),
                TextColumn::make('mfa_status')
                    ->label('المصادقة الثنائية (MFA)')
                    ->badge()
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderByRaw('app_authentication_secret IS NOT NULL '.$direction))
                    ->state(fn (User $record): string => $record->hasMultiFactorAuthentication() ? 'مفعّل' : 'غير مفعّل')
                    ->color(fn (User $record): string => $record->hasMultiFactorAuthentication() ? 'success' : 'gray')
                    ->icon(fn (User $record): string => $record->hasMultiFactorAuthentication() ? 'heroicon-m-check-badge' : 'heroicon-m-x-circle'),
                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->formatStateUsing(fn ($state) => app(\App\Support\DateTimePresenter::class)->bidi(app(\App\Support\DateTimePresenter::class)->formatDateTime($state)))
                    ->html()
                    ->sortable()
                    ->toggleable(),
            ])->filters([
                SelectFilter::make('is_company_manager')
                    ->label('الدور')
                    ->options([
                        '1' => 'مدير',
                        '0' => 'موظف',
                    ]),
                SelectFilter::make('department')
                    ->label('القسم')
                    ->options(collect(Department::cases())
                        ->mapWithKeys(fn (Department $department): array => [$department->value => $department->label()])
                        ->all())
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        if (blank($value)) {
                            return $query;
                        }

                        return $query->where(function (Builder $sub) use ($value): void {
                            $sub->where('is_company_manager', true)
                                ->orWhereHas('departmentMemberships', fn (Builder $membership) => $membership->where('department', $value));
                        });
                    }),
                SelectFilter::make('mfa_status')
                    ->label('المصادقة الثنائية (MFA)')
                    ->options([
                        'enabled' => 'مفعّل',
                        'disabled' => 'غير مفعّل',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'enabled' => $query->whereNotNull('app_authentication_secret'),
                            'disabled' => $query->whereNull('app_authentication_secret'),
                            default => $query,
                        };
                    }),
                SelectFilter::make('is_active')
                    ->label('حالة الحساب')
                    ->options([
                        '1' => 'نشط',
                        '0' => 'معطل',
                    ]),
            ])->recordActions([
                Action::make('editEmployee')
                    ->label('تعديل')
                    ->icon('heroicon-o-pencil-square')
                    ->visible(fn (User $record): bool => static::canEdit($record))
                    ->modalHeading(fn (User $record): string => "تعديل بيانات {$record->name}")
                    ->modalDescription('تعديل الدور الوظيفي، الأقسام المصرح بها، أو بيانات الدخول.')
                    ->modalSubmitActionLabel('حفظ التعديلات')
                    ->schema(fn (User $record): array => static::formFields(editing: true, record: $record))
                    ->fillForm(function (User $record): array {
                        $managed = array_map(
                            fn (Department $d): string => $d->value,
                            app(StaffManagementService::class)->managedDepartments(auth()->user()),
                        );

                        return [
                            'name' => $record->name,
                            'email' => $record->email,
                            'avatar_url' => $record->avatar_url,
                            'is_company_manager' => $record->is_company_manager ? 1 : 0,
                            'departments' => $record->departmentMemberships
                                ->map(fn ($membership): string => $membership->department instanceof Department
                                    ? $membership->department->value
                                    : (string) $membership->department)
                                ->filter(fn (string $dept): bool => in_array($dept, $managed, true))
                                ->values()
                                ->all(),
                            'can_add_rental_areas' => $record->can_add_rental_areas,
                        ];
                    })
                    ->action(function (User $record, array $data, Schema $schema): void {
                        FilamentValidationHandler::run(
                            fn () => app(StaffManagementService::class)->updateEmployee(auth()->user(), (int) $record->getKey(), $data),
                            $schema,
                            'تعذر حفظ التعديلات'
                        );
                    })
                    ->successNotificationTitle('تم حفظ التعديلات'),
                Action::make('deactivateEmployee')
                    ->label('تعطيل الحساب')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->visible(fn (User $record): bool => static::canEdit($record) && $record->is_active && auth()->id() !== $record->id)
                    ->requiresConfirmation()
                    ->modalHeading(fn (User $record): string => "تعطيل حساب {$record->name}")
                    ->modalDescription('سيتم منع المستخدم من تسجيل الدخول وإنهاء جلساته النشطة فورًا. يشترط عدم وجود طلبات مفتوحة أو متابعات نشطة مسندة إليه.')
                    ->modalSubmitActionLabel('نعم، تعطيل الحساب')
                    ->action(function (User $record): void {
                        FilamentValidationHandler::run(
                            fn () => app(StaffManagementService::class)->setActiveStatus(auth()->user(), (int) $record->getKey(), false),
                            errorTitle: 'تعذر تعطيل الحساب'
                        );
                    })
                    ->successNotificationTitle('تم تعطيل الحساب وإنهاء جلساته النشطة'),
                Action::make('reactivateEmployee')
                    ->label('إعادة تفعيل')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (User $record): bool => static::canEdit($record) && ! $record->is_active)
                    ->requiresConfirmation()
                    ->modalHeading(fn (User $record): string => "إعادة تفعيل حساب {$record->name}")
                    ->modalDescription('سيتم السماح للمستخدم بتسجيل الدخول للنظام مجددًا بصلاحياته الحالية.')
                    ->modalSubmitActionLabel('نعم، تفعيل الحساب')
                    ->action(function (User $record): void {
                        FilamentValidationHandler::run(
                            fn () => app(StaffManagementService::class)->setActiveStatus(auth()->user(), (int) $record->getKey(), true),
                            errorTitle: 'تعذر تفعيل الحساب'
                        );
                    })
                    ->successNotificationTitle('تمت إعادة تفعيل الحساب'),
                Action::make('setupMyMfa')
                    ->label('إعداد MFA لحسابك')
                    ->icon('heroicon-o-shield-check')
                    ->color('primary')
                    ->visible(fn (User $record): bool => (auth()->id() === $record->id) && ! $record->hasMultiFactorAuthentication())
                    ->url(fn (): ?string => filament()->getProfileUrl()),
                Action::make('disableMfa')
                    ->label('تعطيل MFA')
                    ->icon('heroicon-o-shield-exclamation')
                    ->color('danger')
                    ->visible(fn (User $record): bool => static::canEdit($record) && $record->hasMultiFactorAuthentication())
                    ->requiresConfirmation()
                    ->modalHeading('تعطيل المصادقة الثنائية (MFA)')
                    ->modalDescription(fn (User $record): string => "تعطيل المصادقة الثنائية لحساب {$record->name}؟ سيكتفي الحساب بكلمة المرور فقط لتسجيل الدخول.")
                    ->modalSubmitActionLabel('نعم، تعطيل MFA')
                    ->action(function (User $record): void {
                        FilamentValidationHandler::run(
                            fn () => app(StaffManagementService::class)->disableMfa(auth()->user(), (int) $record->getKey()),
                            errorTitle: 'تعذر تعطيل المصادقة الثنائية'
                        );
                    })
                    ->successNotificationTitle('تم إلغاء تفعيل المصادقة الثنائية (MFA) بنجاح لهذا الحساب'),
            ]);
    }

    public static function createEmployeeAction(): Action
    {
        return Action::make('createEmployee')
            ->label('إضافة موظف')
            ->icon('heroicon-o-user-plus')
            ->visible(fn (): bool => static::canCreate())
            ->modalHeading('إضافة موظف جديد')
            ->modalDescription('أنشئ حسابًا جديدًا وحدد دوره الوظيفي والأقسام المصرح له بالعمل فيها.')
            ->modalSubmitActionLabel('إضافة الموظف')
            ->schema(static::formFields(editing: false))
            ->action(function (array $data, Schema $schema): void {
                FilamentValidationHandler::run(
                    fn () => app(StaffManagementService::class)->createEmployee(auth()->user(), $data),
                    $schema,
                    'تعذر إضافة الموظف'
                );
            })
            ->successNotificationTitle('تمت إضافة الموظف بنجاح');
    }

    /** @return array<int, Component> */
    private static function formFields(bool $editing, ?User $record = null): array
    {
        $actor = auth()->user();
        $departments = $actor instanceof User
            ? app(StaffManagementService::class)->managedDepartments($actor)
            : [];

        $isSelf = $editing && $record && $actor && $actor->is($record);

        return [
            FileUpload::make('avatar_url')
                ->label('الصورة الشخصية')
                ->avatar()
                ->image()
                ->disk('public')
                ->directory('avatars')
                ->visibility('public')
                ->maxSize(2048)
                ->imageEditor()
                ->circleCropper(),
            TextInput::make('name')
                ->label('الاسم')
                ->required()
                ->maxLength(255),
            TextInput::make('email')
                ->label('البريد الإلكتروني')
                ->email()
                ->required()
                ->maxLength(255),
            TextInput::make('password')
                ->label($editing ? 'كلمة مرور جديدة (اختياري)' : 'كلمة المرور')
                ->password()
                ->revealable()
                ->required(! $editing)
                ->minLength(6)
                ->helperText($editing ? 'اتركه فارغًا للإبقاء على كلمة المرور الحالية، أو أدخل 6 أحرف على الأقل.' : '6 أحرف على الأقل.')
                ->dehydrated(fn ($state): bool => filled($state)),
            Select::make('is_company_manager')
                ->label('الدور')
                ->options([
                    0 => 'موظف',
                    1 => 'مدير',
                ])
                ->default(0)
                ->required()
                ->disabled((bool) $isSelf)
                ->helperText($isSelf ? 'لا يمكن إزالة صلاحية المدير عن حسابك الحالي.' : 'المدير لديه وصول كامل لجميع الأقسام (وعند ترقية موظف إلى مدير تُلغى قيود الأقسام الفردية).')
                ->live(),
            Select::make('departments')
                ->label('الأقسام المصرح بها')
                ->multiple()
                ->visible(fn (Get $get): bool => ! (bool) $get('is_company_manager'))
                ->required(fn (Get $get): bool => ! (bool) $get('is_company_manager'))
                ->minItems(fn (Get $get): int => ! (bool) $get('is_company_manager') ? 1 : 0)
                ->helperText('لا يمكن إزالة قسم عن موظف لديه طلبات غير مغلقة أو متابعات عملاء نشطة في هذا القسم.')
                ->options(collect($departments)->mapWithKeys(fn (Department $department): array => [$department->value => $department->label()])->all()),
            Toggle::make('can_add_rental_areas')
                ->label('السماح بإضافة مناطق')
                ->default(false)
                ->helperText('يسمح للموظف بإدارة وإضافة المناطق في صفحة «المناطق».')
                ->visible(fn (Get $get): bool => ! (bool) $get('is_company_manager')),
            Placeholder::make('mfa_status_info')
                ->label('المصادقة الثنائية (MFA)')
                ->content(function (?User $record): string {
                    if (! $record) {
                        return 'يمكن للموظف إعداد المصادقة الثنائية من صفحته الشخصية فور إنشاء حسابه.';
                    }
                    if ($record->hasMultiFactorAuthentication()) {
                        return 'مفعّلة على هذا الحساب.';
                    }

                    return 'غير مفعّلة. يمكن تفعيلها من صفحة الملف الشخصي.';
                }),
        ];
    }
}
