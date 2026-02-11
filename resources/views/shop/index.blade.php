<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ env('APP_NAME') }}</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">
</head>

<body class="layout-top-nav">
  <div class="wrapper">
    <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
      <div class="container">
        <a href="/" class="navbar-brand">
          <span class="brand-text font-weight-light">{{ env('APP_NAME') }}</span>
        </a>
        <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse order-3 w-100" id="navbarCollapse">
          <form id="shop-search-form" class="form-inline mx-auto" style="max-width:600px;">
            <div class="input-group w-100">
              <input id="shop-search-input" class="form-control" type="search" placeholder="Cari produk..." aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
              </div>
            </div>
          </form>
          <ul class="navbar-nav ml-auto align-items-center">
            @auth
            <li class="nav-item">
              <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
            </li>
            @else
            <li class="nav-item">
              <a href="{{ route('login.show') }}" class="btn btn-primary">Login</a>
            </li>
            @endauth
          </ul>
        </div>
      </div>
    </nav>
    <div class="content-wrapper">
      <div class="content">
        <div class="container">
          <div class="py-4 text-center">
            <h1 class="h3">Katalog Produk</h1>
            <p class="text-muted">Temukan produk terbaik dengan tampilan elegan</p>
          </div>
          <div class="row" id="product-grid">
            @foreach($products as $product)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
              <div class="card h-100">
                @if($product->photo)
                <img src="{{ asset('storage/'.$product->photo) }}" class="card-img-top" style="height:200px;object-fit:cover;">
                @else
                <div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                  <i class="fas fa-image text-muted" style="font-size:48px;"></i>
                </div>
                @endif
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title mb-1">{{ $product->nama_product }}</h5>
                  <p class="card-text text-success mb-2">Rp. {{ number_format($product->harga_jual) }}</p>
                  <div class="mb-3">
                    <span class="badge badge-info">Stok: {{ number_format($product->stok) }}</span>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
    <footer class="main-footer text-center">
      <strong>&copy; {{ date('Y') }} {{ env('APP_NAME') }}</strong>
    </footer>
  </div>
  <script src="{{ asset('adminlte') }}/plugins/jquery/jquery.min.js"></script>
  <script src="{{ asset('adminlte') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('adminlte') }}/dist/js/adminlte.min.js"></script>
  <script>
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    });

    function formatRupiah(n) {
      return 'Rp. ' + (n || 0).toLocaleString('id-ID');
    }

    $('#shop-search-form').on('submit', function(e) {
      e.preventDefault();
      const q = $('#shop-search-input').val();
        },
        function(items) {
          const grid = $('#product-grid');
          grid.empty();
          items.forEach(p => {
            const img = p.photo ? `<img src="/storage/${p.photo}" class="card-img-top" style="height:200px;object-fit:cover;">` :
              `<div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;"><i class="fas fa-image text-muted" style="font-size:48px;"></i></div>`;

            grid.append(
              `<div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
              <div class="card h-100">
                ${img}
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title mb-1">${p.nama_product}</h5>
                  <p class="card-text text-success mb-2">${formatRupiah(p.harga_jual)}</p>
                  <div class="mb-3"><span class="badge badge-info">Stok: ${p.stok}</span></div>
                </div>
              </div>
            </div>`
            );
          });
        });
  </script>
</body>

</html>