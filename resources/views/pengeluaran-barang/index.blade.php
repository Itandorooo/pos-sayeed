@extends('layouts.app')
@section('content_title', 'Pengeluaran Barang / Transaksi')
@section('content')
<div class="card">
    <x-alert :errors="$errors" />
    <form action="{{ route('pengeluaran-barang.store') }}" method="post" id="form-pengeluaran-barang">
        @csrf
        <div id="data-hidden"></div>
        <div>
            <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                <h4 class="h5">Pengeluaran Barang</h4>
            </div>
        </div>
        <div class="card-body">
            <div class="d-flex">
                <div class="w-100">
                    <label for="">Produk</label>
                    <select name="select2" id="select2" class="form-control"></select>
                </div>
                <div>
                    <label for="">Stok Tersedia</label>
                    <input type="number" id="current_stok" class="form-control mx-1" style="width: 100px" readonly>
                </div>
                <div>
                    <label for="">Harga</label>
                    <input type="number" id="harga_jual" class="form-control mx-1" style="width: 100px" readonly>
                </div>
                <div>
                    <label for="">Qty</label>
                    <input type="number" id="qty" class="form-control mx-1" style="width: 100px" min="1">
                </div>
                <div style="padding: 32px;">
                    <button type="button" class="btn btn-dark" id="btn-add">Tambahkan</button>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-9">
                <div class="card">
                    <div class="card-body">
                        <table class="table table-sm" id="table-produk">
                            <thead>
                                <tr>
                                    <th>Nama Product</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Sub Total</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="card">
                    <div class="card-body">
                        <div>
                            <label for="">Total Harga</label>
                            <input type="number" id="total" class="form-control" readonly>
                        </div>
                        <div>
                            <label for="">Jumlah Bayar</label>
                            <input type="number" id="bayar" name="bayar" class="form-control" min="1">
                        </div>
                        <div>
                            <label for="">kembalian</label>
                            <input type="number" id="kembalian" class="form-control" readonly>
                        </div>
                        <div>
                            <button class="btn btn-dark w-100 mt-3" id="btn-save">Simpan Transaksi</button>
                        </div>
                    </div>
                </div>
            </div>
    </form>
</div>
@endsection
@push('script')
<script>
    $(document).ready(function() {
        let selectedProduk = {};

        function hitungTotal() {
            let total = 0;

            $('#table-produk tbody tr').each(function() {
                const subTotal = parseInt($(this).find("td:eq(3)").text()) || 0;
                total += subTotal;
            });

            $("#total").val(total);
        }

        $('#select2').select2({
            theme: 'bootstrap',
            placeholder: 'Cari Produk...',
            ajax: {
                url: "{{ route('get-data.produk') }}",
                dataType: 'json',
                delay: 250,
                data: (params) => {
                    return {
                        search: params.term
                    }
                },
                processResults: (data) => {
                    data.forEach(item => {
                        selectedProduk[item.id] = item;
                    })

                    return {
                        results: data.map((item) => {
                            return {
                                id: item.id,
                                text: item.nama_product
                            }
                        })
                    }
                },
                cache: true
            },
            minimumInputLength: 1
        })

        $("#select2").on("change", function(e) {
            let id = $(this).val();

            $.ajax({
                type: "GET",
                url: "{{ route('get-data.cek-stok') }}",
                data: {
                    id: id
                },
                dataType: "json",
                success: function(response) {
                    $("#current_stok").val(response);
                }
            });
            $.ajax({
                type: "GET",
                url: "{{ route('get-data.cek-harga') }}",
                data: {
                    id: id
                },
                dataType: "json",
                success: function(response) {
                    $("#harga_jual").val(response);
                }
            });
        });

        $("#btn-add").on("click", function() {
            const selectedId = $("#select2").val();
            const qty = parseInt($("#qty").val());
            const currentStok = parseInt($("#current_stok").val());
            const hargaJual = parseInt($("#harga_jual").val());
            const subTotal = parseInt(qty * hargaJual);
            const item = selectedProduk[selectedId];

            if (!selectedId || !qty) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Harap pilih produk dan tentukan jumlah nya',
                    showConfirmButton: false,
                    timer: 3000
                });
                return;
            }

            if (qty > currentStok) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Jumlah barang tidak tersedia',
                    showConfirmButton: false,
                    timer: 3000
                });
                return;
            }

            let exist = false;
            $('#table-produk tbody tr').each(function() {
                const rowProduk = $(this).find("td:first").text();

                if (rowProduk === item.nama_product) {
                    let currentQty = parseInt($(this).find("td:eq(1)").text());
                    let newQty = currentQty + qty;

                    $(this).find("td:eq(1)").text(newQty);
                    exist = true;
                    return false;
                }
            })

            if (!exist) {
                const row = `
                    <tr data-id="${item.id}">
                        <td>${item.nama_product}</td>
                        <td>${qty}</td>
                        <td>${hargaJual}</td>
                        <td>${subTotal}</td>
                        <td>
                            <button class="btn btn-danger btn-sm btn-remove">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $("#table-produk tbody").append(row);
            }

            $("#select2").val(null).trigger("change");
            $("#qty").val(null);
            $("#current_stok").val(null);
            $("#harga_jual").val(null);
            hitungTotal();

        });

        $("#table-produk").on("click", ".btn-remove", function() {
            $(this).closest("tr").remove();
            hitungTotal();
        });

        $("#form-pengeluaran-barang").on("submit", function() {
            $("#data-hidden").html("");

            $("#table-produk tbody tr").each(function(index, row) {
                const namaProduk = $(row).find("td:eq(0)").text();
                const qty = $(row).find("td:eq(1)").text();
                const produkId = $(row).data("id");
                const hargaJual = $(row).find("td:eq(2)").text();
                const subTotal = $(row).find("td:eq(3)").text();

                const inputNama = `<input type="hidden" name="produk[${index}][nama_produk]" value="${namaProduk}">`;
                const inputQty = `<input type="hidden" name="produk[${index}][qty]" value="${qty}">`;
                const inputId = `<input type="hidden" name="produk[${index}][id]" value="${produkId}">`;
                const inputHargaJual = `<input type="hidden" name="produk[${index}][harga_jual]" value="${hargaJual}">`;
                const inputSubTotal = `<input type="hidden" name="produk[${index}][sub_total]" value="${subTotal}">`;

                $("#data-hidden").append(inputId).append(inputNama).append(inputQty).append(inputHargaJual).append(inputSubTotal);
            });
        });
    });

    $("#bayar").on("input", function() {
        const total = parseInt($("#total").val()) || 0;
        const bayar = parseInt($(this).val()) || 0;
        const kembalian = bayar - total;

        $("#kembalian").val(kembalian);
    });
</script>
@endpush