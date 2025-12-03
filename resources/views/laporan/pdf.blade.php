<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan PDF</title>
    <style>
        body { font-family: sans-serif; }
        .title { text-align: center; font-size: 20px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px; }
    </style>
</head>
<body>

<div class="title">Laporan Keuangan Kas RT</div>

<table border="1">
    <tr>
        <td><strong>Total Pemasukan</strong></td>
        <td>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td><strong>Total Pengeluaran</strong></td>
        <td>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td><strong>Saldo Saat Ini</strong></td>
        <td>Rp {{ number_format($saldo, 0, ',', '.') }}</td>
    </tr>
</table>

</body>
</html>
