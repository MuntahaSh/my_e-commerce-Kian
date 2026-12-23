<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')   // by  user relation inside the Order model we got name from user table
                ->label('Customer')
                ->sortable()
                ->searchable(),

                TextColumn::make('grand_total')
                ->label('Grand Total')
                ->numeric()
                ->sortable()
                ->money('ILS'), // this give ils icon


                TextColumn::make('payment_method')
                ->label('Payment Method')
                ->searchable()
                ->sortable(),

                SelectColumn::make('payment_status')
                ->label('Payment Status')
                ->options([
                    'pending' => 'Pending',
                    'uploaded' => 'Uploaded',
                    'verified' => 'Verified',

                ])
                ->sortable()
                ->searchable(),
                TextColumn::make('payment_receipt')
    ->label('Payment Receipt')
    ->formatStateUsing(function ($state) {
        if (!$state) {
            return 'No Receipt';
        }

        return 'Download';
    })
    ->url(fn ($record) => $record->payment_receipt
        ? asset('storage/' . $record->payment_receipt)
        : null
    )
    ->openUrlInNewTab(),

                TextColumn::make('currency')
                ->sortable()
                ->searchable(),

                SelectColumn::make('shipping_method')
                ->label('طريقة الشحن')
                ->options([
                    'none' => 'لا يوجد',
                    'local_delivery' => 'توصيل محلي',
                    'pickup' => 'استلام من المحل'
                ])
                ->sortable()
                ->searchable(),

                SelectColumn::make('status')
                ->label('حالة الطلب')
                ->options([
                    'new' => 'جديد',
                    'processing' => 'قيد المعالجة',
                    'shipped' => 'تم الشحن',
                    'delivered' => 'تم التوصيل',
                    'canceled' => 'ملغي'
                ])
                ->searchable()
                ->sortable(),




                TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault:true),


                TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault:true),






                //
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()


                ])

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
