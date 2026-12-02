<?php

namespace App\Filament\Desk\WikiNoteResource\Pages;

use App\Filament\Desk\WikiNoteResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = WikiNoteResource::class;
}
