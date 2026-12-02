@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')
<div class="page-head">
    <div>
        <h1>Transaksi Baru</h1>
        <div class="desc">Pilih layanan, masukkan pelanggan, dan selesai transaksi.</div>
    </div>
</div>

<div class="cashier">
    <div class="cashier-left">
        <div class="card">
            <div class="card-h">
                <h2>Pelanggan</h2>
                <button class="btn btn-ghost btn-sm" onclick="openCustomerPicker()">＋ Pilih / Tambah</button>
            </div>
            <div class="card-body" id="custPicker">
                @if($customers->isEmpty() && !($customerId ?? false))
                    <div class="empty" style="padding:28px"><div class="eic">👤</div>Klik untuk pilih atau tambah pelanggan</div>
                @elseif($customerId ?? false)
                    <div class="cust-card" onclick="openCustomerPicker()">
                        <div class="av">{{ strtoupper(substr($customerName, 0, 1)) }}</div>
                        <div><div class="nm">{{ $customerName }}</div><div class="ph">{{ $customerPhone ?? '-' }}</div></div>
                    </div>
                @else
                    <div class="empty" style="padding:28px"><div class="eic">👤</div>Klik untuk pilih atau tambah pelanggan</div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-h"><h2>Katalog Layanan</h2></div>
            <div class="card-body">
                <div class="search" style="margin-bottom:14px">
                    <span>🔍</span><input id="svcSearch" placeholder="Cari layanan..." oninput="filterCatalog(this.value)">
                </div>
                <div class="catalog-grid" id="catalogGrid">
                    @foreach($services as $s)
                        <div class="svc" onclick="addToCart('{{ $s->id }}')">
                            <div class="nm">{{ $s->name }}</div>
                            <div class="dur">⏱ {{ $s->duration ?? '-' }}</div>
                            <div class="pr">{{ money($s->price) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="cashier-right">
        <div class="card">
            <div class="card-h">
                <h2>Keranjang</h2>
                @if(count($cart ?? []) > 0)
                    <button class="btn btn-ghost btn-sm" onclick="clearCart()">Bersihkan</button>
                @endif
            </div>
            <div class="card-body">
                <div id="cartList"></div>

                <div style="margin-top:16px">
                    <div class="field" style="margin-bottom:10px">
                        <label>Diskon (Rp)</label>
                        <input type="number" id="discInput" value="0" placeholder="0" min="0"
                               oninput="txDiscount = Math.max(0, +this.value || 0); recalcCart()">
                    </div>
                    <div class="summary-row"><span>Subtotal</span><span id="cartSub">{{ money(0) }}</span></div>
                    <div class="summary-row"><span>Diskon</span><span id="cartDisc" style="color:var(--red)">− {{ money(0) }}</span></div>
                    <div class="summary-row"><span>Pajak ({{ setting('tax_rate') }}%)</span><span id="cartTaxRow">{{ money(0) }}</span></div>
                    <div class="summary-row total"><span>Total Bayar</span><span class="v" id="grandTotal">{{ money(0) }}</span></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-h"><h2>Metode Pembayaran</h2></div>
            <div class="card-body">
                <div class="pay-methods">
                    <div class="pay-opt sel" onclick="setPay('tunai')"><span class="p-ic">💵</span>Tunai</div>
                    <div class="pay-opt" onclick="setPay('qris')"><span class="p-ic">📱</span>QRIS</div>
                    <div class="pay-opt" onclick="setPay('transfer')"><span class="p-ic">🏦</span>Transfer</div>
                </div>
                <button class="btn btn-green" id="checkoutBtn" style="width:100%;margin-top:16px;padding:14px;opacity:.5;cursor:not-allowed" onclick="checkout()" disabled>
                    ✅ Selesaikan Transaksi
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Services data (id -> name, price)
    const SVCS = @json($services->mapWithKeys(fn($s) => [$s->id => ['id' => $s->id, 'name' => $s->name, 'price' => (int) $s->price]]));
    const CUSTOMERS = @json($customers->mapWithKeys(fn($c) => [$c->id => ['id' => $c->id, 'name' => $c->name, 'phone' => $c->phone]]));

    let cart = [];
    let txCartCustomer = null;
    let txPayMethod = 'tunai';
    let txDiscount = 0;

    function addToCart(svcId){
        const s = SVCS[svcId]; if(!s) return;
        const ex = cart.find(i => i.svcId === svcId);
        if(ex) ex.qty++; else cart.push({svcId, name:s.name, price:s.price, qty:1});
        renderCart();
    }
    function changeQty(i, d){ cart[i].qty += d; if(cart[i].qty <= 0) cart.splice(i,1); renderCart(); }
    function removeItem(i){ cart.splice(i,1); renderCart(); }
    function clearCart(){ cart = []; txDiscount = 0; renderCart(); }

    function cartSub(){ return cart.reduce((a,i) => a + i.price * i.qty, 0); }
    function cartTax(){ return Math.round((cartSub() - (txDiscount||0)) * ({{ (int) setting('tax_rate') }}) / 100); }
    function cartGrand(){ return Math.max(0, cartSub() - (txDiscount||0)) + cartTax(); }

    function recalcCart(){
        document.getElementById('grandTotal').textContent = money(cartGrand());
        document.getElementById('cartTaxRow').textContent = money(cartTax());
    }

    function money(n){ return {!! json_encode(setting('currency')) !!} + Number(n||0).toLocaleString('id-ID'); }

    function renderCart(){
        const list = document.getElementById('cartList');
        list.innerHTML = cart.length
            ? cart.map((it,i) => `
                <div class="cart-item">
                    <div class="ci-nm">${escapeHtml(it.name)}<div class="ci-pr">${money(it.price)} / item</div></div>
                    <div class="qty">
                        <button onclick="changeQty(${i},-1)">−</button>
                        <span>${it.qty}</span>
                        <button onclick="changeQty(${i},1)">＋</button>
                    </div>
                    <div style="font-weight:700;min-width:72px;text-align:right">${money(it.price*it.qty)}</div>
                    <button class="ci-del" onclick="removeItem(${i})">✕</button>
                </div>`).join('')
            : '<div class="empty" style="padding:30px"><div class="eic">🛒</div>Keranjang kosong. Klik layanan di sebelah kiri.</div>';

        document.getElementById('cartSub').textContent = money(cartSub());
        document.getElementById('cartDisc').textContent = '− ' + money(txDiscount);
        recalcCart();

        const co = document.getElementById('checkoutBtn');
        co.disabled = cart.length === 0;
        co.style.opacity = cart.length ? '1' : '.5';
        co.style.cursor = cart.length ? 'pointer' : 'not-allowed';
    }

    function setPay(m){
        txPayMethod = m;
        document.querySelectorAll('.pay-opt').forEach((el,i) => el.classList.toggle('sel', ['tunai','qris','transfer'][i] === m));
    }

    function filterCatalog(q){
        q = q.toLowerCase().trim();
        document.getElementById('catalogGrid').innerHTML = Object.values(SVCS)
            .filter(s => s.name.toLowerCase().includes(q))
            .map(s => `
                <div class="svc" onclick="addToCart('${s.id}')">
                    <div class="nm">${escapeHtml(s.name)}</div>
                    <div class="dur">⏱ -</div>
                    <div class="pr">${money(s.price)}</div>
                </div>`).join('') || '<div class="empty" style="padding:20px"><div class="eic">📦</div>Tidak ada layanan</div>';
    }

    function checkout(){
        if(!cart.length){ toast('Keranjang kosong','err'); return; }
        const payload = {
            customer_id: txCartCustomer ? txCartCustomer.id : null,
            items: cart.map(i => ({service_id: i.svcId, name: i.name, price: i.price, qty: i.qty})),
            discount: txDiscount || 0,
            pay_method: txPayMethod,
        };
        fetch("{{ route('transactions.store') }}", {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify(payload)
        })
        .then(r => r.json())
        .then(data => {
            if(data.success){
                toast('Transaksi berhasil disimpan ✓','ok');
                setTimeout(() => window.location.href = "{{ route('transactions') }}", 500);
            } else {
                toast('Gagal menyimpan: ' + (data.message || 'unknown'), 'err');
            }
        })
        .catch(() => toast('Gagal terhubung ke server','err'));
    }

    // Customer picker
    function openCustomerPicker(){
        showModal(`
            <div class="modal-h"><h3>Pilih Pelanggan</h3><button class="btn-icon ghost" onclick="closeModal()">✕</button></div>
            <div class="modal-b">
                <div class="search" style="margin-bottom:14px"><span>🔍</span><input id="custSearch" placeholder="Cari pelanggan..." oninput="filterCustomers(this.value)"></div>
                <div id="custList" style="display:flex;flex-direction:column;gap:8px"></div>
                <button class="btn btn-primary" style="width:100%;margin-top:16px" onclick="openNewCustomer()">＋ Tambah Pelanggan Baru</button>
            </div>
        `);
        renderCustomerList(Object.values(CUSTOMERS));
    }
    function renderCustomerList(list){
        document.getElementById('custList').innerHTML = list.length
            ? list.map(c => `<div class="cust-card" onclick="pickCustomer('${c.id}')">
                <div class="av">${escapeHtml(c.name.charAt(0).toUpperCase())}</div>
                <div><div class="nm">${escapeHtml(c.name)}</div><div class="ph">${escapeHtml(c.phone || '-')}</div></div>
            </div>`).join('')
            : '<div class="empty" style="padding:20px"><div class="eic">👤</div>Belum ada pelanggan</div>';
    }
    function filterCustomers(q){
        q = q.toLowerCase().trim();
        renderCustomerList(Object.values(CUSTOMERS).filter(c => c.name.toLowerCase().includes(q) || (c.phone||'').includes(q)));
    }
    function pickCustomer(id){
        txCartCustomer = CUSTOMERS[id];
        closeModal();
        renderCustPicker();
        toast('Pelanggan dipilih','ok');
    }
    function renderCustPicker(){
        document.getElementById('custPicker').innerHTML = txCartCustomer
            ? `<div class="cust-card" onclick="openCustomerPicker()">
                <div class="av">${escapeHtml(txCartCustomer.name.charAt(0).toUpperCase())}</div>
                <div><div class="nm">${escapeHtml(txCartCustomer.name)}</div><div class="ph">${escapeHtml(txCartCustomer.phone || '-')}</div></div>
            </div>`
            : '<div class="empty" style="padding:28px"><div class="eic">👤</div>Klik untuk pilih atau tambah pelanggan</div>';
    }
    function openNewCustomer(){
        closeModal();
        showModal(`
            <div class="modal-h"><h3>Pelanggan Baru</h3><button class="btn-icon ghost" onclick="closeModal()">✕</button></div>
            <div class="modal-b">
                <div class="field"><label>Nama</label><input id="nc_name" placeholder="Nama pelanggan"></div>
                <div class="field"><label>No. Telepon</label><input id="nc_phone" placeholder="08xx-xxxx-xxxx"></div>
                <button class="btn btn-primary" style="width:100%" onclick="saveNewCustomer()">Simpan</button>
            </div>
        `);
        setTimeout(() => document.getElementById('nc_name').focus(), 100);
    }
    function saveNewCustomer(){
        const name = document.getElementById('nc_name').value.trim();
        const phone = document.getElementById('nc_phone').value.trim();
        if(!name){ toast('Nama wajib diisi','err'); return; }
        fetch("{{ route('customers.store') }}", {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify({name, phone})
        })
        .then(r => r.json())
        .then(data => {
            if(data.id){
                CUSTOMERS[data.id] = data;
                txCartCustomer = data;
                closeModal();
                renderCustPicker();
                toast('Pelanggan ditambahkan','ok');
            } else {
                toast('Gagal menambah pelanggan','err');
            }
        })
        .catch(() => toast('Gagal terhubung ke server','err'));
    }

    function escapeHtml(s){ return (s||'').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

    // init
    renderCart();
</script>
@endsection
