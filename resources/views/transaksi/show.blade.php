@extends('layouts.dashboard')
@section('content')

<div class="container-fluid">
  <div class="row">

    {{-- ITEM --}}
    <div class="col-md-8 mb-3">
      <div class="card">
        <div class="card-header"><b>Item</b></div>
        <div class="card-body table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($itemorder->cart->detail as $item)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->produk->kode_produk ?? '-' }}</td>
                <td>{{ $item->produk->nama_produk ?? '-' }}</td>
                <td class="text-right">{{ number_format($item->harga,0,',','.') }}</td>
                <td class="text-right">{{ $item->qty }}</td>
                <td class="text-right">{{ number_format($item->subtotal,0,',','.') }}</td>
              </tr>
              @endforeach
              <tr>
                <td colspan="5"><b>Total</b></td>
                <td class="text-right">
                  <b>{{ number_format($itemorder->cart->subtotal,0,',','.') }}</b>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="col-md-4">
      <div class="card">
        <div class="card-header"><b>Ringkasan</b></div>
        <div class="card-body">
          <table class="table">
            <tr>
              <td>Subtotal</td>
              <td class="text-right">{{ number_format($itemorder->cart->subtotal,0,',','.') }}</td>
            </tr>
            <tr>
              <td>Diskon</td>
              <td class="text-right">{{ number_format($itemorder->cart->diskon,0,',','.') }}</td>
            </tr>
            <tr>
              <td>Ongkir</td>
              <td class="text-right">{{ number_format($itemorder->cart->ongkir,0,',','.') }}</td>
            </tr>
            <tr>
              <td><b>Total</b></td>
              <td class="text-right">
                <b>{{ number_format($itemorder->cart->total,0,',','.') }}</b>
              </td>
            </tr>
            <tr>
              <td>Status Bayar</td>
              <td>{{ $itemorder->cart->status_pembayaran }}</td>
            </tr>
            <tr>
              <td>Status Kirim</td>
              <td>{{ $itemorder->cart->status_pengiriman }}</td>
            </tr>
          </table>
        </div>
        <div class="card-footer">
          <a href="{{ route('transaksi.index') }}" class="btn btn-danger btn-sm">Tutup</a>
        </div>
      </div>
    </div>

  </div>
</div>

@endsection
