@extends('layouts.app')

@section('title', 'Buat Penyewaan Sepeda')

@section('content')
<div class="main-content">
    <header>
        <h1><i class="fas fa-plus-circle"></i> Buat Penyewaan Baru</h1>
        <p>Sewa sepeda untuk keperluan Anda</p>
    </header>

    <div class="card">
        <h3><i class="fas fa-bicycle"></i> Form Penyewaan Sepeda</h3>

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

        <form method="POST" action="{{ route('penyewaan.store') }}" id="rentalForm">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="sepeda_id">Pilih Sepeda <span class="text-danger">*</span></label>
                    <select id="sepeda_id" name="sepeda_id" required onchange="updatePrice()">
                        <option value="">-- Pilih Sepeda --</option>
                        @foreach($sepeda as $bike)
                            <option value="{{ $bike->id }}" data-tarif="{{ $bike->jenisSepeda->tarif_per_jam }}" {{ $bike->stok == 0 ? 'style="color: red;" disabled' : '' }}>
                                {{ $bike->nama_sepeda }} - {{ $bike->jenisSepeda->nama_jenis }} (Rp {{ number_format($bike->jenisSepeda->tarif_per_jam) }}/jam) - Stok: {{ $bike->stok }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="durasi_jam">Durasi Sewa (Jam) <span class="text-danger">*</span></label>
                    <select id="durasi_jam" name="durasi_jam" required onchange="calculateTotal()">
                        <option value="">-- Pilih Durasi --</option>
                        @for($i = 1; $i <= 24; $i++)
                            <option value="{{ $i }}">{{ $i }} Jam</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal_sewa">Tanggal Sewa <span class="text-danger">*</span></label>
                    <input type="date" id="tanggal_sewa" name="tanggal_sewa" value="{{ old('tanggal_sewa', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group">
                    <label for="jam_sewa">Jam Sewa <span class="text-danger">*</span></label>
                    <input type="time" id="jam_sewa" name="jam_sewa" value="{{ old('jam_sewa') }}" required>
                </div>
            </div>

            <!-- Price Summary -->
            <div class="card" style="margin-top: 20px; background: #f8f9fa;">
                <h4 style="margin-bottom: 15px; color: #4a5568;"><i class="fas fa-calculator"></i> Ringkasan Biaya</h4>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <div>
                        <label style="font-weight: 500; color: #718096;">Tarif per Jam:</label>
                        <p id="tarif-display" style="font-size: 16px; font-weight: 600; color: #2d3748;">Rp 0</p>
                    </div>

                    <div>
                        <label style="font-weight: 500; color: #718096;">Durasi:</label>
                        <p id="durasi-display" style="font-size: 16px; font-weight: 600; color: #2d3748;">0 Jam</p>
                    </div>

                    <div style="grid-column: 1 / -1;">
                        <label style="font-weight: 500; color: #718096;">Total Biaya:</label>
                        <p id="total-display" style="font-size: 20px; font-weight: 700; color: #667eea;">Rp 0</p>
                    </div>
                </div>
            </div>

            <div style="margin-top: 30px; padding: 20px; background: #e6fffa; border-radius: 10px; border-left: 4px solid #38b2ac;">
                <h5 style="color: #2c5530; margin-bottom: 10px;"><i class="fas fa-info-circle"></i> Informasi Penting</h5>
                <ul style="color: #2c5530; margin: 0; padding-left: 20px;">
                    <li>Sepeda harus dikembalikan sesuai waktu yang disepakati</li>
                    <li>Denda 50% dari tarif per jam untuk setiap jam keterlambatan</li>
                    <li>Pastikan kondisi sepeda baik saat pengembalian</li>
                    <li>Pembayaran dilakukan di tempat pengambilan sepeda</li>
                </ul>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 15px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i> Konfirmasi Penyewaan
                </button>

                <a href="{{ route('penyewaan.index') }}" class="btn btn-danger">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function updatePrice() {
    const select = document.getElementById('sepeda_id');
    const selectedOption = select.options[select.selectedIndex];
    const tarif = selectedOption.getAttribute('data-tarif') || 0;

    document.getElementById('tarif-display').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(tarif);
    calculateTotal();
}

function calculateTotal() {
    const select = document.getElementById('sepeda_id');
    const selectedOption = select.options[select.selectedIndex];
    const tarif = parseInt(selectedOption.getAttribute('data-tarif')) || 0;

    const durasiSelect = document.getElementById('durasi_jam');
    const durasi = parseInt(durasiSelect.value) || 0;

    const total = tarif * durasi;

    document.getElementById('durasi-display').textContent = durasi + ' Jam';
    document.getElementById('total-display').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updatePrice();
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
