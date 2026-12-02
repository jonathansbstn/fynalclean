@extends('layouts.app')

@section('title', 'Katalog Layanan')

@section('content')
<div class="page-head">
    <div>
        <h1>Katalog Layanan</h1>
        <div class="desc">Kelola paket cuci sepatu yang bisa dipilih di cashier.</div>
    </div>
    <div class="head-actions">
        <button class="btn btn-primary" onclick="openSvcModal()">＋ Tambah Layanan</button>
    </div>
</div>

<div class="card">
    @if($services->count())
        <table class="tbl">
            <thead><tr><th>Layanan</th><th>Durasi</th><th class="num">Harga</th><th style="text-align:right">Aksi</th></tr></thead>
            <tbody>
                @foreach($services as $s)
                    <tr>
                        <td><strong>{{ $s->name }}</strong></td>
                        <td>{{ $s->duration ?? '-' }}</td>
                        <td class="num" style="font-weight:700;color:var(--primary)">{{ money($s->price) }}</td>
                        <td style="text-align:right">
                            <button class="btn-icon ghost" onclick='openSvcModal({{ $s->toJson() }})'>✏️</button>
                            <form method="POST" action="{{ route('catalog.destroy', $s) }}" style="display:inline" onsubmit="return confirm('Hapus layanan ini?');">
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
        <div class="empty"><div class="eic">📦</div>Belum ada layanan. Tambahkan layanan pertama Anda.</div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    const CSRF = '{{ csrf_token() }}';
    const STORE_URL = "{{ route('catalog.store') }}";
    const UPDATE_URL = "/catalog";

    function openSvcModal(svc){
        svc = svc || {};
        const isEdit = !!svc.id;
        showModal(`
            <form method="POST" action="${isEdit ? UPDATE_URL + '/' + svc.id : STORE_URL}">
                <input type="hidden" name="_token" value="${CSRF}">
                ${isEdit ? '<input type="hidden" name="_method" value="PUT">' : ''}
                <div class="modal-h"><h3>${isEdit ? 'Edit Layanan' : 'Layanan Baru'}</h3><button type="button" class="btn-icon ghost" onclick="closeModal()">✕</button></div>
                <div class="modal-b">
                    <div class="field"><label>Nama Layanan</label><input name="name" required value="${escapeHtml(svc.name || '')}"></div>
                    <div class="row2">
                        <div class="field"><label>Harga (Rp)</label><input name="price" type="number" required min="0" value="${svc.price ?? ''}"></div>
                        <div class="field"><label>Durasi</label><input name="duration" value="${escapeHtml(svc.duration || '')}"></div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%">Simpan</button>
                </div>
            </form>
        `);
        setTimeout(() => document.querySelector('input[name="name"]').focus(), 100);
    }
    function escapeHtml(s){ return (s||'').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
</script>
@endsection
