@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Pembayaran</h3>

    <div class="card">
        <div class="card-body">
            <p><strong>Mobil:</strong> {{ $transaksi->mobil->nama_mobil }}</p>
            <p><strong>Total Bayar:</strong> Rp {{ number_format($transaksi->total_harga) }}</p>

            <form action="{{ route('pembayaran.store') }}" method="POST">
                @csrf
                <input type="hidden" name="transaksi_id" value="{{ $transaksi->id }}">

                <button type="submit" class="btn btn-success">
                    Konfirmasi Bayar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection