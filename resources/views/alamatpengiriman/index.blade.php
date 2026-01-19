@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row">

        {{-- ================= LEFT ================= --}}
        <div class="col-md-8">

            {{-- ================= ALERT ================= --}}
            @if(count($errors) > 0)
                @foreach($errors->all() as $error)
                    <div class="alert alert-warning">{{ $error }}</div>
                @endforeach
            @endif

            @if ($message = Session::get('error'))
                <div class="alert alert-warning">
                    <p>{{ $message }}</p>
                </div>
            @endif

            @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    <p>{{ $message }}</p>
                </div>
            @endif

            {{-- ================= TABLE ALAMAT ================= --}}
            <div class="card mb-3">
                <div class="card-header">
                    <strong>Alamat Pengiriman</strong>
                </div>
                <div class="card-body">
                    @if($itemalamatpengiriman->count() > 0)
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Penerima</th>
                                    <th>Alamat</th>
                                    <th>No Tlp</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($itemalamatpengiriman as $alamat)
                                    <tr>
                                        <td>{{ $alamat->nama_penerima }}</td>
                                        <td>
                                            {{ $alamat->alamat }}<br>
                                            {{ $alamat->kelurahan }}, {{ $alamat->kecamatan }}<br>
                                            {{ $alamat->kota }}, {{ $alamat->provinsi }} - {{ $alamat->kodepos }}
                                        </td>
                                        <td>{{ $alamat->no_tlp }}</td>
                                        <td>
                                            @if($alamat->status !== 'aktif')
                                                <form action="{{ route('alamatpengiriman.setutama', $alamat->id) }}" method="post" style="display:inline-block">
                                                    @csrf
                                                    @method('patch')
                                                    <button class="btn btn-primary btn-sm">Set Utama</button>
                                                </form>
                                            @else
                                                <span class="badge badge-success">Utama</span>
                                            @endif

                                            @if($alamat->status !== 'aktif')
                                                <form action="{{ route('alamatpengiriman.destroy', $alamat->id) }}" method="post" style="display:inline-block">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="alert alert-warning mb-0">
                            Belum ada alamat pengiriman
                        </div>
                    @endif
                </div>
            </div>

            {{-- ================= FORM TAMBAH ALAMAT ================= --}}
            <div class="card">
                <div class="card-header">
                    <strong>Form Alamat Pengiriman</strong>
                </div>
                <div class="card-body">
                    <form action="{{ route('alamatpengiriman.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label>Nama Penerima</label>
                                <input type="text" name="nama_penerima" class="form-control" placeholder="Nama Penerima">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label>Kota</label>
                                <input type="text" name="kota" class="form-control" placeholder="Kota">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label>Alamat</label>
                                <input type="text" name="alamat" class="form-control" placeholder="Alamat Lengkap">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label>Kecamatan</label>
                                <input type="text" name="kecamatan" class="form-control" placeholder="Kecamatan">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label>No Tlp</label>
                                <input type="text" name="no_tlp" class="form-control" placeholder="No Tlp">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label>Kelurahan</label>
                                <input type="text" name="kelurahan" class="form-control" placeholder="Kelurahan">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label>Provinsi</label>
                                <input type="text" name="provinsi" class="form-control" placeholder="Provinsi">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label>Kodepos</label>
                                <input type="text" name="kodepos" class="form-control" placeholder="Kodepos">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success">Simpan</button>
                    </form>
                </div>
            </div>

        </div>
        {{-- ================= END LEFT ================= --}}

    </div>
</div>
@endsection
