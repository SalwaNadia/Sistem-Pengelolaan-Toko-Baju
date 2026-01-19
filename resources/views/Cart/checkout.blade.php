@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row">

        {{-- ================= LEFT ================= --}}
        <div class="col-md-8">

            {{-- ================= ITEM ================= --}}
            <div class="card mb-3">
                <div class="card-header">
                    <strong>Item</strong>
                </div>
                <div class="card-body">

                    @if($cart->detail->count() > 0)
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Produk</th>
                                    <th class="text-right">Diskon</th>
                                    <th class="text-right">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart->detail as $no => $detail)
                                    <tr>
                                        <td>{{ $no + 1 }}</td>
                                        <td>
                                            {{ $detail->produk->nama_produk }} <br>
                                            <small class="text-muted">{{ $detail->produk->kode_produk }}</small>
                                        </td>
                                        <td class="text-right">
                                            {{ number_format($detail->diskon, 0, ',', '.') }}
                                        </td>
                                        <td class="text-right">
                                            {{ number_format($detail->harga, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">{{ $detail->qty }}</td>
                                        <td class="text-right">
                                            {{ number_format($detail->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="alert alert-warning mb-0">
                            Item belum ada di keranjang
                        </div>
                    @endif

                </div>
            </div>

            {{-- ================= ALAMAT PENGIRIMAN ================= --}}
            <div class="card mb-3">
                <div class="card-header">
                    <strong>Alamat Pengiriman</strong>
                </div>
                <div class="card-body">

                    @if($alamatAktif)
                        <table class="table table-borderless mb-2">
                            <tr>
                                <th width="20%">Nama</th>
                                <td width="45%">
                                    {{ $alamatAktif->nama_penerima }}<br>
                                    {{ $alamatAktif->alamat }}<br>
                                    {{ $alamatAktif->kelurahan }}, {{ $alamatAktif->kecamatan }}<br>
                                    {{ $alamatAktif->kota }}, {{ $alamatAktif->provinsi }} - {{ $alamatAktif->kodepos }}
                                </td>
                                <th width="15%">No Tlp</th>
                                <td>{{ $alamatAktif->no_tlp }}</td>
                                <td width="20%">
                                    <a href="{{ route('alamatpengiriman.index') }}" class="btn btn-success btn-sm">
                                        Ubah Alamat
                                    </a>
                                </td>
                            </tr>
                        </table>
                    @else
                        <div class="alert alert-warning mb-2">
                            Belum ada alamat pengiriman
                        </div>
                    @endif

                    <a href="{{ route('alamatpengiriman.index') }}" class="btn btn-primary btn-sm">
                        Tambah Alamat
                    </a>

                </div>
            </div>

        </div>
        {{-- ================= END LEFT ================= --}}

        {{-- ================= RIGHT ================= --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <strong>Ringkasan</strong>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <td>No Invoice</td>
                            <td class="text-right">{{ $cart->no_invoice }}</td>
                        </tr>
                        <tr>
                            <td>Subtotal</td>
                            <td class="text-right">{{ number_format($cart->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Diskon</td>
                            <td class="text-right">{{ number_format($cart->diskon, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Total</strong></td>
                            <td class="text-right font-weight-bold">{{ number_format($cart->total, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>

                <div class="card-footer">
                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf
                        <button class="btn btn-danger btn-block" {{ $cart->detail->count() == 0 ? 'disabled' : '' }}>
                            Buat Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        {{-- ================= END RIGHT ================= --}}

    </div>
</div>
@endsection
