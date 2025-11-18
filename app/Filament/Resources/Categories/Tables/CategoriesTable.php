<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('slug')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('short_content')
                    ->searchable()
                    ->formatStateUsing(
                        fn (?string $state): ?string => blank($state) ? $state : Str::of($state)->limit(20, ' ...')
                    )
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('link')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('color')
                    ->searchable()
                    ->formatStateUsing(fn (?string $state): ?string => self::renderColorSwatch($state))
                    ->html(),
                TextColumn::make('text_color')
                    ->searchable()
                    ->formatStateUsing(fn (?string $state): ?string => self::renderColorSwatch($state))
                    ->html()
                    ->toggleable(isToggledHiddenByDefault: true),
                ImageColumn::make('img')
                    ->imageWidth(125)
                    /* ->getStateUsing(function ($record) {
                        // si en BDD tu stockes juste "mon-image.jpg"
                        if (! $record->img) {
                            return null;
                        }

                        return asset($record->img);
                    }) */
                    ,
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->hidden(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                    ->hidden(),
                ]),
            ]);
    }

    /**
     * Render a tiny swatch alongside the hex code to visualize the color field.
     */
    protected static function renderColorSwatch(?string $hex): ?string
    {
        if (blank($hex)) {
            return null;
        }

        $color = e($hex);

        return '<span style="display:inline-flex;align-items:center;gap:0.5rem;">'
            . '<span style="display:inline-block;width:1.5rem;height:1.5rem;border-radius:0.25rem;background-color:' . $color . ';border:1px solid #e5e7eb;"></span>'
            . '<span>' . $color . '</span>'
            . '</span>';
    }

}
