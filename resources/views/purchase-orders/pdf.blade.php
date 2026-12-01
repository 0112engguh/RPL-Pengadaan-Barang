<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $purchaseOrder['po_number'] }}</title>
<style>
    body { font-family: "Helvetica Neue", Arial, sans-serif; color: #17130F; font-size: 12px; margin: 24px; }
    .head { border-bottom: 3px solid #17130F; padding-bottom: 10px; margin-bottom: 16px; }
    .head h1 { font-size: 20px; margin: 0; }
    .head .company { font-size: 11px; color: #8B735E; margin-top: 4px; }
    .title { font-size: 16px; font-weight: bold; margin: 12px 0 4px; }
    .meta td { padding: 2px 8px 2px 0; vertical-align: top; }
    .meta .label { color: #8B735E; width: 130px; }
    table.items { width: 100%; border-collapse: collapse; margin-top: 14px; }
    table.items th, table.items td { border: 1px solid #E9DDCE; padding: 6px 8px; text-align: left; }
    table.items th { background: #FFE6C8; font-size: 11px; }
    .right { text-align: right; }
    .total-row td { font-weight: bold; background: #FCF3E8; }
    .note { margin-top: 14px; color: #8B735E; font-size: 11px; }
    .signature { margin-top: 40px; width: 100%; }
    .signature td { text-align: center; width: 50%; font-size: 11px; }
</style>
</head>
<body>
    <div class="head">
        <h1>{{ $company['name'] }}</h1>
        <div class="company">{{ $company['address'] }}</div>
    </div>

    <div class="title">PURCHASE ORDER — {{ $purchaseOrder['po_number'] }}</div>

    <table class="meta">
        <tr><td class="label">Nomor PR</td><td>{{ $purchaseOrder['pr_number'] }}</td></tr>
        <tr><td class="label">Vendor</td><td>{{ $purchaseOrder['vendor'] }}</td></tr>
        <tr><td class="label">Kontak Vendor</td><td>{{ $purchaseOrder['vendor_contact'] }}{{ $purchaseOrder['vendor_phone'] ? ' — '.$purchaseOrder['vendor_phone'] : '' }}</td></tr>
        <tr><td class="label">Alamat Vendor</td><td>{{ $purchaseOrder['vendor_address'] }}</td></tr>
        <tr><td class="label">Tanggal PO</td><td>{{ $purchaseOrder['created_at'] }}</td></tr>
        <tr><td class="label">Diharapkan Tiba</td><td>{{ $purchaseOrder['expected_date'] ?? '-' }}</td></tr>
        <tr><td class="label">Alamat Kirim</td><td>{{ $purchaseOrder['delivery_address'] }}</td></tr>
        <tr><td class="label">Dibuat Oleh</td><td>{{ $purchaseOrder['created_by'] }}</td></tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Kode</th><th>Nama Barang</th><th class="right">Qty</th><th>Satuan</th><th class="right">Harga</th><th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchaseOrder['items'] as $item)
                <tr>
                    <td>{{ $item['code'] }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td class="right">{{ $item['quantity'] }}</td>
                    <td>{{ $item['unit'] }}</td>
                    <td class="right">Rp {{ number_format((float) $item['price'], 2, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format((float) $item['subtotal'], 2, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5" class="right">Total</td>
                <td class="right">Rp {{ number_format((float) $purchaseOrder['total_amount'], 2, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    @if ($purchaseOrder['delivery_note'])
        <p class="note">Catatan pengiriman: {{ $purchaseOrder['delivery_note'] }}</p>
    @endif

    <table class="signature">
        <tr>
            <td>Staff Pengadaan<br><br><br><br>__________________________</td>
            <td>Pihak Vendor<br><br><br><br>__________________________</td>
        </tr>
    </table>
</body>
</html>
