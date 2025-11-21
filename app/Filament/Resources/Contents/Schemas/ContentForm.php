<?php

namespace App\Filament\Resources\Contents\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                RichEditor::make('content')
                    ->required()
                    ->columnSpanFull()
                    /* ->toolbarButtons([
                        'heading',
                        'bold',
                        'italic',
                        'strike',
                        'underline',
                        'blockquote',
                        'unorderedList',
                        'orderedList',
                        'link',
                        'codeBlock',
                        'undo',
                        'redo',
                    ]) */
                   ->toolbarButtons([
                        ['bold', 'italic', 'underline', 'strike', 'link'],
                        ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                        ['blockquote', 'bulletList'],
                        ['attachFiles'], // The `customBlocks` and `mergeTags` tools are also added here if those features are used.
                        ['undo', 'redo'],
                   ]),
                Select::make('page_id')
                    ->relationship('page', 'title')
                    ->disabled(true),
            ]);
    }
}
