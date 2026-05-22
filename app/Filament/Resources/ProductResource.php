<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor; 
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Produk')
                    ->description('Lengkapi detail baju yang akan dijual')
                    ->schema([
                        FileUpload::make('image')
                            ->image()
                            ->disk('public') 
                            ->directory('products')
                            ->required()
                            ->columnSpanFull(),
                        
                        TextInput::make('name')
                            ->label('Nama Baju')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('price')
                            ->label('Harga Jual')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                        
                        RichEditor::make('description')
                            ->label('Deskripsi Lengkap')
                            ->helperText('Jelaskan bahan, detail ukuran, atau keunggulan baju ini.')
                            ->columnSpanFull(),

                        Repeater::make('size_options')
                            ->label('Pilihan Ukuran & Stok')
                            ->schema([
                                Select::make('size')
                                    ->label('Ukuran')
                                    ->options([
                                        'S' => 'Small',
                                        'M' => 'Medium',
                                        'L' => 'Large',
                                        'XL' => 'Extra Large',
                                        'XXL' => 'Double XL',
                                    ])
                                    ->required(),
                                TextInput::make('stock')
                                    ->label('Jumlah Stok')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),
                            ])
                            ->columns(2)
                            ->columnSpanFull()
                            ->addActionLabel('Tambah Ukuran Baru')
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->disk('public')
                    ->label('Foto'),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR'),

                Tables\Columns\TextColumn::make('size_options')
                    ->label('Stok Per Ukuran')
                    ->formatStateUsing(function ($state) {
                        // Memastikan data didecode jika masih berbentuk string JSON
                        $data = is_string($state) ? json_decode($state, true) : $state;
                        
                        // Cek apakah data valid dan memiliki isi
                        if (empty($data) || !is_array($data)) {
                            return 'Belum diatur';
                        }
                        
                        // Menampilkan daftar ukuran dan stoknya
                        return collect($data)
                            ->map(function($item) {
                                $s = $item['size'] ?? '?';
                                $q = $item['stock'] ?? '0';
                                return "{$s}: {$q}";
                            })
                            ->implode(' | ');
                    }),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}