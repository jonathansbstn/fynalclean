@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="page-head">
    <div>
        <h1>Pengaturan</h1>
        <div class="desc">Kelola data toko dan pilihan aplikasi.</div>
    </div>
</div>

<div class="card">
    <div class="card-h"><h2>Data Toko</h2></div>
    <div class="card-body">
        <form method="POST" action="{{ route('settings.store') }}">
            @csrf
            <div class="field"><label>Nama Toko / Usaha</label><input name="shop_name" required value="{{ $settings['shop_name'] }}"></div>
            <div class="row2">
                <div class="field"><label>Mata Uang / Simbol</label><input name="currency" required value="{{ $settings['currency'] }}"></div>
                <div class="field"><label>Pajak (%)</label><input name="tax_rate" type="number" min="0" value="{{ $settings['tax_rate'] }}"></div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-h"><h2>Data Aplikasi</h2></div>
    <div class="card-body">
        <div class="summary-row"><span>Layanan di katalog</span><span>{{ $counts['services'] }}</span></div>
        <div class="summary-row"><span>Pelanggan tersimpan</span><span>{{ $counts['customers'] }}</span></div>
        <div class="summary-row"><span>Total transaksi</span><span>{{ $counts['transactions'] }}</span></div>
        <div class="summary-row"><span>Catatan pengeluaran</span><span>{{ $counts['expenses'] }}</span></div>
        <a href="{{ route('settings.export') }}" class="btn btn-danger" style="margin-top:16px">⬇ Unduh Data (JSON)</a>
        <form method="POST" action="{{ route('settings.reset') }}" style="margin-top:10px" onsubmit="return confirm('Yakin reset semua data? Semua transaksi, layanan, pelanggan, dan pengeluaran akan hilang.');">
            @csrf
            <button type="submit" class="btn btn-danger">🗑️ Reset Semua Data</button>
        </form>
    </div>
</div>
@endsection
