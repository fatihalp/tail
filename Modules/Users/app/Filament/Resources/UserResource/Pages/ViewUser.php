<?php

namespace Modules\Users\app\Filament\Resources\UserResource\Pages;

use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DateTimePicker;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Modules\Users\app\Filament\Resources\UserResource;
use Modules\Users\app\Models\HeadscaleUser;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create_preauth_key')
                ->label('New PreAuth Key')
                ->icon('heroicon-o-key')
                ->form([
                    Checkbox::make('reusable')->label('Reusable'),
                    Checkbox::make('ephemeral')->label('Ephemeral'),
                    DateTimePicker::make('expiration')->label('Expiration')->nullable(),
                ])
                ->action(function (array $data): void {
                    /** @var HeadscaleUser $record */
                    $record = $this->getRecord();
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
                ->label('Delete User')
                ->color('danger')
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->action(function (): void {
                    HeadscaleUser::deleteFromHeadscale($this->getRecord()->name);
                    Notification::make()->title('User deleted')->success()->send();
                    $this->redirect($this->getResource()::getUrl('index'));
                }),
        ];
    }
}
