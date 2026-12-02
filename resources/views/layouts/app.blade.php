<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', setting('shop_name')) · Fynal Clean</title>
    <link rel="icon" type="image/png" href="{{ asset('img/fynal-clean-logo.png') }}">
    <style>
        :root{
            --bg:#f2f7f4; --card:#ffffff; --primary:#206050; --primary-d:#18503f;
            --primary-soft:#e8f3ef; --green:#2a9d6b; --green-d:#1f8a5b;
            --red:#e5484d; --red-d:#c93a3f;
            --amber:#f5a524; --text:#1c2333; --muted:#7a8399; --border:#e3ecea;
            --shadow:0 2px 10px rgba(15,46,40,.06); --radius:14px;
            --sidebar-bg:#0f2e28;
        }
        *{box-sizing:border-box;margin:0;padding:0}
        html,body{height:100%}
        body{
            font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,"Noto Sans",sans-serif;
            background:var(--bg);color:var(--text);font-size:15px;line-height:1.4;
            -webkit-font-smoothing:antialiased;
        }
        button{font-family:inherit;cursor:pointer;border:none;background:none;color:inherit}
        input,select,textarea{font-family:inherit;font-size:15px}
        ::-webkit-scrollbar{width:8px;height:8px}
        ::-webkit-scrollbar-thumb{background:#c9d2e3;border-radius:8px}
        ::-webkit-scrollbar-track{background:transparent}

        .app{display:grid;grid-template-columns:236px 1fr;min-height:100vh}
        .sidebar{background:var(--sidebar-bg);color:#cdd8d3;display:flex;flex-direction:column;position:sticky;top:0;height:100vh}
        .brand{padding:22px 20px 18px;display:flex;align-items:center;gap:11px;border-bottom:1px solid rgba(255,255,255,.08)}
        .brand .logo{width:44px;height:44px;border-radius:11px;background:var(--primary-soft);display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden}
        .brand .logo img{width:100%;height:100%;object-fit:contain;padding:5px}
        .brand .name{font-weight:700;font-size:16px;color:#fff;line-height:1.2}
        .brand .sub{font-size:11px;color:#7f8aa3;margin-top:2px}
        .nav{flex:1;padding:14px 12px;display:flex;flex-direction:column;gap:4px;overflow-y:auto}
        .nav a{display:flex;align-items:center;gap:11px;padding:11px 13px;border-radius:10px;font-size:14.5px;color:#b3bcd1;font-weight:500;transition:.15s;text-decoration:none}
        .nav a:hover{background:rgba(255,255,255,.06);color:#fff}
        .nav a.active{background:var(--primary);color:#fff;box-shadow:0 4px 12px rgba(32,96,80,.35)}
        .nav .ic{font-size:18px;width:22px;text-align:center;flex-shrink:0}
        .nav .badge{margin-left:auto;background:var(--red);color:#fff;font-size:11px;font-weight:700;min-width:20px;height:20px;border-radius:10px;display:flex;align-items:center;justify-content:center;padding:0 5px}
        .sidebar .foot{padding:14px 18px;border-top:1px solid rgba(255,255,255,.08);font-size:11px;color:#6b7794}

        .main{padding:24px 28px 40px;max-width:1100px;width:100%}
        .page-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;gap:14px;flex-wrap:wrap}
        .page-head h1{font-size:23px;font-weight:700}
        .page-head .desc{color:var(--muted);font-size:13.5px;margin-top:3px}
        .head-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center}

        .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
        .stat{background:var(--card);border-radius:var(--radius);padding:18px;box-shadow:var(--shadow);border:1px solid var(--border)}
        .stat .lab{font-size:12.5px;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:.3px}
        .stat .val{font-size:24px;font-weight:700;margin-top:8px}
        .stat .delta{font-size:12px;margin-top:5px;color:var(--muted)}
        .stat.inc .val{color:var(--green)}
        .stat.exp .val{color:var(--red)}
        .stat.profit .val{color:var(--primary)}
        .stat.orders .val{color:var(--text)}

        .card{background:var(--card);border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);margin-bottom:20px;overflow:hidden}
        .card-h{padding:16px 20px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border);gap:10px;flex-wrap:wrap}
        .card-h h2{font-size:16px;font-weight:700}
        .card-body{padding:18px 20px}

        .btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:10px 16px;border-radius:10px;font-weight:600;font-size:14px;transition:.15s;white-space:nowrap;border:1px solid transparent}
        .btn-primary{background:var(--primary);color:#fff}
        .btn-primary:hover{background:var(--primary-d)}
        .btn-green{background:var(--green);color:#fff}
        .btn-green:hover{background:var(--green-d)}
        .btn-ghost{background:#fff;border-color:var(--border);color:var(--text)}
        .btn-ghost:hover{background:#f4f6fb}
        .btn-danger{background:#fff;border-color:#f3c9cb;color:var(--red)}
        .btn-danger:hover{background:#fdeced}
        .btn-sm{padding:6px 11px;font-size:13px;border-radius:8px}
        .btn-icon{width:34px;height:34px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:16px;border:none;background:transparent}
        .btn-icon.ghost{background:#f1f4fa;color:var(--muted)}
        .btn-icon.ghost:hover{background:#e7ecf5;color:var(--text)}

        .tbl{width:100%;border-collapse:collapse}
        .tbl th{text-align:left;font-size:11.5px;text-transform:uppercase;letter-spacing:.4px;color:var(--muted);font-weight:700;padding:11px 14px;border-bottom:1px solid var(--border);background:#fafbfe}
        .tbl td{padding:13px 14px;border-bottom:1px solid var(--border);font-size:14px;vertical-align:middle}
        .tbl tr:last-child td{border-bottom:none}
        .tbl tr:hover td{background:#fafbfe}
        .tbl .num{text-align:right;font-variant-numeric:tabular-nums}
        .tag{display:inline-block;padding:3px 9px;border-radius:20px;font-size:11.5px;font-weight:600}
        .tag.tunai{background:#e7f6ee;color:var(--green-d)}
        .tag.qris{background:var(--primary-soft);color:var(--primary-d)}
        .tag.transfer{background:#fff4e0;color:#b7791f}

        .cashier{display:grid;grid-template-columns:1.5fr 1fr;gap:20px}
        .cashier-left,.cashier-right{display:flex;flex-direction:column;gap:18px}
        .search{display:flex;align-items:center;gap:8px;background:#f4f6fb;border:1px solid var(--border);border-radius:10px;padding:9px 12px}
        .search input{border:none;background:none;outline:none;flex:1}
        .catalog-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px}
        .svc{background:#fff;border:1px solid var(--border);border-radius:12px;padding:14px;cursor:pointer;transition:.15s;position:relative;display:flex;flex-direction:column;gap:6px}
        .svc:hover{border-color:var(--primary);box-shadow:0 4px 14px rgba(32,96,80,.12);transform:translateY(-2px)}
        .svc .nm{font-weight:600;font-size:14px;line-height:1.3}
        .svc .pr{font-weight:700;color:var(--primary);font-size:15px;margin-top:auto}
        .svc .dur{font-size:11.5px;color:var(--muted)}

        .cart{display:flex;flex-direction:column;gap:0}
        .cart-item{display:flex;align-items:center;gap:10px;padding:12px 0;border-bottom:1px solid var(--border)}
        .cart-item:last-child{border-bottom:none}
        .cart-item .ci-nm{flex:1;font-size:14px;font-weight:500}
        .cart-item .ci-pr{color:var(--muted);font-size:12px}
        .qty{display:flex;align-items:center;gap:8px;background:#f4f6fb;border-radius:8px;padding:3px}
        .qty button{width:26px;height:26px;border-radius:6px;font-size:16px;font-weight:700;display:flex;align-items:center;justify-content:center;color:var(--primary);background:none}
        .qty button:hover{background:#e7ecf5}
        .qty span{min-width:22px;text-align:center;font-weight:600}
        .ci-del{color:var(--red);font-size:18px;width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;background:none}
        .ci-del:hover{background:#fdeced}

        .summary-row{display:flex;justify-content:space-between;padding:7px 0;font-size:14px;color:var(--muted)}
        .summary-row.total{font-size:18px;font-weight:700;color:var(--text);border-top:2px dashed var(--border);margin-top:8px;padding-top:13px}
        .summary-row.total .v{color:var(--primary)}

        .overlay{position:fixed;inset:0;background:rgba(15,23,42,.55);display:none;align-items:center;justify-content:center;z-index:100;padding:20px;backdrop-filter:blur(3px)}
        .overlay.show{display:flex}
        .modal{background:#fff;border-radius:16px;width:100%;max-width:480px;max-height:90vh;overflow:auto;box-shadow:0 20px 60px rgba(0,0,0,.3)}
        .modal-h{padding:18px 22px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border);position:sticky;top:0;background:#fff;z-index:1}
        .modal-h h3{font-size:17px;font-weight:700}
        .modal-b{padding:22px}
        .field{margin-bottom:15px}
        .field label{display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#445}
        .field input,.field select,.field textarea{width:100%;border:1px solid var(--border);border-radius:10px;padding:11px 13px;outline:none;transition:.15s;background:#fff}
        .field input:focus,.field select:focus,.field textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(32,96,80,.12)}
        .field textarea{resize:vertical;min-height:64px}
        .row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}

        .empty{text-align:center;padding:48px 20px;color:var(--muted)}
        .empty .eic{font-size:44px;margin-bottom:10px;opacity:.5}

        .pay-methods{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
        .pay-opt{border:2px solid var(--border);border-radius:11px;padding:13px;text-align:center;font-weight:600;font-size:13.5px;transition:.15s;cursor:pointer}
        .pay-opt:hover{border-color:#bcd}
        .pay-opt.sel{border-color:var(--primary);background:var(--primary-soft);color:var(--primary-d)}
        .pay-opt .p-ic{font-size:22px;display:block;margin-bottom:5px}

        .toast{position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(80px);background:#101a33;color:#fff;padding:12px 20px;border-radius:11px;font-size:14px;font-weight:500;z-index:200;box-shadow:0 8px 24px rgba(0,0,0,.25);transition:.3s;opacity:0;pointer-events:none}
        .toast.show{transform:translateX(-50%) translateY(0);opacity:1}
        .toast.ok{background:var(--green)}
        .toast.err{background:var(--red)}

        .toolbar{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:16px}
        .toolbar .search{flex:1;min-width:180px}
        .seg{display:flex;background:#f1f4fa;border-radius:9px;padding:3px;gap:2px}
        .seg button{padding:7px 13px;border-radius:7px;font-size:13px;font-weight:600;color:var(--muted);transition:.15s}
        .seg button.active{background:#fff;color:var(--primary);box-shadow:0 1px 3px rgba(0,0,0,.08)}

        .cust-card{display:flex;align-items:center;gap:12px;padding:11px 14px;border:1px solid var(--border);border-radius:11px;cursor:pointer;transition:.15s}
        .cust-card:hover{border-color:var(--primary);background:#f8faff}
        .cust-card .av{width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#206050,#2a9d6b);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;flex-shrink:0}
        .cust-card .nm{font-weight:600;font-size:14px}
        .cust-card .ph{font-size:12px;color:var(--muted)}

        @media(max-width:860px){
            .app{grid-template-columns:1fr}
            .sidebar{position:fixed;left:0;top:0;width:236px;z-index:50;transform:translateX(-100%);transition:.25s}
            .sidebar.open{transform:translateX(0)}
            .main{padding:18px 16px 80px}
            .stats{grid-template-columns:repeat(2,1fr)}
            .cashier{grid-template-columns:1fr}
            .mobile-bar{display:flex !important}
            .burger{display:flex !important}
        }
        .mobile-bar{display:none}
        .burger{display:none;position:fixed;bottom:18px;right:18px;z-index:40;width:52px;height:52px;border-radius:16px;background:var(--primary);color:#fff;font-size:24px;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(32,96,80,.4)}
        .scrim{position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:45;display:none}
        .scrim.show{display:block}
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="logo"><img src="{{ asset('img/fynal-clean-logo.png') }}" alt="Fynal Clean"></div>
            <div>
                <div class="name">{{ setting('shop_name') }}</div>
                <div class="sub">Sistem Kas & Keuangan</div>
            </div>
        </div>
        <nav class="nav" id="nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><span class="ic">📊</span> Dashboard</a>
            <a href="{{ route('cashier') }}" class="{{ request()->routeIs('cashier') ? 'active' : '' }}"><span class="ic">🧾</span> Transaksi Baru</a>
            <a href="{{ route('transactions') }}" class="{{ request()->routeIs('transactions*') ? 'active' : '' }}"><span class="ic">📋</span> Riwayat Transaksi</a>
            <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog*') ? 'active' : '' }}"><span class="ic">📦</span> Katalog Layanan</a>
            <a href="{{ route('customers') }}" class="{{ request()->routeIs('customers*') ? 'active' : '' }}"><span class="ic">👤</span> Pelanggan</a>
            <a href="{{ route('expenses') }}" class="{{ request()->routeIs('expenses*') ? 'active' : '' }}"><span class="ic">📉</span> Pengeluaran</a>
            <a href="{{ route('settings') }}" class="{{ request()->routeIs('settings*') ? 'active' : '' }}"><span class="ic">⚙️</span> Pengaturan</a>
        </nav>
        <div class="foot">Data tersimpan di server (basis data).</div>
    </aside>
    <div class="scrim" id="scrim"></div>

    <main class="main">
        @if(session('success'))
            <div style="background:#e7f6ee;color:var(--green-d);padding:11px 16px;border-radius:10px;margin-bottom:16px;font-weight:600;font-size:14px">✅ {{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</div>

<button class="burger" id="burger" aria-label="Menu">☰</button>

<div class="overlay" id="overlay"><div class="modal" id="modal"></div></div>
<div class="toast" id="toast"></div>

<script>
    // Mobile sidebar
    document.getElementById('burger').addEventListener('click', () => {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('scrim').classList.add('show');
    });
    document.getElementById('scrim').addEventListener('click', () => {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('scrim').classList.remove('show');
    });
    // Modal helpers
    function showModal(html){ document.getElementById('modal').innerHTML = html; document.getElementById('overlay').classList.add('show'); }
    function closeModal(){ document.getElementById('overlay').classList.remove('show'); }
    document.getElementById('overlay').addEventListener('click', e => { if(e.target.id === 'overlay') closeModal(); });
    document.addEventListener('keydown', e => { if(e.key === 'Escape') closeModal(); });
    // Toast
    let toastTimer;
    function toast(msg, type){
        const t = document.getElementById('toast');
        t.textContent = msg; t.className = 'toast show ' + (type || '');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => t.className = 'toast', 2200);
    }
</script>
@yield('scripts')
</body>
</html>
