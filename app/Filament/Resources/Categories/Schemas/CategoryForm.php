<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->disabled(true)
                    ->required(),
                TextInput::make('slug')
                    ->required()
                    ->disabled(true),
                TextInput::make('short_content')
                    ->required()
                    ->default('It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.'),
                TextInput::make('link')
                    ->required()
                    ->default('https://mjcsalon.goasso.org'),
                ColorPicker::make('color')
                    ->disabled(true)
                    ->required()
                    ->default('#00006e'),
                ColorPicker::make('text_color')
                    ->disabled(true)
                    ->required()
                    ->default('#fcfbf7'),
                FileUpload::make('img')
                    ->image()
                    ->imagePreviewHeight('250')
                    ->loadingIndicatorPosition('left')
                    ->panelLayout('compact')
                    ->openable()
                    ->downloadable()
                    ->saveUploadedFileUsing(
                        function (TemporaryUploadedFile $file, callable $get): string {
                            $slug = Str::slug($get('slug') ?? $get('title') ?? 'category') ?: 'category';
                            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                            $directory = public_path("img/activities/{$slug}");

                            File::ensureDirectoryExists($directory);
                            $file->saveAs($directory, $filename);

                            return "img/activities/{$slug}/{$filename}";
                        }
                    )
                    ->deleteUploadedFileUsing(
                        function (?string $filePath): void {
                            if (blank($filePath)) {
                                return;
                            }

                            $absolutePath = public_path($filePath);

                            if (File::exists($absolutePath)) {
                                File::delete($absolutePath);
                            }
                        }
                    )
                    ->required(),
            ]);
    }
}
