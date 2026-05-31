<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use App\Models\Orders;
use App\Models\Order_items;
use App\Models\Products;
use App\Models\Suppliers;
use Illuminate\Support\Facades\DB;

class LandingPageController extends Controller
{
    public function index()
    {
        $categories = Products::select('category_id')
            ->distinct()
            ->with('categories')
            ->get();

        $unitTefas = \App\Models\Unit_tefa::all();

        $totalOrders   = Orders::count();
        $totalBuyers   = Orders::distinct('nama_pembeli')->count('nama_pembeli');
        $totalProducts = Products::count();
        $totalSuppliers = Suppliers::count();

        $bestProducts = Products::select(
            'products.*',
            DB::raw('SUM(distributions.qty) as total_terjual')
        )
            ->leftJoin('distributions', 'products.id', '=', 'distributions.product_id')
            ->groupBy(
                'products.id',
                'products.unit_tefa_id',
                'products.category_id',
                'products.nama_produk',
                'products.deskripsi',
                'products.harga',
                'products.stok',
                'products.foto',
                'products.status',
                'products.created_at',
                'products.updated_at'
            )
            ->orderByDesc('total_terjual')
            ->take(6)
            ->get();

        return view('tefa.index', compact(
            'categories',
            'bestProducts',
            'totalOrders',
            'totalBuyers',
            'totalProducts',
            'totalSuppliers',
            'unitTefas'
        ));
    }

    public function product()
    {
        $unit = request('unit');

        $products = Products::query()
            ->when($unit, fn($q) => $q->where('unit_tefa_id', $unit))
            ->get();

        $unitTefas = \App\Models\Unit_tefa::all();

        return view('tefa.product', compact('products', 'unitTefas'));
    }

    public function about()
    {
        return view('tefa.about');
    }

    public function contact()
    {
        return view('tefa.contact');
    }

    public function addToCart($id)
    {
        $product = Products::findOrFail($id);

        // Cek apakah cart sudah ada produk dari unit tefa lain
        $cartItems = Cart::with('product')
            ->where('session_id', session()->getId())
            ->get();

        if ($cartItems->isNotEmpty()) {
            $unitTefaDiCart = $cartItems->first()->product->unit_tefa_id;

            if ($unitTefaDiCart !== $product->unit_tefa_id) {
                return back()->with(
                    'error',
                    '❌ Tidak bisa mencampur produk dari unit tefa yang berbeda dalam 1 order. Silakan checkout terlebih dahulu.'
                );
            }
        }

        // Kalau produk sudah ada di cart, tambah qty
        $cart = Cart::where('session_id', session()->getId())
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {
            $cart->increment('qty');
        } else {
            Cart::create([
                'session_id' => session()->getId(),
                'product_id' => $product->id,
                'qty'        => 1,
            ]);
        }

        return back()->with('success', '✅ Produk berhasil ditambahkan ke cart!');
    }

    public function checkout()
    {
        $cart = Cart::with('product')
            ->where('session_id', session()->getId())
            ->get();

        $total = $cart->sum(fn($item) => $item->qty * $item->product->harga);

        return view('tefa.checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pembeli'   => 'required',
            'no_hp'          => 'required',
            'alamat'         => 'required',
            'payment_method' => 'required',
        ]);

        $cart = Cart::with('product')
            ->where('session_id', session()->getId())
            ->get();

        if ($cart->isEmpty()) {
            return back()->with('error', 'Cart kosong');
        }

        $total      = $cart->sum(fn($item) => $item->qty * $item->product->harga);
        $unitTefaId = $cart->first()?->product?->unit_tefa_id;
        $invoice    = 'INV-' . date('YmdHis') . rand(100, 999);

        DB::beginTransaction();

        try {
            // 1. Buat order — unit_tefa_id tersimpan agar dashboard & laporan akurat
            $order = Orders::create([
                'unit_tefa_id'   => $unitTefaId,
                'invoice'        => $invoice,
                'nama_pembeli'   => $request->nama_pembeli,
                'no_hp'          => $request->no_hp,
                'alamat'         => $request->alamat,
                'total'          => $total,
                'payment_method' => $request->payment_method,
                'status'         => 'pending',
            ]);

            // 2. Simpan detail produk ke order_items
            foreach ($cart as $item) {
                Order_items::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'qty'        => $item->qty,
                    'harga'      => $item->product->harga,
                    'subtotal'   => $item->qty * $item->product->harga,
                    'catatan'    => $item->catatan,
                ]);

                // 3. Kurangi stok produk
                $item->product->decrement('stok', $item->qty);
            }

            // 4. Kosongkan cart
            Cart::where('session_id', session()->getId())->delete();

            DB::commit();

            return redirect()->route('checkout.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Checkout gagal: ' . $e->getMessage());
        }
    }

    public function success($id)
    {
        // ✅ FIX: load relasi product agar order-success.blade.php bisa akses $item->product
        $order = Orders::with('orderItems.product')->findOrFail($id);

        return view('tefa.order-success', compact('order'));
    }

    public function create($orderId)
    {
        $order = Orders::findOrFail($orderId);

        return view('tefa.payment', compact('order'));
    }
}