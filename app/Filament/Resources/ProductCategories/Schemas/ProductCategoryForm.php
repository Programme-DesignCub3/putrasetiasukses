<?php

namespace App\Filament\Resources\ProductCategories\Schemas;

use App\Models\ProductCategory;
use App\Support\FilamentTranslatableFields;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ProductCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make([
                    'default' => 1,
                    'xl' => 3,
                ])
                    ->schema([
                        Grid::make(1)
                            ->schema([
                                Section::make(__('admin.form.product_category.section_content'))
                                    ->description(__('admin.form.product_category.section_content_desc'))
                                    ->schema([
                                        FilamentTranslatableFields::translate(
                                            fn (string $locale): array => [
                                                FilamentTranslatableFields::textInput('name', 'Nama', $locale)
                                                    ->maxLength(255),
                                            ],
                                            label: __('admin.form.product_category.name_label'),
                                            columns: 1,
                                        ),
                                        FilamentTranslatableFields::translate(
                                            fn (string $locale): array => [
                                                FilamentTranslatableFields::textarea('description', 'Deskripsi', $locale, 5, required: false)
                                                    ->columnSpanFull(),
                                            ],
                                            label: __('admin.form.product_category.description'),
                                            columns: 1,
                                        ),
                                    ]),
                            ])
                            ->columnSpan([
                                'default' => 1,
                                'xl' => 2,
                            ]),

                        Grid::make(1)
                            ->schema([
                                Section::make(__('admin.form.product_category.section_info'))
                                    ->description(__('admin.form.product_category.section_info_desc'))
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label(__('admin.form.product_category.active'))
                                            ->default(true),
                                        TextInput::make('slug')
                                            ->visible(fn (string $operation): bool => $operation === 'edit')
                                            ->disabled(fn (Get $get): bool => ! $get('edit_slug'))
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->helperText(__('admin.form.product_category.slug_helper')),
                                        Toggle::make('edit_slug')
                                            ->label(__('admin.form.product_category.edit_slug'))
                                            ->default(false)
                                            ->live()
                                            ->dehydrated(false)
                                            ->visible(fn (string $operation): bool => $operation === 'edit'),
                                    ])
                                    ->columns(1),

                                Section::make(__('admin.form.product_category.section_media'))
                                    ->description(__('admin.form.product_category.section_media_desc'))
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('category_image')
                                            ->label(__('admin.form.product_category.image'))
                                            ->collection(ProductCategory::ImageCollection)
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(5120),
                                        SpatieMediaLibraryFileUpload::make('category_gallery')
                                            ->label(__('admin.form.product_category.gallery'))
                                            ->collection(ProductCategory::GalleryCollection)
                                            ->multiple()
                                            ->reorderable()
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(5120),
                                    ])
                                    ->columns(1),
                            ])
                            ->columnSpan(1),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
