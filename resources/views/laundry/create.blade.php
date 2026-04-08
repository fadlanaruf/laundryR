@extends('layouts.app')

@section('title', 'Input Order Baru - Laundry3RZ')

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

    .btn-create {
        box-shadow: 0 6px 0 #059669;
    }
    
    .btn-create:active {
        transform: translateY(6px);
        box-shadow: none;
    }
</style>

<div class="max-w-2xl mx-auto px-4 py-8 font-cartoon">
    <div class="mb-10 text-center">
        <div class="inline-block p-4 bg-emerald-100 rounded-3xl mb-4 rotate-3">
            <span class="text-4xl">📝</span>
        </div>
        <h1 class="text-4xl font-black text-slate-900 tracking-tight">Input Order Baru</h1>
        <p class="text-emerald-600 font-bold uppercase tracking-widest text-sm mt-2">Pastikan semua data sudah benar ya!</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border-4 border-red-200 text-red-700 p-6 rounded-[2.5rem] mb-8 shadow-sm">
            <p class="font-black mb-2 flex items-center gap-2">
                <span>⚠️</span> Ups! Ada yang kurang:
            </p>
            <ul class="list-disc list-inside font-bold text-sm opacity-80">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-8 md:p-12 rounded-[3rem] border-4 border-emerald-50 shadow-2xl relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-50 rounded-full opacity-50"></div>
        
        <form method="POST" action="{{ auth()->user()->isAdmin() ? route('admin.laundry.store') : route('laundry.store') }}" enctype="multipart/form-data" class="relative z-10">
            @csrf

            @if(auth()->user()->isAdmin())
                <!-- ADMIN FORM -->
                <div class="mb-8">
                    <label for="user_id" class="text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                        <span>👤</span> Pilih Pelanggan
                    </label>
                    <select 
                        id="user_id" 
                        name="user_id"
                        class="input-cartoon w-full px-6 py-4 border-emerald-100 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 appearance-none"
                        required
                    >
                        <option value="">-- Siapa yang cuci? --</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('user_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }} ({{ $client->no_hp }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-8">
                    <label for="jenis_layanan" class="text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                        <span>✨</span> Jenis Layanan
                    </label>
                    <select 
                        id="jenis_layanan" 
                        name="jenis_layanan"
                        class="input-cartoon w-full px-6 py-4 border-emerald-100 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 appearance-none"
                        required
                    >
                        <option value="">-- Pilih Layanan --</option>
                        <option value="cuci" {{ old('jenis_layanan') == 'cuci' ? 'selected' : '' }}>🧺 Cuci</option>
                        <option value="gosok" {{ old('jenis_layanan') == 'gosok' ? 'selected' : '' }}>👔 Gosok</option>
                        <option value="cuci_gosok" {{ old('jenis_layanan') == 'cuci_gosok' ? 'selected' : '' }}>🧺👔 Cuci dan Gosok</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label for="berat" class="text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                            <span>⚖️</span> Berat (Kg)
                        </label>
                        <input 
                            type="number" 
                            id="berat" 
                            name="berat"
                            step="0.1"
                            min="0.1"
                            class="input-cartoon w-full px-6 py-4 border-emerald-100 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700"
                            placeholder="Contoh: 2.5"
                            value="{{ old('berat') }}"
                            required
                        >
                    </div>
                    <div>
                        <label for="harga" class="text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                            <span>💰</span> Total Harga
                        </label>
                        <input 
                            type="number" 
                            id="harga" 
                            name="harga"
                            min="0"
                            readonly
                            class="input-cartoon w-full px-6 py-4 border-emerald-100 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700"
                            placeholder="Harga akan muncul otomatis"
                            value="{{ old('harga') }}"
                        >
                    </div>
                </div>

            @else
                <!-- KLIEN FORM (Simplified) -->
                <div class="mb-8">
                    <label for="jenis_layanan" class="text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                        <span>✨</span> Jenis Layanan
                    </label>
                    <select 
                        id="jenis_layanan" 
                        name="jenis_layanan"
                        class="input-cartoon w-full px-6 py-4 border-emerald-100 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 appearance-none"
                        required
                    >
                        <option value="">-- Pilih Layanan --</option>
                        <option value="cuci" {{ old('jenis_layanan') == 'cuci' ? 'selected' : '' }}>🧺 Cuci</option>
                        <option value="gosok" {{ old('jenis_layanan') == 'gosok' ? 'selected' : '' }}>👔 Gosok</option>
                        <option value="cuci_gosok" {{ old('jenis_layanan') == 'cuci_gosok' ? 'selected' : '' }}>🧺👔 Cuci dan Gosok</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label for="metode_pembayaran" class="text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                            <span>💳</span> Metode Pembayaran
                        </label>
                        <select 
                            id="metode_pembayaran" 
                            name="metode_pembayaran"
                            class="input-cartoon w-full px-6 py-4 border-emerald-100 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 appearance-none"
                            required
                        >
                            <option value="">-- Pilih Metode --</option>
                            <option value="transfer" {{ old('metode_pembayaran') == 'transfer' ? 'selected' : '' }}>🏦 Transfer Bank</option>
                            <option value="tunai" {{ old('metode_pembayaran') == 'tunai' ? 'selected' : '' }}>💵 Tunai</option>
                        </select>
                    </div>
                    <div>
                        <label for="antar_jemput" class="text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                            <span>🚗</span> Antar/Jemput
                        </label>
                        <select 
                            id="antar_jemput" 
                            name="antar_jemput"
                            class="input-cartoon w-full px-6 py-4 border-emerald-100 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 appearance-none"
                            required
                        >
                            <option value="">-- Pilih Opsi --</option>
                            <option value="antar" {{ old('antar_jemput') == 'antar' ? 'selected' : '' }}>📦 Antar (Kami yang antar)</option>
                            <option value="jemput" {{ old('antar_jemput') == 'jemput' ? 'selected' : '' }}>🏠 Jemput (Kami yang jemput)</option>
                            <option value="ambil_sendiri" {{ old('antar_jemput') == 'ambil_sendiri' ? 'selected' : '' }}>🚶 Ambil Sendiri</option>
                        </select>
                    </div>
                </div>

                <div id="tanggal_jemput_container" class="mb-8" style="display: none;">
                    <label for="tanggal_jemput" class="text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                        <span>📅</span> Tanggal Jemput
                    </label>
                    <input 
                        type="date" 
                        id="tanggal_jemput" 
                        name="tanggal_jemput"
                        class="input-cartoon w-full px-6 py-4 border-emerald-100 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700"
                        min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                        value="{{ old('tanggal_jemput') }}"
                    >

                    <label for="jam_jemput" class="text-slate-700 font-black mb-3 ml-2 mt-4 flex items-center gap-2">
                        <span>🕐</span> Jam Jemput
                    </label>
                    <input 
                        type="time" 
                        id="jam_jemput" 
                        name="jam_jemput"
                        class="input-cartoon w-full px-6 py-4 border-emerald-100 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700"
                        value="{{ old('jam_jemput', '08:00') }}"
                    >
                </div>

                <div class="mb-8">
                    <label for="bukti_pembayaran" class="text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                        <span>📸</span> Bukti Pembayaran (Opsional)
                    </label>
                    <input 
                        type="file" 
                        id="bukti_pembayaran" 
                        name="bukti_pembayaran"
                        accept="image/jpeg,image/png,image/jpg,image/gif"
                        class="input-cartoon w-full px-6 py-4 border-emerald-100 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-100 file:text-emerald-700 hover:file:bg-emerald-200"
                    >
                    <p class="text-sm text-slate-500 mt-2 ml-2">Upload foto bukti pembayaran (format: JPG, PNG, GIF - max 2MB)</p>
                </div>
            @endif

            <div class="mb-10">
                <label for="catatan" class="text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                    <span>📌</span> Catatan Khusus
                </label>
                <textarea 
                    id="catatan" 
                    name="catatan"
                    rows="3"
                    class="input-cartoon w-full px-6 py-4 border-emerald-100 bg-emerald-50/30 rounded-2xl outline-none font-bold text-slate-700 resize-none"
                    placeholder="Contoh: Jangan pake pewangi mawar, atau jemur digantung."
                >{{ old('catatan') }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <button 
                    type="submit" 
                    class="btn-create flex-1 bg-emerald-500 text-white font-black py-5 px-8 rounded-3xl text-xl hover:bg-emerald-400 transition-all flex items-center justify-center gap-2"
                >
                    <span>🚀</span> Buat Orderan!
                </button>
                <a 
                    href="{{ auth()->user()->isAdmin() ? route('admin.laundry.index') : route('laundry.index') }}" 
                    class="bg-slate-100 text-slate-500 font-black py-5 px-8 rounded-3xl text-xl hover:bg-slate-200 transition-all text-center"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Admin price calculation script
    const adminPanel = document.querySelector('form').innerHTML.includes('Pilih Pelanggan');
    
    if (adminPanel) {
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

        jenisLayanan.addEventListener('change', hitungHarga);
        beratInput.addEventListener('input', hitungHarga);
    } else {
        // Klien form: show/hide tanggal_jemput based on antar_jemput selection
        const antarJemputSelect = document.getElementById('antar_jemput');
        const tanggalJemputContainer = document.getElementById('tanggal_jemput_container');
        const tanggalJemputInput = document.getElementById('tanggal_jemput');
        const jamJemputInput = document.getElementById('jam_jemput');

        function toggleTanggalJemput() {
            if (antarJemputSelect.value === 'jemput') {
                tanggalJemputContainer.style.display = 'block';
                tanggalJemputInput.required = true;
                jamJemputInput.required = true;
            } else {
                tanggalJemputContainer.style.display = 'none';
                tanggalJemputInput.required = false;
                jamJemputInput.required = false;
                tanggalJemputInput.value = '';
                jamJemputInput.value = '';
            }
        }

        antarJemputSelect.addEventListener('change', toggleTanggalJemput);
        // Check on page load in case of form errors
        toggleTanggalJemput();
    }
</script>
@endsection