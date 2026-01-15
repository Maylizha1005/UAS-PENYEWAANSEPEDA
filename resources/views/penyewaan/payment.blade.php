@extends('layouts.app')

@section('title', 'Pembayaran Penyewaan')

@section('content')
<div class="main-content">
    <header>
        <h1><i class="fas fa-credit-card"></i> Pembayaran Penyewaan Sepeda</h1>
        <p>Lengkapi pembayaran untuk mengaktifkan penyewaan Anda</p>
    </header>

    <div class="card">
        <h3><i class="fas fa-receipt"></i> Detail Pembayaran</h3>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card" style="margin-bottom: 20px; background: #f8f9fa;">
            <h4 style="margin-bottom: 15px; color: #4a5568;"><i class="fas fa-info-circle"></i> Informasi Penyewaan</h4>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <label style="font-weight: 500; color: #718096;">Kode Transaksi:</label>
                    <p style="font-size: 16px; font-weight: 600; color: #2d3748;">{{ $penyewaan->kode_transaksi }}</p>
                </div>

                <div>
                    <label style="font-weight: 500; color: #718096;">Sepeda:</label>
                    <p style="font-size: 16px; font-weight: 600; color: #2d3748;">{{ $penyewaan->sepeda->nama_sepeda }}</p>
                </div>

                <div>
                    <label style="font-weight: 500; color: #718096;">Tanggal Sewa:</label>
                    <p style="font-size: 16px; font-weight: 600; color: #2d3748;">{{ $penyewaan->tanggal_sewa->format('d/m/Y') }} {{ $penyewaan->jam_sewa }}</p>
                </div>

                <div>
                    <label style="font-weight: 500; color: #718096;">Durasi:</label>
                    <p style="font-size: 16px; font-weight: 600; color: #2d3748;">{{ $penyewaan->durasi_jam }} Jam</p>
                </div>

                <div style="grid-column: 1 / -1;">
                    <label style="font-weight: 500; color: #718096;">Total Pembayaran:</label>
                    <p style="font-size: 20px; font-weight: 700; color: #667eea;">Rp {{ number_format($penyewaan->total_bayar) }}</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('penyewaan.process-payment', $penyewaan) }}">
            @csrf

            <div class="form-group">
                <label for="payment_method">Metode Pembayaran <span class="text-danger">*</span></label>
                <select id="payment_method" name="payment_method" required>
                    <option value="">-- Pilih Metode Pembayaran --</option>
                    <option value="cash">Tunai (Bayar di Tempat)</option>
                    <option value="transfer">Transfer Bank</option>
                </select>
            </div>

            <div id="transfer-details" style="display: none; margin-top: 20px; padding: 20px; background: #e6fffa; border-radius: 10px; border-left: 4px solid #38b2ac;">
                <h5 style="color: #2c5530; margin-bottom: 10px;"><i class="fas fa-university"></i> Informasi Transfer</h5>
                <p style="color: #2c5530; margin: 0;"><strong>Bank:</strong> BCA</p>
                <p style="color: #2c5530; margin: 0;"><strong>No. Rekening:</strong> 1234567890</p>
                <p style="color: #2c5530; margin: 0;"><strong>Atas Nama:</strong> PT. Penyewaan Sepeda</p>
                <p style="color: #2c5530; margin: 5px 0 0 0; font-size: 14px;">*Kirim bukti transfer ke admin setelah transfer</p>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 15px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i> Konfirmasi Pembayaran
                </button>

                <a href="{{ route('penyewaan.index') }}" class="btn btn-danger">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('payment_method').addEventListener('change', function() {
    const transferDetails = document.getElementById('transfer-details');
    if (this.value === 'transfer') {
        transferDetails.style.display = 'block';
    } else {
        transferDetails.style.display = 'none';
    }
});
</script>

<style>
.text-danger {
    color: #e53e3e;
}

.card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.card h4 {
    color: #4a5568;
    margin-bottom: 20px;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}
</style>
@endsection
