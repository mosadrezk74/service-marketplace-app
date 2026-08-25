<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ShortLink;
use App\Services\PaymobService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-receipt-refund';
    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): ?string
    {
        return __('order.orders');
    }

    public static function getLabel(): ?string
    {
        return __('order.financial_transactions');
    }

    public static function getPluralLabel(): string
    {
        return __('order.financial_transactions');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label(__('order.order_number'))
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage(__('order.order_number_copied')),

                Tables\Columns\TextColumn::make('user.first_name')
                    ->label(__('user.name'))
                    ->formatStateUsing(fn($state, $record) => $record->user ? $record->user->first_name . ' ' . $record->user->last_name : '-')
                    ->searchable(query: function ($query, string $search): void {
                        $query->whereHas('user', function ($q) use ($search) {
                            $q->where('first_name', 'like', "%{$search}%")
                              ->orWhere('last_name', 'like', "%{$search}%");
                        });
                    })
                    ->icon('heroicon-o-user')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('user.phone')
                    ->label(__('user.phone'))
                    ->searchable(query: function ($query, string $search): void {
                        $query->whereHas('user', fn($q) => $q->where('phone', 'like', "%{$search}%"));
                    })
                    ->formatStateUsing(fn($state) => $state ? ('+' . $state) : '-')
                    ->url(fn($record) => $record->user?->phone ? 'https://wa.me/' . preg_replace('/\D/', '', $record->user->phone) : null, shouldOpenInNewTab: true)
                    ->color('success')
                    ->icon('heroicon-o-phone'),

                Tables\Columns\TextColumn::make('serviceable.name')
                    ->label(__('order.service_name'))
                    ->formatStateUsing(fn($state, $record) => $record->serviceable?->getTranslation('name', app()->getLocale()) ?? '-'),

                Tables\Columns\TextColumn::make('final_price')
                    ->label(__('order.final_price'))
                    ->money('sar')
                    ->color('success')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('status')
                    ->label(__('order.status'))
                    ->badge()
                    ->sortable()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'in_progress' => 'info',
                        'completed' => 'success',
                        default => 'secondary',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => __('order.pending'),
                        'in_progress' => __('order.in_progress'),
                        'completed' => __('order.completed'),
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('payment_link')
                    ->label(__('order.payment_link'))
                    ->limit(20)
                    ->color('info')
                    ->copyable()
                    ->copyMessage(__('order.payment_link_copied'))
                    ->formatStateUsing(fn($state) => $state ?: __('order.payment_link_not_created'))
                    ->url(fn($record) => $record->payment_link, shouldOpenInNewTab: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('order.created_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label(__('order.status'))
                    ->options([
                        'pending' => __('order.pending'),
                        'in_progress' => __('order.in_progress'),
                        'completed' => __('order.completed'),
                    ])
                    ->placeholder(__('order.all_status')),
            ])
            ->actions([
                Tables\Actions\Action::make('editFinalPrice')
                    ->label(__('order.edit_final_price'))
                    ->icon('heroicon-o-pencil')
                    ->color('primary')
                    ->form([
                        Forms\Components\TextInput::make('final_price')
                            ->label(__('order.final_price'))
                            ->numeric()
                            ->minValue(0)
                            ->default(fn($record) => $record->final_price)
                            ->required(),
                    ])
                    ->action(function (Order $record, array $data) {
                        $status = $record->status === 'pending' ? 'in_progress' : $record->status;

                        $record->update([
                            'final_price' => $data['final_price'],
                            'status' => $status,
                        ]);

                        Notification::make()
                            ->title(__('order.price_updated'))
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('generate_payment')
                    ->label(__('order.generate_payment'))
                    ->color('success')
                    ->icon('heroicon-o-currency-dollar')
                    ->requiresConfirmation()
                    ->action(function (Order $record, PaymobService $paymob) {
                        $payment = Payment::create([
                            'user_id' => $record->user_id,
                            'serviceable_id' => $record->serviceable_id,
                            'serviceable_type' => $record->serviceable_type,
                            'amount' => $record->final_price ?? 0,
                            'status' => 'pending',
                        ]);

                        $billingData = [
                            'first_name' => $record->user->first_name ?? 'NA',
                            'last_name' => $record->user->last_name ?? 'NA',
                            'email' => $record->user->email ?? 'NA',
                            'phone_number' => $record->user->phone ?? 'NA',
                        ];

                        $callbackUrl = route('paymob.callback');
                        $redirectUrl = $paymob->initiatePayment($payment, [
                            'billing_data' => $billingData,
                            'callback_url' => $callbackUrl,
                        ]);

                        $short = ShortLink::createShortLink($redirectUrl);

                        $record->update([
                            'payment_link' => $short->getShortUrl(),
                            'status' => $record->status === 'pending' ? 'in_progress' : $record->status,
                        ]);

                        try {
                            app(\App\Services\NotificationService::class)->sendToUser(
                                $record->user_id,
                                ['ar' => 'تم إنشاء رابط الدفع', 'en' => 'Payment link generated'],
                                ['ar' => 'قام المسؤول بإنشاء رابط دفع جديد لطلبك.', 'en' => 'The admin has generated a new payment link for your order.'],
                                'payment_link'
                            );
                        } catch (\Throwable $e) {
                            \Log::error('فشل إرسال إشعار للمستخدم', ['user_id' => $record->user_id, 'error' => $e->getMessage()]);
                        }

                        Notification::make()
                            ->title(__('order.payment_generated_success'))
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('markCompleted')
                    ->label(__('order.mark_completed'))
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn($record) => $record->status !== 'completed')
                    ->action(function (Order $record) {
                        $record->update(['status' => 'completed']);

                        Notification::make()
                            ->title(__('order.order_completed'))
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }
}
