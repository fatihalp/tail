<?php

namespace Modules\Users\app\Filament\Resources;

use BackedEnum;
use UnitEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Users\app\Filament\Resources\UserResource\Pages;
use Modules\Users\app\Models\HeadscaleUser;

class UserResource extends Resource
{
    protected static ?string $model = HeadscaleUser::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|UnitEnum|null $navigationGroup = 'Headscale';

    protected static ?int $navigationSort = 2;

    protected static ?string $label = 'User';

    protected static ?string $pluralLabel = 'Users';

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('name')->label('Username'),
            TextEntry::make('id')->label('ID'),
            TextEntry::make('created_at')->label('Created At')->dateTime(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Username')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('id')
                    ->label('ID'),

                TextColumn::make('created_at')
                    ->label('Created At')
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
                            HeadscaleUser::syncFromApi();
                            Notification::make()->title('Users synced')->success()->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('Sync failed')->body($e->getMessage())->danger()->send();
                        }
                    }),

                Action::make('create_user')
                    ->label('New User')
                    ->icon('heroicon-o-plus')
                    ->form([
                        TextInput::make('name')->required()->label('Username'),
                    ])
                    ->action(function (array $data): void {
                        HeadscaleUser::createInHeadscale($data['name']);
                        Notification::make()->title('User created')->success()->send();
                    }),
            ])
            ->actions([
                ViewAction::make(),

                Action::make('rename')
                    ->icon('heroicon-o-pencil')
                    ->form([
                        TextInput::make('name')->required()->label('New Username'),
                    ])
                    ->action(function (HeadscaleUser $record, array $data): void {
                        HeadscaleUser::renameInHeadscale($record->name, $data['name']);
                        Notification::make()->title('User renamed')->success()->send();
                    }),

                Action::make('create_preauth_key')
                    ->label('New PreAuth Key')
                    ->icon('heroicon-o-key')
                    ->form([
                        Checkbox::make('reusable')->label('Reusable'),
                        Checkbox::make('ephemeral')->label('Ephemeral'),
                        DateTimePicker::make('expiration')->label('Expiration')->nullable(),
                    ])
                    ->action(function (HeadscaleUser $record, array $data): void {
                        $key = $record->createPreAuthKey(
                            $data['reusable']  ?? false,
                            $data['ephemeral'] ?? false,
                            isset($data['expiration']) ? Carbon::parse($data['expiration'])->toIso8601String() : null
                        );
                        Notification::make()
                            ->title('PreAuth Key Created')
                            ->body('Key: ' . ($key['key'] ?? ''))
                            ->success()
                            ->persistent()
                            ->send();
                    }),

                Action::make('delete')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (HeadscaleUser $record): void {
                        HeadscaleUser::deleteFromHeadscale($record->name);
                        Notification::make()->title('User deleted')->success()->send();
                    }),
            ])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'view'  => Pages\ViewUser::route('/{record}'),
        ];
    }
}
