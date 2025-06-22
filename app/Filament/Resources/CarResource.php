<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CarResource\Pages;
use App\Filament\Resources\CarResource\RelationManagers;
use App\Models\Car;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CarResource extends Resource
{
    protected static ?string $model = Car::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_mobil')
                ->label('Nama Mobil')
                ->required(),

            Forms\Components\TextInput::make('tipe_mobil')
                ->label('Tipe Mobil')
                ->required(),

            Forms\Components\TextInput::make('year')
                ->label('Tahun')
                ->numeric()
                ->required(),

            Forms\Components\TextInput::make('harga_per_hari')
                ->label('Harga per Hari')
                ->numeric()
                ->prefix('Rp')
                ->required(),

            Forms\Components\TextInput::make('jumlah_unit')
                ->label('Jumlah Unit')
                ->numeric()
                ->default(1),

            Forms\Components\FileUpload::make('foto_mobil')
                ->label('Foto Mobil')
                ->image()
                ->directory('cars')
                ->imagePreviewHeight('150'),

            Forms\Components\Textarea::make('description')->label('Deskripsi'),

            Forms\Components\Toggle::make('status')
                ->label('Tersedia')
                ->default(true),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto_mobil')
                    ->label('Foto')
                    ->disk('public')
                    ->height(60),

                Tables\Columns\TextColumn::make('nama_mobil')->label('Nama')->searchable(),
                Tables\Columns\TextColumn::make('tipe_mobil')->label('Tipe'),
                Tables\Columns\TextColumn::make('year')->label('Tahun'),
                Tables\Columns\TextColumn::make('harga_per_hari')->label('Harga')->money('IDR', true),
                Tables\Columns\TextColumn::make('jumlah_unit')->label('Stok'),
                Tables\Columns\IconColumn::make('status')->label('Tersedia')->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('status')->label('Status Tersedia'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCars::route('/'),
            'create' => Pages\CreateCar::route('/create'),
            'edit' => Pages\EditCar::route('/{record}/edit'),
        ];
    }
}
