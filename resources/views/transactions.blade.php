@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="page-head">
    <div>
        <h1>Riwayat Transaksi</h1>
        <div class="desc">{{ \App\Models\Transaction::count() }} transaksi tersimpan</div>
    </div>
    <div class="head-actions">
        <a href="{{ route('cashier') }}" class="btn btn-primary">＋ Transaksi Baru</a>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:16px">
        <div class="toolbar">
            <div class="search"><span>🔍</span><input id="txSearch" placeholder="Cari no. / pelanggan / layanan..." oninput="filterTx(this.value)"></div>
            <div class="seg">
                <button class="active" onclick="segTx('all',this)">Semua</button>
                <button onclick="segTx('tunai',this)">Tunai</button>
                <button onclick="segTx('qris',this)">QRIS</button>
                <button onclick="segTx('transfer',this)">Transfer</button>
            </div>
        </div>
        <div id="txTable">
            @if($list->count())
                <table class="tbl" id="txTableInner">
                    <thead><tr><th>No.</th><th>Tanggal</th><th>Pelanggan</th><th>Item</th><th class="num">Total</th><th>Metode</th><th></th></tr></thead>
                    <tbody>
                        @foreach($list as $t)
                            <tr data-no="#{{ $t->no }}" data-customer="{{ $t->customer_name ?? '' }}" data-phone="{{ $t->customer_phone ?? '' }}" data-pay="{{ $t->pay_method }}" data-items="{{ $t->items->map->name }}">
                                <td><strong>#{{ $t->no }}</strong></td>
                                <td>{{ $t->date->format('Y-m-d') }}<div style="font-size:11.5px;color:var(--muted)">{{ $t->time }}</div></td>
                                <td>{{ $t->customer_name ?: '-' }}{{ $t->customer_phone ? '<div style="font-size:11.5px;color:var(--muted)">'.$t->customer_phone.'</div>' : '' }}</td>
                                <td style="font-size:13px">{{ $t->items->map(fn($i) => $i->name.' ×'.$i->qty)->implode(', ') }}</td>
                                <td class="num" style="font-weight:700">{{ money($t->total) }}</td>
                                <td><span class="tag {{ $t->pay_method }}">{{ $t->pay_method == 'tunai' ? 'Tunai' : ($t->pay_method == 'qris' ? 'QRIS' : 'Transfer') }}</span></td>
                                <td>
                                    <a href="{{ route('transactions.receipt', $t) }}" target="_blank" class="btn-icon ghost" title="Cetak Struk">🖨</a>
                                    <button class="btn-icon ghost" title="Detail" onclick="viewTx('{{ $t->id }}')">👁</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty"><div class="eic">📋</div>Belum ada transaksi</div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let txFilter = 'all';
    function segTx(f, btn){
        txFilter = f;
        document.querySelectorAll('.seg button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyFilter();
    }
    function applyFilter(){
        const q = (document.getElementById('txSearch').value || '').toLowerCase().trim();
        const rows = document.querySelectorAll('#txTableInner tbody tr');
        let shown = 0;
        rows.forEach(row => {
            const hay = (row.dataset.no + ' ' + row.dataset.customer + ' ' + row.dataset.phone + ' ' + row.dataset.items).toLowerCase();
            const payOk = txFilter === 'all' || row.dataset.pay === txFilter;
            const qOk = !q || hay.includes(q);
            const display = payOk && qOk;
            row.style.display = display ? '' : 'none';
            if(display) shown++;
        });
        // show/hide empty state
        const inner = document.getElementById('txTableInner');
        if(inner && shown === 0){ inner.style.display = 'none'; }
        else if(inner){ inner.style.display = ''; }
    }
    function filterTx(q){ applyFilter(); }

    function viewTx(id){
        fetch("/transactions/" + id)
            .then(r => r.json())
            .then(t => {
                if(!t.id) return;
                const itemsHtml = t.items.map(i => `<div class="summary-row"><span>${escapeHtml(i.name)} ×${i.qty}</span><span>${money(i.price*i.qty)}</span></div>`).join('');
                showModal(`
                    <div class="modal-h"><h3>Detail Transaksi #${t.no}</h3><button class="btn-icon ghost" onclick="closeModal()">✕</button></div>
                    <div class="modal-b">
                        <div class="summary-row"><span>Tanggal</span><span>${t.date} ${t.time}</span></div>
                        <div class="summary-row"><span>Pelanggan</span><span>${escapeHtml(t.customer_name||'-')}${t.customer_phone ? ' · '+escapeHtml(t.customer_phone) : ''}</span></div>
                        <div class="summary-row"><span>Metode</span><span><span class="tag ${t.pay_method}">${payLabel(t.pay_method)}</span></span></div>
                        <div style="margin:14px 0;border-top:1px solid var(--border);padding-top:12px">${itemsHtml}</div>
                        <div class="summary-row"><span>Subtotal</span><span>${money(t.subtotal)}</span></div>
                        ${t.discount ? `<div class="summary-row"><span>Diskon</span><span style="color:var(--red)">− ${money(t.discount)}</span></div>` : ''}
                        <div class="summary-row total"><span>Total Bayar</span><span class="v">${money(t.total)}</span></div>
                        <a href="/transactions/${t.id}/receipt" target="_blank" class="btn btn-primary" style="width:100%;margin-top:10px">🖨 Cetak Struk</a>
                        <button class="btn btn-danger" style="width:100%;margin-top:10px" onclick="delTx('${t.id}')">Hapus Transaksi</button>
                    </div>
                `);
            });
    }
    function delTx(id){
        if(!confirm('Hapus transaksi ini?')) return;
        fetch("/transactions/" + id, {
            method: 'DELETE',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
        })
        .then(r => r.json())
        .then(data => {
            if(data.success){ closeModal(); toast('Transaksi dihapus','ok'); location.reload(); }
        });
    }
    function money(n){ return {!! json_encode(setting('currency')) !!} + Number(n||0).toLocaleString('id-ID'); }
    function payLabel(m){ return {tunai:'Tunai',qris:'QRIS',transfer:'Transfer'}[m]||m; }
    function escapeHtml(s){ return (s||'').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
</script>
@endsection
