<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{

public function destroy($id) 
{
    try {
        DB::beginTransaction();

        $product = Product::findOrFail($id);

        // 1. Hapus semua detail pesanan terkait produk ini
        // Karena ada foreign key, ini harus dilakukan lebih dulu
        $product->items()->delete(); 

        // 2. Baru hapus produk utamanya
        $product->delete();

        DB::commit();
        return back()->with('success', 'Produk dan riwayat terkait berhasil dihapus permanen.');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
    }
}

    public function index()
    {
        // Menampilkan produk yang memiliki size_options (stok tidak kosong)
        $products = Product::latest()->get();
        return view('welcome', compact('products'));
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function checkout(Request $request, Product $product)
    {
        $selectedSize = $request->query('size');

        if (!$selectedSize) {
            return redirect()->route('product.show', $product->id)->with('error', 'Silakan pilih ukuran dahulu.');
        }

        // Cari data stok spesifik untuk ukuran yang dipilih dari array JSON
        $sizeData = collect($product->size_options)->firstWhere('size', $selectedSize);
        $availableStock = $sizeData['stock'] ?? 0;

        if ($availableStock <= 0) {
            return redirect()->route('product.show', $product->id)->with('error', 'Maaf, stok untuk ukuran ini sudah habis.');
        }

        return view('products.checkout', compact('product', 'selectedSize', 'availableStock'));
    }

    public function storeOrder(Request $request, Product $product)
    {
        // Validasi input
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'selected_size' => 'required',
            'shipping_address' => 'required|string|min:10',
            'phone_number' => 'required|string',
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // 1. Cek & Update Stok di JSON size_options
            $sizeOptions = $product->size_options;
            $found = false;

            foreach ($sizeOptions as $key => $option) {
                if ($option['size'] === $request->selected_size) {
                    if ($option['stock'] < $request->quantity) {
                        throw new \Exception("Stok ukuran {$request->selected_size} tidak mencukupi.");
                    }
                    // Kurangi stok
                    $sizeOptions[$key]['stock'] -= $request->quantity;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                throw new \Exception("Ukuran tidak ditemukan.");
            }

            // Simpan perubahan stok ke database
            $product->update(['size_options' => $sizeOptions]);

            // 2. Proses Upload Bukti Pembayaran
            $path = null;
            if ($request->hasFile('payment_proof')) {
                $file = $request->file('payment_proof');
                $fileName = 'PAY_' . time() . '_' . Auth::id() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('payments', $fileName, 'public');
            }

            // 3. Simpan Header Pesanan (Order)
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_price' => $product->price * $request->quantity,
                'status' => 'pending',
                'shipping_address' => "No.WA: " . $request->phone_number . "\nAlamat: " . $request->shipping_address,
                'payment_proof' => $path,
            ]);

            // 4. Simpan Detail Item (OrderItem)
            $order->items()->create([
    'product_id' => $product->id,
    'quantity' => $request->quantity,
    'price' => $product->price,
    'size' => $request->selected_size, // Pastikan nama kolom ini 'size' bukan 'notes'
]);

            DB::commit();
            return redirect()->route('checkout.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }

    public function success(Order $order)
    {
        // Pastikan hanya pemilik order yang bisa melihat invoice
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('products.invoice', compact('order'));
    }
}