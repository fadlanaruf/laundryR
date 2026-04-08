@extends('layouts.app')

@section('title', 'Edit Order #' . $laundry->id . ' - Laundry3RZ')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    .font-cartoon { font-family: 'Quicksand', sans-serif; }
    
    .input-cartoon {
        border-width: 3px;
        transition: all 0.2s ease;
    }
    
    .input-cartoon:focus {
        border-color: #10b981;
        box-shadow: 4px 4px 0px #ecfdf5;
        transform: translate(-2px, -2px);
    }

    .btn-update {
        box-shadow: 0 6px 0 #059669;
    }
    
    .btn-update:active {
        transform: translateY(6px);
        box-shadow: none;
    }
</style>

<div class="max-w-2xl mx-auto px-4 py-8 font-cartoon text-slate-800">
    <div class="mb-10 text-center">
        <div class="inline-block p-4 bg-orange-100 rounded-3xl mb-4 rotate-3">
            <span class="text-4xl">✏️</span>
        </div>
        <h1 class="text-4xl font-black text-slate-900 tracking-tight">Edit Order #{{ $laundry->id }}</h1>
        <p class="text-orange-600 font-bold uppercase tracking-widest text-sm mt-2">Ada yang mau diubah, Bos?</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border-4 border-red-200 text-red-700 p-6 rounded-[2.5rem] mb-8 shadow-sm">
            <p class="font-black mb-2 flex items-center gap-2">
                <span>⚠️</span> Cek lagi datanya ya:
            </p>
            <ul class="list-disc list-inside font-bold text-sm opacity-80">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-8 md:p-12 rounded-[3.5rem] border-4 border-emerald-50 shadow-2xl relative overflow-hidden">
        <form method="POST" action="{{ route('admin.laundry.update', $laundry->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-8">
                <label for="user_id" class="block text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                    <span>👤</span> Pelanggan
                </label>
                <select 
                    id="user_id" 
                    name="user_id"
                    class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-50 rounded-2xl outline-none font-bold text-slate-400 cursor-not-allowed appearance-none"
                    required
                >
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ $laundry->user_id == $client->id ? 'selected' : '' }}>
                            {{ $client->name }} ({{ $client->no_hp }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-8">
                <label for="jenis_layanan" class="block text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                    <span>✨</span> Jenis Layanan
                </label>
                <select 
                    id="jenis_layanan" 
                    name="jenis_layanan"
                    class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 appearance-none"
                    required
                >
                    <option value="cuci" {{ $laundry->jenis_layanan == 'cuci' ? 'selected' : '' }}>🧺 Cuci (3rb/kg)</option>
                    <option value="gosok" {{ $laundry->jenis_layanan == 'gosok' ? 'selected' : '' }}>💨 Gosok (3rb/kg)</option>
                    <option value="cuci_gosok" {{ $laundry->jenis_layanan == 'cuci_gosok' ? 'selected' : '' }}>✨ Cuci & Gosok (5rb/kg)</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label for="berat" class="block text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                        <span>⚖️</span> Berat (Kg)
                    </label>
                    <input 
                        type="number" id="berat" name="berat" step="0.1" min="0.1"
                        class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700"
                        value="{{ old('berat', $laundry->berat) }}" required
                    >
                </div>
                <div>
                    <label for="harga" class="block text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                        <span>💰</span> Total Harga (Otomatis)
                    </label>
                    <input 
                        type="number" id="harga" name="harga" readonly
                        class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-100 rounded-2xl outline-none font-bold text-emerald-600"
                        value="{{ old('harga', $laundry->harga) }}"
                    >
                </div>
            </div>

            <hr class="border-2 border-dashed border-emerald-50 mb-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label for="metode_pembayaran" class="flex text-slate-700 font-black mb-3 ml-2 items-center gap-2">
                        <span>💳</span> Metode Pembayaran
                    </label>
                    <select 
                        id="metode_pembayaran" 
                        name="metode_pembayaran"
                        class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 appearance-none"
                    >
                        <option value="">-- Tidak ada --</option>
                        <option value="transfer" {{ $laundry->metode_pembayaran == 'transfer' ? 'selected' : '' }}>🏦 Transfer Bank</option>
                        <option value="tunai" {{ $laundry->metode_pembayaran == 'tunai' ? 'selected' : '' }}>💵 Tunai</option>
                    </select>
                </div>
                <div>
                    <label for="antar_jemput" class="flex text-slate-700 font-black mb-3 ml-2 items-center gap-2">
                        <span>🚗</span> Antar/Jemput
                    </label>
                    <select 
                        id="antar_jemput" 
                        name="antar_jemput"
                        class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 appearance-none"
                    >
                        <option value="">-- Tidak ada --</option>
                        <option value="antar" {{ $laundry->antar_jemput == 'antar' ? 'selected' : '' }}>📦 Antar</option>
                        <option value="jemput" {{ $laundry->antar_jemput == 'jemput' ? 'selected' : '' }}>🏠 Jemput</option>
                        <option value="ambil_sendiri" {{ $laundry->antar_jemput == 'ambil_sendiri' ? 'selected' : '' }}>🚶 Ambil Sendiri</option>
                    </select>
                </div>
            </div>

            <div class="mb-8" id="tanggal_jemput_container" style="display: {{ $laundry->antar_jemput == 'jemput' ? 'block' : 'none' }};">
                <label for="tanggal_jemput" class="flex text-slate-700 font-black mb-3 ml-2 items-center gap-2">
                    <span>📅</span> Tanggal Jemput
                </label>
                <input 
                    type="date" 
                    id="tanggal_jemput" 
                    name="tanggal_jemput"
                    class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700"
                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                    value="{{ old('tanggal_jemput', $laundry->tanggal_jemput?->format('Y-m-d')) }}"
                >

                <label for="jam_jemput" class="flex text-slate-700 font-black mb-3 ml-2 mt-4 items-center gap-2">
                    <span>🕐</span> Jam Jemput
                </label>
                <input 
                    type="time" 
                    id="jam_jemput" 
                    name="jam_jemput"
                    class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700"
                    value="{{ old('jam_jemput', $laundry->jam_jemput ?? '08:00') }}"
                >
            </div>

            <div class="mb-8">
                <label for="bukti_pembayaran" class="flex text-slate-700 font-black mb-3 ml-2 items-center gap-2">
                    <span>📸</span> Bukti Pembayaran
                </label>
                <input 
                    type="file" 
                    id="bukti_pembayaran" 
                    name="bukti_pembayaran"
                    accept="image/jpeg,image/png,image/jpg,image/gif"
                    class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-100 file:text-emerald-700 hover:file:bg-emerald-200"
                >
                @if($laundry->bukti_pembayaran)
                <p class="text-sm text-slate-500 mt-2 ml-2">
                    File saat ini: 
                    <a href="{{ asset('storage/' . $laundry->bukti_pembayaran) }}" target="_blank" class="text-emerald-600 hover:underline font-bold">👁️ Lihat bukti</a>
                </p>
                @endif
                <p class="text-sm text-slate-400 mt-1 ml-2">Upload foto bukti pembayaran (format: JPG, PNG, GIF - max 2MB)</p>
            </div>

            <div class="mb-8">
                <label for="status" class="flex text-slate-700 font-black mb-3 ml-2 items-center gap-2">
                    <span>🔄</span> Update Status
                </label>
                <select 
                    id="status" name="status"
                    class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-white rounded-2xl outline-none font-bold text-slate-700 appearance-none"
                    required
                >
                    <option value="menunggu" {{ $laundry->status == 'menunggu' ? 'selected' : '' }}>🕒 Menunggu</option>
                    <option value="proses" {{ $laundry->status == 'proses' ? 'selected' : '' }}>🔄 Sedang Diproses</option>
                    <option value="selesai" {{ $laundry->status == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                    <option value="diambil" {{ $laundry->status == 'diambil' ? 'selected' : '' }}>🧺 Sudah Diambil</option>
                </select>
            </div>

            <div class="mb-10">
                <label for="catatan" class="flex text-slate-700 font-black mb-3 ml-2 items-center gap-2">
                    <span>📌</span> Catatan Tambahan
                </label>
                <textarea 
                    id="catatan" name="catatan" rows="3"
                    class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 resize-none"
                >{{ old('catatan', $laundry->catatan) }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <button 
                    type="submit" 
                    class="btn-update flex-1 bg-emerald-500 text-white font-black py-5 px-8 rounded-3xl text-xl hover:bg-emerald-400 transition-all flex items-center justify-center gap-2"
                >
                    <span>💾</span> Simpan Perubahan
                </button>
                <a 
                    href="{{ route('admin.laundry.show', $laundry->id) }}" 
                    class="bg-slate-100 text-slate-500 font-black py-5 px-8 rounded-3xl text-xl hover:bg-slate-200 transition-all text-center"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const jenisLayanan = document.getElementById('jenis_layanan');
    const beratInput = document.getElementById('berat');
    const hargaInput = document.getElementById('harga');

    function hitungHarga() {
        const jenis = jenisLayanan.value;
        const berat = parseFloat(beratInput.value);

        if (!jenis || !berat || berat <= 0) {
            hargaInput.value = '';
            return;
        }

        let tarif = 0;
        if (jenis === 'cuci' || jenis === 'gosok') tarif = 3000;
        if (jenis === 'cuci_gosok') tarif = 5000;

        hargaInput.value = Math.round(tarif * berat);
    }

    // Jalankan saat pertama load
    hitungHarga();

    // Listener saat input berubah
    jenisLayanan.addEventListener('change', hitungHarga);
    beratInput.addEventListener('input', hitungHarga);

    // Conditional pickup date display
    const antarJemputSelect = document.getElementById('antar_jemput');
    const tanggalJemputContainer = document.getElementById('tanggal_jemput_container');
    const tanggalJemputInput = document.getElementById('tanggal_jemput');
    const jamJemputInput = document.getElementById('jam_jemput');

    function toggleTanggalJemput() {
        if (antarJemputSelect.value === 'jemput') {
            tanggalJemputContainer.style.display = 'block';
        } else {
            tanggalJemputContainer.style.display = 'none';
            tanggalJemputInput.value = '';
            jamJemputInput.value = '';
        }
    }

    if (antarJemputSelect) {
        antarJemputSelect.addEventListener('change', toggleTanggalJemput);
    }
</script>
@endsection