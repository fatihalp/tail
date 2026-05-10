<?php

namespace Modules\Users\app\Filament\Resources\UserResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Users\app\Filament\Resources\UserResource;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;
}
