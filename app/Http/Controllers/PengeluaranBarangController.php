<?php

namespace App\Http\Controllers;

use App\Models\ItemPengeluaranBarang;
use App\Models\PengeluaranBarang;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengeluaranBarangController extends Controller
{
    public function index()
    {
        return view('pengeluaran-barang.index');
    }

    public function store(Request $request)
    {
        if (empty($request->produk)) {
            toast()->error('Pilih Produk Terlebih dahulu');
            return redirect()->back();
        }

        $request->validate([
            'produk' => 'required',
            'bayar' => 'required|numeric|min:1',
        ], [
            'produk.required' => 'Produk Harus Dipilih',
            'bayar.required' => 'Jumlah Bayar Harus Diisi',
            'bayar.numeric' => 'Bayar Harus Berupa Angka',
            'bayar.min' => 'Jumlah Bayar Harus Lebih Besar dari 0',
        ]);

        $produk = collect($request->produk);
        $bayar = $request->bayar;
        $total = $produk->sum('sub_total');
        $kembalian = intval($bayar) - intval($total);

        if ($bayar < $total) {
            toast()->error('Pembayaran Kurang');
            return redirect()->back()->withInput([
                'produk' => $produk,
                'bayar' => $bayar,
                'total' => $total,
                'kembalian' => $kembalian,
            ]);
        }


        $data = PengeluaranBarang::create([
            'nomor_pengeluaran' => PengeluaranBarang::nomorPengeluaran(),
            'nama_petugas' => Auth::user()->name,
            'total_harga' => $total,
            'bayar' => $bayar,
            'kembalian' => $kembalian,
        ]);

        foreach ($produk as $item) {
            ItemPengeluaranBarang::create([
                'nomor_pengeluaran' => $data->nomor_pengeluaran,
                'nama_produk' => $item['nama_produk'],
                'qty' => $item['qty'],
                'harga' => $item['harga_jual'],
                'sub_total' => $item['sub_total'],
            ]);

            Product::where('id', $item['id'])->decrement('stok', $item['qty']);
        }

        toast()->success('Transaksi Tersimpan');
        return redirect()->route('pengeluaran-barang.index');
    }

    public function laporan()
    {
        $data = PengeluaranBarang::orderBy('created_at', 'desc')->get()->map(function ($item) {
            $item->tanggal_transaksi = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l,d F Y');
            return $item;
        });
        return view('pengeluaran-barang.laporan', compact('data'));
    }

    public function detailLaporan(String $nomorPengeluaran)
    {
        $data = PengeluaranBarang::with('items')->where('nomor_pengeluaran', $nomorPengeluaran)->first();
        $data->total_harga = $data->items->sum('sub_total');
        $data->tanggal_transaksi = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l,d F Y');
        return view('pengeluaran-barang.detail', compact('data'));
    }
}
