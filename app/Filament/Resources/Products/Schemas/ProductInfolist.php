<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Details')
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('sku'),
                        TextEntry::make('price')
                            ->numeric(decimalPlaces: 2),
                        TextEntry::make('stock')
                            ->numeric(),
                        IconEntry::make('is_active')
                            ->boolean(),
                        TextEntry::make('description')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
