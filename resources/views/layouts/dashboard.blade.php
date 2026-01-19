<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">

  <title>{{ $title ?? 'AdminLTE 3 | Dashboard' }}</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="/js/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="/css/adminlte.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin') }}" class="brand-link">
      <img src="/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>
    <div class="sidebar">
       @include('layouts.menudashboard')
    </div>
  </aside>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <h1 class="m-0 text-dark">{{ $title ?? 'Dashboard' }}</h1>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        @yield('content')
      </div>
    </div>
  </div>

  <footer class="main-footer">
    <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong>
  </footer>
</div>

<script src="/js/jquery/jquery.min.js"></script>
<script src="/js/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    // Pastikan ID input di form Anda sesuai dengan nama-nama ini:
    // Harga Awal -> id="harga_awal"
    // Diskon Persen -> id="diskon_persen"
    // Diskon Nominal -> id="diskon_nominal"
    // Harga Akhir -> id="harga_akhir"

    $('#diskon_persen').on('input', function() {
        let hargaAwal = parseFloat($('#harga_awal').val()) || 0;
        let persen = parseFloat($(this).val()) || 0;

        // Hitung Nominal Diskon
        let nominalDiskon = (persen / 100) * hargaAwal;
        // Hitung Harga Akhir
        let hargaAkhir = hargaAwal - nominalDiskon;

        // Masukkan hasil ke dalam input
        $('#diskon_nominal').val(Math.round(nominalDiskon));
        $('#harga_akhir').val(Math.round(hargaAkhir));
    });

    // Tambahan: Jika Harga Awal diubah, update juga totalnya
    $('#harga_awal').on('input', function() {
        $('#diskon_persen').trigger('input');
    });
});
</script>

</body>
</html>
