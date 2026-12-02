@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1>Halo 👋</h1>
        <div class="desc">Ringkasan keuangan {{ setting('shop_name') }} — {{ $today }}</div>
    </div>
    <div class="head-actions">
        <a href="{{ route('cashier') }}" class="btn btn-primary">＋ Transaksi Baru</a>
    </div>
</div>

<div class="stats">
    <div class="stat inc">
        <div class="lab">Pemasukan Hari Ini</div>
        <div class="val">{{ money($incomeToday) }}</div>
        <div class="delta">{{ \App\Models\Transaction::whereDate('date', $today)->count() }} transaksi</div>
    </div>
    <div class="stat profit">
        <div class="lab">Pemasukan Bulan Ini</div>
        <div class="val">{{ money($incomeMonth) }}</div>
        <div class="delta">Laba bersih: {{ money($profitMonth) }}</div>
    </div>
    <div class="stat exp">
        <div class="lab">Pengeluaran Bulan Ini</div>
        <div class="val">{{ money($expensesMonth) }}</div>
        <div class="delta">Hari ini: {{ money($expensesToday) }}</div>
    </div>
    <div class="stat orders">
        <div class="lab">Total Transaksi</div>
        <div class="val">{{ \App\Models\Transaction::count() }}</div>
        <div class="delta">{{ \App\Models\Customer::count() }} pelanggan tersimpan</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1.4fr 1fr;gap:20px" class="dash-grid">
    <div class="card">
        <div class="card-h"><h2>Pemasukan 7 Hari</h2></div>
        <div class="card-body" style="display:flex;align-items:flex-end;gap:12px;height:180px;padding-top:30px">
            @foreach($days as $d)
                <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:8px;height:100%;justify-content:flex-end">
                    <div style="width:100%;max-width:38px;height:{{ $d['inc'] > 0 ? max(4, round($d['inc']/$maxInc*120)) : 4 }}px;background:linear-gradient(180deg,#3b82f6,#22d3ee);border-radius:7px 7px 0 0;min-height:4px" title="{{ money($d['inc']) }}"></div>
                    <div style="font-size:11px;color:var(--muted)">{{ $d['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card">
        <div class="card-h"><h2>Layanan Terlaris</h2></div>
        <div class="card-body">
            @if($topSvc->count())
                @foreach($topSvc as $name => $count)
                    <div style="display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--border);font-size:14px">
                        <span>{{ $name }}</span><span style="font-weight:700;color:var(--primary)">{{ $count }} kali</span>
                    </div>
                @endforeach
            @else
                <div class="empty" style="padding:24px"><div class="eic">📊</div>Belum ada data transaksi</div>
            @endif
        </div>
    </div>
</div>

<div class="card">
    <div class="card-h">
        <h2>Transaksi Terbaru</h2>
        <a href="{{ route('transactions') }}" class="btn btn-ghost btn-sm">Lihat semua</a>
    </div>
    @if($recent->count())
        <table class="tbl">
            <thead><tr><th>No.</th><th>Pelanggan</th><th>Item</th><th class="num">Total</th><th>Metode</th></tr></thead>
            <tbody>
                @foreach($recent as $t)
                    <tr>
                        <td>#{{ $t->no }}</td>
                        <td>{{ $t->customer_name ?: '-' }}</td>
                        <td>{{ $t->items->map(fn($i) => $i->name.' ×'.$i->qty)->implode(', ') }}</td>
                        <td class="num" style="font-weight:700">{{ money($t->total) }}</td>
                        <td><span class="tag {{ $t->pay_method }}">{{ payLabel($t->pay_method) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty"><div class="eic">🧾</div>Belum ada transaksi. Mulailah dengan membuat transaksi baru.</div>
    @endif
</div>

<style>@media(max-width:860px){.dash-grid{grid-template-columns:1fr !important}}</style>
@endsection

@section('scripts')
<script>
    function payLabel(m){ return {tunai:'Tunai',qris:'QRIS',transfer:'Transfer'}[m]||m; }
</script>
@endsection
