@extends('layouts.app')

@section('title', 'Pelanggan')

@section('content')
<div class="page-head">
    <div>
        <h1>Pelanggan</h1>
        <div class="desc">{{ \App\Models\Customer::count() }} pelanggan tersimpan</div>
    </div>
    <div class="head-actions">
        <button class="btn btn-primary" onclick="openCustModal()">＋ Pelanggan Baru</button>
    </div>
</div>

<div class="card">
    @if($customers->count())
        <table class="tbl">
            <thead><tr><th>Nama</th><th>No. Telepon</th><th class="num">Total Transaksi</th><th class="num">Total Belanja</th><th style="text-align:right">Aksi</th></tr></thead>
            <tbody>
                @foreach($customers as $c)
                    @php
                        $txs = \App\Models\Transaction::where('customer_id', $c->id)->get();
                        $spent = $txs->sum('total');
                    @endphp
                    <tr>
                        <td><strong>{{ $c->name }}</strong></td>
                        <td>{{ $c->phone ?: '-' }}</td>
                        <td class="num">{{ $txs->count() }}</td>
                        <td class="num" style="font-weight:700;color:var(--primary)">{{ money($spent) }}</td>
                        <td style="text-align:right">
                            <button class="btn-icon ghost" onclick="viewCustomer('{{ $c->id }}')">👁</button>
                            <form method="POST" action="{{ route('customers.destroy', $c) }}" style="display:inline" onsubmit="return confirm('Hapus pelanggan ini? Riwayat transaksi tetap tersimpan.');">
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
        <div class="empty"><div class="eic">👤</div>Belum ada pelanggan</div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    const CSRF = '{{ csrf_token() }}';

    function openCustModal(){
        showModal(`
            <form method="POST" action="{{ route('customers.store') }}" id="custForm">
                <input type="hidden" name="_token" value="${CSRF}">
                <div class="modal-h"><h3>Pelanggan Baru</h3><button type="button" class="btn-icon ghost" onclick="closeModal()">✕</button></div>
                <div class="modal-b">
                    <div class="field"><label>Nama</label><input name="name" required placeholder="Nama pelanggan"></div>
                    <div class="field"><label>No. Telepon</label><input name="phone" placeholder="08xx-xxxx-xxxx"></div>
                    <button type="submit" class="btn btn-primary" style="width:100%">Simpan</button>
                </div>
            </form>
        `);
        setTimeout(() => document.querySelector('input[name="name"]').focus(), 100);
    }

    function viewCustomer(id){
        fetch("/customers/" + id)
            .then(r => r.json())
            .then(c => {
                if(!c.id) return;
                const txsHtml = c.transactions.length
                    ? c.transactions.map(t => `<div class="summary-row"><span>#${t.no} · ${t.date}</span><span style="font-weight:600">${money(t.total)}</span></div>`).join('')
                    : '<div class="empty" style="padding:16px"><div class="eic">🧾</div>Belum ada transaksi</div>';
                showModal(`
                    <div class="modal-h"><h3>${escapeHtml(c.name)}</h3><button class="btn-icon ghost" onclick="closeModal()">✕</button></div>
                    <div class="modal-b">
                        <div class="summary-row"><span>Telepon</span><span>${escapeHtml(c.phone || '-')}</span></div>
                        <div class="summary-row total"><span>Total Belanja</span><span class="v">${money(c.spent)}</span></div>
                        <div class="summary-row"><span>Jumlah Transaksi</span><span>${c.txCount}</span></div>
                        <div style="margin:14px 0;border-top:1px solid var(--border);padding-top:12px">
                            <div style="font-weight:700;margin-bottom:8px;font-size:13px">Riwayat Transaksi</div>
                            ${txsHtml}
                        </div>
                    </div>
                `);
            });
    }

    function money(n){ return {!! json_encode(setting('currency')) !!} + Number(n||0).toLocaleString('id-ID'); }
    function escapeHtml(s){ return (s||'').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
</script>
@endsection
