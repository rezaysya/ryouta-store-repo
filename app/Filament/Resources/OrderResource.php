<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Transaksi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Informasi Utama')
                            ->schema([
                                TextInput::make('order_number')
                                    ->default('ORD-' . strtoupper(uniqid()))
                                    ->disabled()
                                    ->dehydrated()
                                    ->required(),
                                Select::make('user_id')
                                    ->relationship('user', 'name')
                                    ->searchable()
                                    ->required(),
                                Select::make('status')
                                    ->options([
                                        'pending' => 'Menunggu Pembayaran',
                                        'success' => 'Lunas (Proses)',
                                        'shipped' => 'Dikirim',
                                        'failed' => 'Dibatalkan',
                                    ])->required()->native(false),
                            ])->columns(2),

                        Forms\Components\Section::make('Item Pesanan')
                            ->schema([
                                Repeater::make('items')
                                    ->relationship()
                                    ->schema([
                                        Select::make('product_id')
                                            ->label('Produk')
                                            ->options(Product::query()->pluck('name', 'id'))
                                            ->required()
                                            ->reactive()
                                            ->afterStateUpdated(function ($state, Set $set) {
                                                $product = Product::find($state);
                                                $set('price', $product?->price ?? 0);
                                            })
                                            ->columnSpan(2),
                                        
                                        TextInput::make('quantity')
                                            ->label('Jumlah')
                                            ->numeric()
                                            ->default(1)
                                            ->required()
                                            ->live() // Memicu update saat angka berubah
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotalPrice($get, $set)),
                                        
                                        TextInput::make('price')
                                            ->label('Harga Satuan')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->required()
                                            ->live() // Memicu update saat harga berubah
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotalPrice($get, $set)),
                                    ])
                                    ->columns(4)
                                    ->reorderable(false)
                                    ->addActionLabel('Tambah Produk')
                                    // Menghitung ulang jika ada item yang dihapus dari repeater
                                    ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotalPrice($get, $set)),
                            ]),
                    ])->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Pengiriman & Pembayaran')
                            ->schema([
                                Forms\Components\Textarea::make('shipping_address')
                                    ->label('Alamat Pengiriman')
                                    ->required(),
                                Forms\Components\FileUpload::make('payment_proof')
                                    ->label('Bukti Transfer')
                                    ->directory('payments')
                                    ->visibility('public')
                                    ->image(),
                                TextInput::make('total_price')
                                    ->label('Total Harga Keseluruhan')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->readOnly() // Agar admin tidak asal ubah total harga
                                    ->helperText('Dihitung otomatis dari item di atas'),
                            ]),
                    ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    /**
     * Fungsi Helper untuk menghitung total harga secara real-time
     */
    public static function updateTotalPrice(Get $get, Set $set): void
    {
        $selectedProducts = collect($get('items'))->filter(fn($item) => !empty($item['quantity']) && !empty($item['price']));
        
        $totalPrice = $selectedProducts->reduce(function ($total, $item) {
            return $total + ($item['quantity'] * $item['price']);
        }, 0);

        $set('total_price', $totalPrice);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('ID Pesanan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Pelanggan'),
                Tables\Columns\TextColumn::make('total_price')
                    ->money('IDR')
                    ->label('Total'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'success' => 'success',
                        'shipped' => 'info',
                        'failed' => 'danger',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Pesan')
                    ->dateTime(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}