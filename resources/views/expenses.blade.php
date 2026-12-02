@extends('layouts.app')

@section('title', 'Pengeluaran')

@section('content')
<div class="page-head">
    <div>
        <h1>Pengeluaran</h1>
        <div class="desc">Catat biaya operasional usaha cuci sepatu.</div>
    </div>
    <div class="head-actions">
        <button class="btn btn-primary" onclick="openExpModal()">＋ Catat Pengeluaran</button>
    </div>
</div>

<div class="stats">
    <div class="stat exp">
        <div class="lab">Pengeluaran Bulan Ini</div>
        <div class="val">{{ money($monthTotal) }}</div>
        <div class="delta">{{ \App\Models\Expense::where('date', 'like', now()->format('Y-m').'-%')->count() }} catatan</div>
    </div>
    <div class="stat inc">
        <div class="lab">Total Pengeluaran</div>
        <div class="val">{{ money($totalAll) }}</div>
        <div class="delta">Semua waktu</div>
    </div>
</div>

@if($cats->count())
    <div class="card">
        <div class="card-h"><h2>Pemecahan Kategori</h2></div>
        <div class="card-body">
            @foreach($cats as $cat => $total)
                <div style="display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--border)">
                    <span>{{ $cat }}</span><span style="font-weight:700">{{ money($total) }}</span>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="card">
    <div class="card-h"><h2>Riwayat Pengeluaran</h2></div>
    @if($expenses->count())
        <table class="tbl">
            <thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th class="num">Jumlah</th><th style="text-align:right">Aksi</th></tr></thead>
            <tbody>
                @foreach($expenses as $e)
                    <tr>
                        <td>{{ $e->date->format('Y-m-d') }}</td>
                        <td><span class="tag transfer">{{ $e->category }}</span></td>
                        <td>{{ $e->note ?: '-' }}</td>
                        <td class="num" style="font-weight:700;color:var(--red)">{{ money($e->amount) }}</td>
                        <td style="text-align:right">
                            <form method="POST" action="{{ route('expenses.destroy', $e) }}" style="display:inline" onsubmit="return confirm('Hapus pengeluaran ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn-icon ghost" type="submit">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty"><div class="eic">📉</div>Belum ada pengeluaran</div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    const CSRF = '{{ csrf_token() }}';
    function openExpModal(){
        const today = new Date().toISOString().slice(0, 10);
        showModal(`
            <form method="POST" action="{{ route('expenses.store') }}">
                <input type="hidden" name="_token" value="${CSRF}">
                <div class="modal-h"><h3>Catat Pengeluaran</h3><button type="button" class="btn-icon ghost" onclick="closeModal()">✕</button></div>
                <div class="modal-b">
                    <div class="field"><label>Tanggal</label><input name="date" type="date" value="${today}" required></div>
                    <div class="field"><label>Kategori</label>
                        <select name="category">
                            <option>Bahan Cuci</option>
                            <option>Gas/Listrik</option>
                            <option>Gaji Karyawan</option>
                            <option>Sewa Tempat</option>
                            <option>Peralatan</option>
                            <option>Lain-lain</option>
                        </select>
                    </div>
                    <div class="field"><label>Jumlah (Rp)</label><input name="amount" type="number" required min="0" placeholder="0"></div>
                    <div class="field"><label>Keterangan</label><textarea name="note" placeholder="Catatan tambahan..."></textarea></div>
                    <button type="submit" class="btn btn-primary" style="width:100%">Simpan</button>
                </div>
            </form>
        `);
        setTimeout(() => document.querySelector('input[name="amount"]').focus(), 100);
    }
</script>
@endsection
