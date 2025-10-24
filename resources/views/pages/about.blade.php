@extends('layouts.app')

@section('title', 'Tentang Kami - Aplikasi Sewa Gedung')

@section('content')
<div class="container py-4">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white text-center py-4 rounded-top">
            <h2 class="mb-0">Tentang Aplikasi Sewa Gedung Serbaguna</h2>
            <p class="lead mb-0 mt-2">Memudahkan Anda menemukan dan menyewa gedung terbaik.</p>
        </div>
        <div class="card-body p-5">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h4 class="text-primary mb-3">Visi Kami</h4>
                    <p class="text-muted">Menjadi platform penyewaan gedung serbaguna terkemuka yang menyediakan pilihan terlengkap dan pengalaman pemesanan yang tak tertandingi bagi setiap pengguna.</p>
                    <h4 class="text-primary mt-4 mb-3">Misi Kami</h4>
                    <ul class="list-unstyled text-muted">
                        <li><i class="fas fa-check-circle text-success me-2"></i> Menyediakan daftar gedung yang akurat dan terperinci.</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Menjamin proses pemesanan yang mudah dan transparan.</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Memberikan dukungan pelanggan yang responsif dan membantu.</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Terus berinovasi untuk memenuhi kebutuhan pengguna.</li>
                    </ul>
                </div>
                <div class="col-md-6 text-center">
                    <img src="https://placehold.co/400x300/a0d9e7/1e3b52?text=Tentang+Kami" alt="Tentang Kami" class="img-fluid rounded shadow">
                </div>
            </div>
            <hr class="my-5">
            <div class="text-center">
                <h4 class="text-primary mb-4">Mengapa Memilih Kami?</h4>
                <div class="row justify-content-center">
                    <div class="col-md-4 mb-4">
                        <i class="fas fa-check-double fa-3x text-success mb-3"></i>
                        <h5>Pilihan Luas</h5>
                        <p class="text-muted">Beragam pilihan gedung sesuai kebutuhan acara Anda.</p>
                    </div>
                    <div class="col-md-4 mb-4">
                        <i class="fas fa-hand-pointer fa-3x text-info mb-3"></i>
                        <h5>Proses Mudah</h5>
                        <p class="text-muted">Pemesanan dapat dilakukan dalam hitungan menit.</p>
                    </div>
                    <div class="col-md-4 mb-4">
                        <i class="fas fa-shield-alt fa-3x text-warning mb-3"></i>
                        <h5>Keamanan Terjamin</h5>
                        <p class="text-muted">Transaksi aman dengan sistem pembayaran terpercaya.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
