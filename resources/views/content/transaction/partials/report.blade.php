@extends('layouts/contentNavbarLayout')

@section('title', trns('Transactions Report'))

@section('content')

@php
    $adminImage = auth('admin')->user()->image;
    $imagePath = asset("assets/img/kaiadmin/icon.png");
@endphp

<h4 class="py-3 mb-4">
    <span class="text-muted fw-light">
        <a href="{{ route('dashboard-analytics') }}">{{ trns('Dashboard') }}</a> /
    </span> {{ trns('Transactions Report') }}
</h4>

<div class="mb-3 d-flex gap-2">
    <a href="#" class="btn btn-primary" id="printBtn">{{ trns('Print All') }}</a>
    <a href="{{ route('transactions.index') }}" class="btn btn-success">{{ trns('go_back') }}</a>
</div>

<div class="table-responsive" id="printArea">
    <div class="text-center mb-4">
        <img alt="{{ trns('admin_image') }}" src="{{ $imagePath }}" class="w-px-40 h-auto rounded-circle">
        <h2 class="mt-2">{{ trns("Elmulm") }}</h2>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>{{ trns('Teacher') }}</th>
                <th>{{ trns('Total') }}</th>
                <th>{{ trns('Commission') }}</th>
                <th>{{ trns('Commission Amount') }}</th>
                <th>{{ trns('Teacher Amount') }}</th>
                <th>{{ trns('Created At') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $transaction)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $transaction->teacher->name ?? '-' }}</td>
                <td>{{ number_format($transaction->total, 2) }}</td>
                <td>{{ number_format($transaction->commission, 2) }}%</td>
                <td>{{ number_format($transaction->commission_amount, 2) }}</td>
                <td>{{ number_format($transaction->teacher_amount, 2) }}</td>
                <td>{{ $transaction->created_at->format('Y-m-d') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">{{ trns('No transactions found') }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

<style>
.table th, .table td { vertical-align: middle !important; }
/* Print Only Specific Area */
@media print {
    body * { visibility: hidden; }
    #printArea, #printArea * { visibility: visible; }
    #printArea { position: absolute; top: 0; left: 0; width: 100%; font-family: Arial, sans-serif; }
    table { border-collapse: collapse; width: 100%; }
    table th, table td { border: 1px solid #000 !important; padding: 8px; }
    thead { background-color: #f2f2f2 !important; }
    .text-center { text-align: center; }
    img { max-width: 80px; height: auto; }
}
</style>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const printBtn = document.getElementById('printBtn');
    const printArea = document.getElementById('printArea');

    const imagePath = "{{ asset('assets/img/kaiadmin/icon.png') }}";

    printBtn.addEventListener('click', function(e) {
        e.preventDefault();

        let newWin = window.open('', '_blank', 'width=900,height=700');
        newWin.document.write(`
            <html>
            <head>
                <title>{{ trns('Transactions Report') }}</title>
                <link rel="stylesheet" href="{{ asset('assets/vendor/css/bootstrap.css') }}">
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    .text-center { text-align: center; }
                    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
                    table th, table td { border: 1px solid #000; padding: 8px; }
                    thead { background-color: #f2f2f2; }
                    img { max-width: 80px; height: auto; border-radius: 50%; }
                </style>
            </head>
            <body>
                <div class="text-center mb-4">
                    <img alt="{{ trns('admin_image') }}" src="${imagePath}" class="w-px-40 h-auto rounded-circle">
                </div>
                ${printArea.innerHTML}
            </body>
            </html>
        `);
        newWin.document.close();
        newWin.focus();
        newWin.print();
        newWin.close();
    });
});
</script>
