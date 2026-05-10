<?php

namespace Modules\Devices\app\Filament\Resources\DeviceResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Devices\app\Filament\Resources\DeviceResource;

class ListDevices extends ListRecords
{
    protected static string $resource = DeviceResource::class;
}
