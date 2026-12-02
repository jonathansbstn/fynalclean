<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Fynal Clean #{{ $tx->no }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: "Courier New", monospace;
            color: #000;
            max-width: 320px;
            margin: 20px auto;
            padding: 8px;
            font-size: 13px;
            line-height: 1.5;
        }
        .head { text-align: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid #206050; }
        .head .shop { font-size: 18px; font-weight: bold; color: #206050; }
        .head .sub { font-size: 11px; color: #555; }
        .meta { font-size: 12px; margin-bottom: 8px; }
        .meta .row { display: flex; justify-content: space-between; }
        .customer { border-bottom: 1px dashed #000; padding: 6px 0; margin-bottom: 8px; font-size: 12px; }
        .customer .nm { font-weight: bold; }
        .items { margin-bottom: 8px; }
        .item { display: flex; justify-content: space-between; font-size: 12px; padding: 3px 0; }
        .item .nm { flex: 1; }
        .item .pr { white-space: nowrap; }
        .divider { border-top: 1px dashed #000; margin: 6px 0; }
        .total-row { display: flex; justify-content: space-between; font-size: 13px; padding: 3px 0; }
        .total-row.grand { font-size: 16px; font-weight: bold; border-top: 2px solid #206050; margin-top: 6px; padding-top: 8px; color:#206050; }
        .pay { text-align: center; margin: 10px 0; font-size: 12px; }
        .pay .method { font-weight: bold; font-size: 14px; }
        .footer { text-align: center; margin-top: 12px; font-size: 11px; }
        .footer .thanks { font-weight: bold; margin-bottom: 4px; color:#206050; }
        @media print {
            body { margin: 0; max-width: none; }
            .no-print { display: none !important; }
        }
        .no-print {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #101a33;
            color: #fff;
            padding: 12px 28px;
            border-radius: 10px;
            font-family: -apple-system, sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(0,0,0,.3);
            z-index: 100;
        }
    </style>
</head>
<body>
    <div class="head">
        <div class="shop">{{ $shopName }}</div>
        <div class="sub">Sistem Kas & Keuangan</div>
    </div>

    <div class="meta">
        <div class="row"><span>No. Transaksi</span><span>#{{ $tx->no }}</span></div>
        <div class="row"><span>Tanggal</span><span>{{ $tx->date->format('d-m-Y') }}</span></div>
        <div class="row"><span>Waktu</span><span>{{ $tx->time }}</span></div>
    </div>

    @if($tx->customer_name)
        <div class="customer">
            <div class="nm">{{ $tx->customer_name }}</div>
            @if($tx->customer_phone)<div>Tlp: {{ $tx->customer_phone }}</div>@endif
        </div>
    @endif

    <div class="items">
        @foreach($tx->items as $i)
            <div class="item">
                <span class="nm">{{ $i->name }} ×{{ $i->qty }}</span>
                <span class="pr">{{ $currency }}{{ number_format($i->price * $i->qty, 0, ',', '.') }}</span>
            </div>
        @endforeach
    </div>

    <div class="divider"></div>

    <div class="total-row"><span>Subtotal</span><span>{{ $currency }}{{ number_format($subtotal, 0, ',', '.') }}</span></div>
    @if($tx->discount > 0)
        <div class="total-row"><span>Diskon</span><span>− {{ $currency }}{{ number_format($tx->discount, 0, ',', '.') }}</span></div>
    @endif
    @if($tx->tax > 0)
        <div class="total-row"><span>Pajak</span><span>{{ $currency }}{{ number_format($tx->tax, 0, ',', '.') }}</span></div>
    @endif
    <div class="total-row grand"><span>TOTAL BAYAR</span><span>{{ $currency }}{{ number_format($tx->total, 0, ',', '.') }}</span></div>

    <div class="pay">
        <div>Metode Pembayaran</div>
        <div class="method">
            @switch($tx->pay_method)
                @case('tunai') Tunai
                @case('qris') QRIS
                @case('transfer') Transfer
                @default {{ $tx->pay_method }}
            @endswitch
        </div>
    </div>

    <div class="footer">
        <div class="thanks">Terima Kasih!</div>
        <div>Transaksi telah berhasil dicatat</div>
        <div style="margin-top:6px;">—— Fynal Clean ——</div>
    </div>

    <button class="no-print" onclick="window.print()">🖨 Cetak Struk</button>
</body>
</html>
