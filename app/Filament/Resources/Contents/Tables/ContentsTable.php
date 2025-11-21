<?php

namespace App\Filament\Resources\Contents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ContentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    Stack::make([
                        TextColumn::make('title')
                            ->searchable()
                            ->label('Titre')
                            ->weight('bold'),
                        TextColumn::make('content')
                            ->label('Extrait')
                            ->formatStateUsing(
                                fn (?string $state): ?string => filled($state)
                                    ? Str::of(strip_tags($state))->limit(50)
                                    : null
                            )
                            ->wrap(),
                    ])->extraAttributes(['class' => 'space-y-1']),
                    Stack::make([
                        TextColumn::make('page.title')
                            ->label('Page')
                            ->badge()
                            ->sortable(),
                        /* TextColumn::make('created_at')
                            ->label('Créé le')
                            ->dateTime()
                            ->sortable()
                            ->toggleable(isToggledHiddenByDefault: true), */
                    ])->alignEnd(),
                ]),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->groups([
                'page.title',
            ])
            ->defaultGroup('page.title')
            ->filtersLayout(FiltersLayout::AboveContent)
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            /* ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]) */
            ;
    }
}
