@extends('layouts.app')

@section('title', 'Form Reservasi')

@section('content')
    <div class="mb-6">
        <nav class="text-sm text-gray-500 mb-2">
            <a href="{{ url('/') }}" class="hover:text-primary">Beranda</a>
            <span class="mx-1">></span>
            <a href="{{ url('/unit') }}" class="hover:text-primary">Katalog Unit</a>
            <span class="mx-1">></span>
            <span class="text-gray-700">Form Reservasi</span>
        </nav>
        <h1 class="text-2xl font-bold text-[#1F2937]">Form Reservasi</h1>
        <p class="text-sm text-gray-500 mt-1">Lengkapi detail pemesanan unit penginapan Anda.</p>
    </div>

    <form method="POST" action="{{ url('/reservasi') }}" id="reservasiForm" class="grid gap-6 lg:grid-cols-3">
        @csrf
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-[#1F2937] mb-4">Detail Reservasi</h2>

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2">Pilih Unit</label>
                    <div class="grid sm:grid-cols-2 gap-3" id="unitList">
                        @foreach($unit as $u)
                            @php $checked = in_array($u->id, old('units', $selectedUnits ?? [])); @endphp
                            <label class="unit-card cursor-pointer border rounded-xl p-3 flex items-center gap-3 transition {{ $checked ? 'bg-[#EEF3FF] border-primary' : 'bg-white border-gray-200' }}">
                                <input type="checkbox" name="units[]" value="{{ $u->id }}" class="hidden unit-checkbox"
                                    data-tarif="{{ $u->tarif_per_hari }}" data-kapasitas="{{ $u->kapasitas }}" data-nama="{{ $u->nama_unit }}"
                                    {{ $checked ? 'checked' : '' }}>
                                <span class="w-5 h-5 rounded border flex items-center justify-center {{ $checked ? 'bg-primary border-primary text-white' : 'border-gray-300' }}">
                                    @if($checked)
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    @endif
                                </span>
                                <span class="flex-1">
                                    <span class="block font-medium text-sm">{{ $u->nama_unit }}</span>
                                    <span class="block text-xs text-gray-500">Rp {{ number_format($u->tarif_per_hari, 0, ',', '.') }} / hari</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Tanggal Masuk <span class="text-red-500">*</span></label>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk') }}" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tanggal Keluar <span class="text-red-500">*</span></label>
                        <input type="date" id="tanggal_keluar" name="tanggal_keluar" value="{{ old('tanggal_keluar') }}" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Jumlah Orang <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah_orang" value="{{ old('jumlah_orang', 1) }}" min="1" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Keperluan <span class="text-red-500">*</span></label>
                    <select name="keperluan" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5" required>
                        <option value="menginap" {{ old('keperluan')=='menginap'?'selected':'' }}>Menginap</option>
                        <option value="camping" {{ old('keperluan')=='camping'?'selected':'' }}>Camping</option>
                        <option value="ibadah" {{ old('keperluan')=='ibadah'?'selected':'' }}>Ibadah</option>
                        <option value="pertemuan" {{ old('keperluan')=='pertemuan'?'selected':'' }}>Pertemuan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Catatan <span class="text-gray-400 text-xs">(opsional)</span></label>
                    <textarea name="catatan" rows="3" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5">{{ old('catatan') }}</textarea>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-20">
                <h2 class="text-lg font-semibold text-[#1F2937] mb-4">Ringkasan Pemesanan</h2>
                <div id="summaryUnits" class="space-y-2 mb-4 text-sm text-gray-600">
                    <p class="text-gray-400">Belum ada unit dipilih.</p>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-[#F0F4FF] rounded-lg p-3">
                        <p class="text-xs text-gray-500">Durasi</p>
                        <p class="font-semibold"><span id="durasi">0</span> hari</p>
                    </div>
                    <div class="bg-[#F0F4FF] rounded-lg p-3">
                        <p class="text-xs text-gray-500">Rentang</p>
                        <p class="font-semibold text-xs" id="rentang">-</p>
                    </div>
                </div>

                <div class="mb-3">
                    <p class="text-xs text-gray-500">Total biaya</p>
                    <p class="text-2xl font-bold text-primary">Rp <span id="total_biaya">0</span></p>
                </div>

                <div id="availBox" class="mb-4 text-sm">
                    <span id="availText" class="text-gray-400">Pilih tanggal dan unit.</span>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg font-medium hover:bg-primary-dark">Kirim Reservasi</button>
                <p class="text-xs text-gray-500 text-center mt-2">Reservasi akan diverifikasi oleh pengelola.</p>
            </div>
        </div>
    </form>

    <script>
        function formatRp(n) {
            return n.toLocaleString('id-ID');
        }
        function hitung() {
            const masuk = document.getElementById('tanggal_masuk').value;
            const keluar = document.getElementById('tanggal_keluar').value;
            let hari = 0;
            if (masuk && keluar) {
                const d1 = new Date(masuk);
                const d2 = new Date(keluar);
                hari = Math.max(1, Math.round((d2 - d1) / 86400000) + 1);
            }
            const checkboxes = document.querySelectorAll('.unit-checkbox:checked');
            let totalTarif = 0;
            let kapasitas = 0;
            const summary = document.getElementById('summaryUnits');
            summary.innerHTML = '';
            if (checkboxes.length === 0) {
                summary.innerHTML = '<p class="text-gray-400">Belum ada unit dipilih.</p>';
            }
            checkboxes.forEach(function (cb) {
                const tarif = parseFloat(cb.dataset.tarif);
                totalTarif += tarif;
                kapasitas += parseInt(cb.dataset.kapasitas);
                const sub = tarif * (hari || 1);
                const p = document.createElement('div');
                p.className = 'flex justify-between gap-2';
                p.innerHTML = '<span>' + cb.dataset.nama + '</span><span>Rp ' + formatRp(tarif) + ' x ' + (hari || 0) + '</span>';
                summary.appendChild(p);
            });
            const total = totalTarif * (hari || 0);
            document.getElementById('durasi').textContent = hari || 0;
            document.getElementById('total_biaya').textContent = formatRp(total);
            const rentang = (masuk && keluar) ? (new Date(masuk).toLocaleDateString('id-ID', {day:'2-digit',month:'short',year:'numeric'}) + ' - ' + new Date(keluar).toLocaleDateString('id-ID', {day:'2-digit',month:'short',year:'numeric'})) : '-';
            document.getElementById('rentang').textContent = rentang;

            // availability indicator
            const availText = document.getElementById('availText');
            const availBox = document.getElementById('availBox');
            if (!masuk || !keluar || checkboxes.length === 0) {
                availText.textContent = 'Pilih tanggal dan unit.';
                availText.className = 'text-gray-400';
            } else if (new Date(keluar) < new Date(masuk)) {
                availText.textContent = 'Unit tidak tersedia';
                availText.className = 'text-red-600 font-medium';
            } else {
                availText.textContent = 'Unit tersedia pada tanggal tersebut';
                availText.className = 'text-green-600 font-medium';
            }
        }

        // checkbox card toggle
        document.querySelectorAll('.unit-card').forEach(function (card) {
            const cb = card.querySelector('.unit-checkbox');
            const box = card.querySelector('span.w-5');
            cb.addEventListener('change', function () {
                if (cb.checked) {
                    card.classList.add('bg-[#EEF3FF]', 'border-primary');
                    card.classList.remove('bg-white', 'border-gray-200');
                    box.classList.add('bg-primary', 'border-primary', 'text-white');
                    box.classList.remove('border-gray-300');
                    box.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>';
                } else {
                    card.classList.remove('bg-[#EEF3FF]', 'border-primary');
                    card.classList.add('bg-white', 'border-gray-200');
                    box.classList.remove('bg-primary', 'border-primary', 'text-white');
                    box.classList.add('border-gray-300');
                    box.innerHTML = '';
                }
                hitung();
            });
        });

        document.getElementById('tanggal_masuk').addEventListener('change', hitung);
        document.getElementById('tanggal_keluar').addEventListener('change', hitung);
        hitung();
    </script>
@endsection