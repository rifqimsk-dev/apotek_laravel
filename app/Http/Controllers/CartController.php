<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Penjualan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $title = 'Transaksi';
        $cart = session()->get('cart', []);
        $list_obat = Obat::all();
        return view('cart.index', compact('cart','list_obat','title'));
    }

    // public function add(Request $request)
    // {
    //     $request->validate([
    //         'id_obat' => 'required',
    //         'jenis_harga' => 'required',
    //         'qty' => 'required|numeric|min:1'
    //     ]);

    //     $obat = Obat::findOrFail($request->id_obat);

    //     // Ambil cart
    //     $cart = session()->get('cart', []);

    //     // Tentukan harga
    //     $harga = $request->jenis_harga === 'eceran'
    //         ? $obat->harga_eceran
    //         : $obat->harga_medis;

    //     // Jika sudah ada, tambah qty
    //     if (isset($cart[$obat->id_obat])) {
    //         $cart[$obat->id_obat]['qty'] += $request->qty;
    //     } else {
    //         // Tambahkan item baru
    //         $cart[$obat->id_obat] = [
    //             "id" => $obat->id_obat,
    //             "nama" => $obat->nama,
    //             "harga" => $harga,
    //             "qty" => $request->qty
    //         ];
    //     }

    //     session()->put('cart', $cart);
    //     return back()->with('success', 'Berhasil ditambahkan');
    // }

    public function add(Request $req)
    {
        $cart = session()->get('cart', []);

        $id = $req->id_obat;
        $qty = $req->qty;
        $jenis = $req->jenis_harga;

        $obat = Obat::find($id);

        if (!$obat) {
            return response()->json(['status' => 'error', 'message' => 'Obat tidak ditemukan']);
        }

        if (!isset($cart[$id])) {
            $cart[$id] = [
                'id' => $id,
                'nama' => $obat->nama,
                'harga' => $jenis == 'Eceran' ? $obat->harga_eceran : $obat->harga_medis,
                'qty' => $qty
            ];
        } else {
            $cart[$id]['qty'] += $qty;
        }

        session()->put('cart', $cart);

        return response()->json([
            'status' => 'success',
            'message' => 'Item ditambahkan ke keranjang',
            'cart' => $cart
        ]);
    }


    // public function update(Request $request, $id)
    // {
    //     $cart = session()->get('cart', []);
    //     if (isset($cart[$id])) {
    //         $request->validate([
    //             'qty' => 'required|numeric|min:1'
    //         ]);

    //         $cart[$id]['qty'] = $request->qty;
    //         session()->put('cart', $cart);
    //     }

    //     return back()->with('success', 'Berhasil diupdate');
    // }
    public function update(Request $req)
    {
        $cart = session()->get('cart', []);
        $id = $req->id;
        $qty = $req->qty;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = $qty;
        }

        session()->put('cart', $cart);

        return response()->json([
            'status' => 'success',
            'cart' => $cart
        ]);
    }

    public function delete(Request $req)
    {
        $cart = session()->get('cart', []);
        $id = $req->id;

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return response()->json(['status' => 'success']);
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Berhasil dihapus');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Berhasil dikosongkan');
    }

    public function checkout()
    {
        $cart = session('cart', []);

        if (!$cart) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong!');
        }

        $title = "Checkout";
        return view('cart.checkout', compact('cart', 'title'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'customer' => 'required'
        ]);

        $cart = session('cart', []);

        if (!$cart) {
            return back()->with('error', 'Keranjang kosong!');
        }

        // Hitung total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        // Simpan transaksi utama
        $transaksi = Penjualan::create([
            'no_transaksi' => 'TRX-' . time(),
            'customer' => $request->customer,
            'total' => $total,
            'tunai' => $total
        ]);

        // Simpan detail
        foreach ($cart as $item) {
            Transaksi::create([
                'id_penjualan' => $transaksi->id_penjualan,
                'id_obat' => $item['id'],
                'jumlah' => $item['qty'],
                'harga_akhir' => $item['harga'],
                'sub_total' => $item['harga'] * $item['qty']
            ]);
        }

        // Hapus cart
        session()->forget('cart');

        return redirect()->route('checkout.success', $transaksi->id_penjualan);
    }

    public function checkoutSuccess($id)
    {
        $penjualan = Penjualan::with('transaksi.obat')->findOrFail($id);
        $title = "Checkout Berhasil";

        return view('cart.success', compact('penjualan','title'));
    }


}
