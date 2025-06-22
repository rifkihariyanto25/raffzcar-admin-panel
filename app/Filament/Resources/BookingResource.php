<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookingResource\Pages;
use App\Filament\Resources\BookingResource\RelationManagers;
use App\Models\Booking;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->label('User')
                ->required(),

            Forms\Components\Select::make('car_id')
                ->relationship('car', 'nama_mobil')
                ->label('Mobil')
                ->required(),

            Forms\Components\TextInput::make('nama_lengkap')->required(),
            Forms\Components\TextInput::make('whatsapp')->required(),
            Forms\Components\TextInput::make('email')->email()->required(),

            Forms\Components\Select::make('driver_option')
                ->options([
                    'yes' => 'Dengan Sopir',
                    'no' => 'Tanpa Sopir',
                ])
                ->label('Pilih Sopir')
                ->required(),

            Forms\Components\TextInput::make('pickup_location')->label('Lokasi Jemput'),
            Forms\Components\TextInput::make('return_location')->label('Lokasi Kembali'),

            Forms\Components\FileUpload::make('ktp_image')->label('Upload KTP')->directory('ktp')->disk('public'),
            Forms\Components\FileUpload::make('sim_image')->label('Upload SIM')->directory('sim')->disk('public'),

            Forms\Components\TextInput::make('total_price')->numeric()->label('Total Harga'),
            Forms\Components\Textarea::make('special_notes')->label('Catatan Tambahan'),

            Forms\Components\Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'confirmed' => 'Confirmed',
                    'paid' => 'Paid',
                    'cancelled' => 'Cancelled',
                ])
                ->default('pending'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label('User'),
                Tables\Columns\TextColumn::make('car.nama_mobil')->label('Mobil'),
                Tables\Columns\TextColumn::make('nama_lengkap'),
                Tables\Columns\TextColumn::make('whatsapp'),
                Tables\Columns\TextColumn::make('start_date')->date(),
                Tables\Columns\TextColumn::make('end_date')->date(),
                Tables\Columns\BadgeColumn::make('status')->colors([
                    'primary' => 'pending',
                    'success' => 'paid',
                    'warning' => 'confirmed',
                    'danger' => 'cancelled',
                ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'confirmed' => 'Confirmed',
                    'paid' => 'Paid',
                    'cancelled' => 'Cancelled',
                ]),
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
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}
