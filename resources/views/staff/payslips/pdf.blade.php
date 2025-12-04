<!DOCTYPE html>
<html>
<head>
    <title>Slip Gaji {{ $payslip->staff->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
        h2 { text-align: center; margin-bottom: 0; }
        .header { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Slip Gaji</h2>
        <p>{{ $payslip->staff->name }}</p>
        <p>Periode: {{ $payslip->payPeriod->name ?? '-' }}</p>
    </div>

    <table>
        <tr>
            <th>Detail</th>
            <th>Jumlah</th>
        </tr>
        <tr>
            <td>Gaji Pokok</td>
            <td>Rp {{ number_format($payslip->basic_salary,0,',','.') }}</td>
        </tr>
        <tr>
            <td>Total Tunjangan</td>
            <td>Rp {{ number_format($payslip->total_taxes,0,',','.') }}</td>
        </tr>
        <tr>
            <td>Total Potongan</td>
            <td>Rp {{ number_format($payslip->total_deductions,0,',','.') }}</td>
        </tr>
        <tr>
            <th>Gaji Bersih</th>
            <th>Rp {{ number_format($payslip->net_salary,0,',','.') }}</th>
        </tr>
    </table>

    <p>Status: {{ ucfirst($payslip->status) }}</p>
    <p>Tanggal Pembayaran: {{ $payslip->payment_date->format('d/m/Y') }}</p>
    <p>Catatan: {{ $payslip->notes ?? '-' }}</p>
</body>
</html>
