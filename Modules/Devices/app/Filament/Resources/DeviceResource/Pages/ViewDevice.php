<?php

namespace Modules\Devices\app\Filament\Resources\DeviceResource\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Modules\Devices\app\Filament\Resources\DeviceResource;
use Modules\Devices\app\Models\Device;

class ViewDevice extends ViewRecord
{
    protected static string $resource = DeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('expire')
                ->label('Expire Device')
                ->color('warning')
                ->icon('heroicon-o-clock')
                ->requiresConfirmation()
                ->hidden(fn(): bool => $this->getRecord()->is_expired)
                ->action(function (): void {
                    Device::expireInHeadscale($this->getRecord()->id);
                    Notification::make()->title('Device expired')->success()->send();
                    $this->refreshFormData(['is_expired']);
                }),

            Action::make('delete')
                ->label('Delete Device')
                ->color('danger')
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->action(function (): void {
                    Device::deleteFromHeadscale($this->getRecord()->id);
                    Notification::make()->title('Device deleted')->success()->send();
                    $this->redirect($this->getResource()::getUrl('index'));
                }),
        ];
    }
}
