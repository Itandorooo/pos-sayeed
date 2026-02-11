@extends('layouts.app')
@section('content_title', 'Laporan Pengeluaran Barang')
@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Laporan Pengeluaran Barang {{ $data->getPengeluaranNumber() }}</h4>
    </div>
    <div class="card-body">
        <p class="m-0">Tanggal Transaksi : <strong>{{ $data->tanggal_transaksi }}</strong></p>
        <p class="m-0">Nama Petugas : <strong>{{ $data->nama_petugas }}</strong></p>
        <p class="m-0">Total Harga : <strong>Rp. {{ number_format($data->total_harga) }}</strong></p>
        <p class="m-0">Jumlah Bayar : <strong>Rp. {{ number_format($data->bayar) }}</strong></p>
        <p class="m-0">Kembalian : <strong>Rp. {{ number_format($data->kembalian) }}</strong></p>
        <table class="table table-sm table-bordered" id="example2 mt-3">
            <thead>
                <tr>
                    <th class="text-center" style="width: 20px;">No</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Sub Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data->items as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>{{ number_format($item->qty) }} <small>pcs</small></td>
                    <td>Rp. {{ number_format($item->harga) }}</td>
                    <td>Rp. {{ number_format($item->sub_total) }}</td>
                </tr>
                @endforeach
                <td colspan="4" class="text-right text-bold">
                    Total Harga
                </td>
                <td class="text-bold">
                    Rp. {{ number_format($data->total_harga) }}
                </td>
            </tbody>
        </table>
    </div>
</div>
@endsection