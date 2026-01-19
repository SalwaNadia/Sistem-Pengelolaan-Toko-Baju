@extends('layouts.dashboard')
@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col col-lg-8 col-md-8 mb-2">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Item</h3>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Kode</th>
                  <th>Nama</th>
                  <th>Harga</th>
                  <th>Qty</th>
                  <th>Subtotal</th>
                </tr>
              </thead>
              <tbody>
                @foreach($itemorder->cart->detail as $detail)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $detail->produk->kode_produk ?? '-' }}</td>
                  <td>{{ $detail->produk->nama_produk ?? '-' }}</td>
                  <td class="text-right">{{ number_format($detail->harga, 0, ',', '.') }}</td>
                  <td class="text-right">{{ $detail->qty }}</td>
                  <td class="text-right">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr>
                  <td colspan="5"><b>Subtotal</b></td>
                  <td class="text-right">
                    <b>{{ number_format($itemorder->cart->subtotal, 0, ',', '.') }}</b>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="card-footer">
          <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-danger">Tutup</a>
        </div>
      </div>
    </div>
    <div class="col col-lg-4 col-md-4">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Ringkasan</h3>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            @if ($errors->any())
            <div class="alert alert-danger">
              <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
            @endif

            @if (session('error'))
            <div class="alert alert-danger">
              {{ session('error') }}
            </div>
            @endif

            @if (session('success'))
            <div class="alert alert-success">
              {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('transaksi.update', $itemorder->id) }}" method="POST" id="updateForm">
              @csrf
              @method('PUT')
              <table class="table">
                <tbody>
                  <tr>
                    <td>Invoice</td>
                    <td>
                      <input type="text" class="form-control" 
                             value="{{ $itemorder->cart->no_invoice }}" readonly>
                    </td>
                  </tr>
                  <tr>
                    <td>Subtotal</td>
                    <td>
                      <input type="text" id="subtotal" class="form-control" 
                             value="{{ number_format($itemorder->cart->subtotal, 0, ',', '.') }}" readonly>
                    </td>
                  </tr>
                  <tr>
                    <td>Diskon</td>
                    <td>
                      <input type="number" name="diskon" id="diskon" class="form-control" 
                             value="{{ old('diskon', $itemorder->cart->diskon) }}" min="0">
                      @error('diskon')
                      <small class="text-danger">{{ $message }}</small>
                      @enderror
                    </td>
                  </tr>
                  <tr>
                    <td>Ongkir</td>
                    <td>
                      <input type="number" name="ongkir" id="ongkir" class="form-control" 
                             value="{{ old('ongkir', $itemorder->cart->ongkir) }}" min="0">
                      @error('ongkir')
                      <small class="text-danger">{{ $message }}</small>
                      @enderror
                    </td>
                  </tr>
                  <tr>
                    <td>Total</td>
                    <td>
                      <input type="text" id="total" class="form-control" 
                             value="{{ number_format($itemorder->cart->total, 0, ',', '.') }}" readonly>
                      <input type="hidden" name="total" id="total_hidden" value="{{ $itemorder->cart->total }}">
                    </td>
                  </tr>
                  <tr>
                    <td>Ekspedisi</td>
                    <td>
                      <input type="text" name="ekspedisi" class="form-control" 
                             value="{{ old('ekspedisi', $itemorder->cart->ekspedisi) }}">
                      @error('ekspedisi')
                      <small class="text-danger">{{ $message }}</small>
                      @enderror
                    </td>
                  </tr>
                  <tr>
                    <td>No. Resi</td>
                    <td>
                      <input type="text" name="no_resi" class="form-control" 
                             value="{{ old('no_resi', $itemorder->cart->no_resi) }}">
                      @error('no_resi')
                      <small class="text-danger">{{ $message }}</small>
                      @enderror
                    </td>
                  </tr>
                  <tr>
                    <td>Status Pembayaran</td>
                    <td>
                      <select name="status_pembayaran" class="form-control">
                        <option value="belum" {{ old('status_pembayaran', $itemorder->cart->status_pembayaran) == 'belum' ? 'selected' : '' }}>
                          Belum Dibayar
                        </option>
                        <option value="dibayar" {{ old('status_pembayaran', $itemorder->cart->status_pembayaran) == 'dibayar' ? 'selected' : '' }}>
                          Sudah Dibayar
                        </option>
                        <option value="diterima" {{ old('status_pembayaran', $itemorder->cart->status_pembayaran) == 'diterima' ? 'selected' : '' }}>
                          Diterima
                        </option>
                      </select>
                      @error('status_pembayaran')
                      <small class="text-danger">{{ $message }}</small>
                      @enderror
                    </td>
                  </tr>
                  <tr>
                    <td>Status Pengiriman</td>
                    <td>
                      <select name="status_pengiriman" class="form-control">
                        <option value="belum" {{ old('status_pengiriman', $itemorder->cart->status_pengiriman) == 'belum' ? 'selected' : '' }}>
                          Belum
                        </option>
                        <option value="dikirim" {{ old('status_pengiriman', $itemorder->cart->status_pengiriman) == 'dikirim' ? 'selected' : '' }}>
                          Dikirim
                        </option>
                        <option value="diterima" {{ old('status_pengiriman', $itemorder->cart->status_pengiriman) == 'diterima' ? 'selected' : '' }}>
                          Diterima
                        </option>
                      </select>
                      @error('status_pengiriman')
                      <small class="text-danger">{{ $message }}</small>
                      @enderror
                    </td>
                  </tr>
                  <tr>
                    <td></td>
                    <td>
                      <button type="submit" class="btn btn-primary" id="submitBtn">Update</button>
                      <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
                    </td>
                  </tr>
                </tbody>
              </table>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Format angka dari string "1.000.000" menjadi 1000000
  function parseNumber(str) {
    return parseInt(str.replace(/\./g, ''), 10) || 0;
  }

  // Format angka ke format Rupiah
  function formatRupiah(angka) {
    return angka.toLocaleString('id-ID');
  }

  // Ambil nilai subtotal
  const subtotalInput = document.getElementById('subtotal');
  const diskonInput = document.getElementById('diskon');
  const ongkirInput = document.getElementById('ongkir');
  const totalInput = document.getElementById('total');
  const totalHidden = document.getElementById('total_hidden');
  
  const subtotal = parseNumber(subtotalInput.value);
  
  // Fungsi untuk menghitung total
  function calculateTotal() {
    const diskon = parseFloat(diskonInput.value) || 0;
    const ongkir = parseFloat(ongkirInput.value) || 0;
    const total = subtotal - diskon + ongkir;
    
    // Update tampilan
    totalInput.value = formatRupiah(total);
    totalHidden.value = total;
  }
  
  // Hitung saat input berubah
  diskonInput.addEventListener('input', calculateTotal);
  ongkirInput.addEventListener('input', calculateTotal);
  
  // Hitung ulang saat halaman dimuat
  calculateTotal();
  
  // Debug form submission
  const form = document.getElementById('updateForm');
  if (form) {
    form.addEventListener('submit', function(e) {
      console.log('Form submitted');
      console.log('CSRF Token:', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
      console.log('Data to submit:', {
        diskon: diskonInput.value,
        ongkir: ongkirInput.value,
        status_pembayaran: document.querySelector('[name="status_pembayaran"]').value,
        status_pengiriman: document.querySelector('[name="status_pengiriman"]').value,
        no_resi: document.querySelector('[name="no_resi"]').value,
        ekspedisi: document.querySelector('[name="ekspedisi"]').value,
        total: totalHidden.value
      });
    });
  }
});
</script>
@endsection