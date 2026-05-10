<?php

namespace Modules\Devices\app\Filament\Resources;

use BackedEnum;
use UnitEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Devices\app\Filament\Resources\DeviceResource\Pages;
use Modules\Devices\app\Models\Device;

class DeviceResource extends Resource
{
    protected static ?string $model = Device::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-computer-desktop';

    protected static string|UnitEnum|null $navigationGroup = 'Headscale';

    protected static ?int $navigationSort = 1;

    protected static ?string $label = 'Device';

    protected static ?string $pluralLabel = 'Devices';

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('name')->label('Name'),
            TextEntry::make('ip_addresses')
                ->label('IP Addresses')
                ->formatStateUsing(fn($state) => is_array($state) ? implode(', ', $state) : $state),
            TextEntry::make('owner_name')->label('Owner'),
            TextEntry::make('os')->label('OS'),
            TextEntry::make('os_version')->label('OS Version'),
            TextEntry::make('last_seen')->label('Last Seen')->dateTime(),
            TextEntry::make('expiry')->label('Expiry')->dateTime(),
            IconEntry::make('is_online')->label('Online')->boolean(),
            IconEntry::make('is_expired')->label('Expired')->boolean(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('ip_addresses')
                    ->label('IP Addresses')
                    ->formatStateUsing(fn($state) => is_array($state) ? implode(', ', $state) : $state)
                    ->copyable(),

                TextColumn::make('owner_name')
                    ->label('Owner')
                    ->searchable()
                    ->sortable(),

                IconColumn::make('is_online')
                    ->label('Online')
                    ->boolean(),

                IconColumn::make('is_expired')
                    ->label('Expired')
                    ->boolean(),

                TextColumn::make('os')
                    ->label('OS')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('last_seen')
                    ->label('Last Seen')
                    ->dateTime()
                    ->sortable(),
            ])
            ->headerActions([
                Action::make('sync')
                    ->label('Sync from Headscale')
                    ->icon('heroicon-o-arrow-path')
                    ->color('gray')
                    ->action(function (): void {
                        try {
                            Device::syncFromApi();
                            Notification::make()->title('Devices synced')->success()->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('Sync failed')->body($e->getMessage())->danger()->send();
                        }
                    }),
            ])
            ->actions([
                ViewAction::make(),

                Action::make('rename')
                    ->icon('heroicon-o-pencil')
                    ->modalWidth('sm')
                    ->form([
                        \Filament\Forms\Components\TextInput::make('name')->required()->label('New Name'),
                    ])
                    ->action(function (Device $record, array $data): void {
                        Device::renameInHeadscale($record->id, $data['name']);
                        Notification::make()->title('Device renamed')->success()->send();
                    }),

                Action::make('expire')
                    ->icon('heroicon-o-clock')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->hidden(fn(Device $record): bool => (bool) $record->is_expired)
                    ->action(function (Device $record): void {
                        Device::expireInHeadscale($record->id);
                        Notification::make()->title('Device expired')->success()->send();
                    }),

                Action::make('delete')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (Device $record): void {
                        Device::deleteFromHeadscale($record->id);
                        Notification::make()->title('Device deleted')->success()->send();
                    }),
            ])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDevices::route('/'),
            'view'  => Pages\ViewDevice::route('/{record}'),
        ];
    }
}
