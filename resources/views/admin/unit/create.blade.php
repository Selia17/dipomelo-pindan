@extends('layouts.admin')

@section('title', 'Tambah Unit')

@section('content')
    <div class="mb-6">
        <nav class="text-sm text-gray-500 mb-2">
            <a href="{{ url('/admin/unit') }}" class="hover:text-primary">Data Unit</a>
            <span class="mx-1">></span>
            <span class="text-gray-700">Tambah Unit</span>
        </nav>
        <h1 class="text-2xl font-bold text-[#1F2937]">Tambah Unit</h1>
        <p class="text-sm text-gray-500 mt-1">Lengkapi informasi unit penginapan baru.</p>
    </div>

    <div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-[#1F2937] mb-4">Informasi & Spesifikasi Unit</h2>
        <form method="POST" action="{{ url('/admin/unit') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Kode Unit <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_unit" value="{{ old('kode_unit') }}" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5" required>
                    <p class="text-xs text-gray-400 mt-1">Kode unik unit, contoh TNG-001.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Unit <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_unit" value="{{ old('nama_unit') }}" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5" required>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Jenis <span class="text-red-500">*</span></label>
                    <select name="jenis" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5" required>
                        <option value="tongkonan" {{ old('jenis')=='tongkonan'?'selected':'' }}>Tongkonan</option>
                        <option value="alang" {{ old('jenis')=='alang'?'selected':'' }}>Alang</option>
                        <option value="villa" {{ old('jenis')=='villa'?'selected':'' }}>Villa</option>
                        <option value="camping" {{ old('jenis')=='camping'?'selected':'' }}>Camping</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kapasitas <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="kapasitas" value="{{ old('kapasitas', 1) }}" min="1" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 pr-16" required>
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-gray-500">orang</span>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tarif per hari <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500">Rp</span>
                    <input type="number" step="0.01" name="tarif_per_hari" value="{{ old('tarif_per_hari', 0) }}" class="w-full rounded-lg bg-[#EEF3FF] border-0 pl-10 pr-4 py-2.5" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Status Ketersediaan <span class="text-red-500">*</span></label>
                <div class="grid sm:grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="aktif" class="hidden status-radio" {{ old('status','aktif')=='aktif'?'checked':'' }}>
                        <div class="status-card border rounded-xl p-3 flex items-center gap-2 {{ old('status','aktif')=='aktif' ? 'bg-[#EEF3FF] border-primary' : 'border-gray-200' }}">
                            <span class="w-4 h-4 rounded-full border-2 {{ old('status','aktif')=='aktif' ? 'border-primary' : 'border-gray-300' }} flex items-center justify-center">
                                @if(old('status','aktif')=='aktif')<span class="w-2 h-2 rounded-full bg-primary"></span>@endif
                            </span>
                            <span class="text-sm font-medium">Aktif</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="nonaktif" class="hidden status-radio" {{ old('status')=='nonaktif'?'checked':'' }}>
                        <div class="status-card border rounded-xl p-3 flex items-center gap-2 {{ old('status')=='nonaktif' ? 'bg-[#EEF3FF] border-primary' : 'border-gray-200' }}">
                            <span class="w-4 h-4 rounded-full border-2 {{ old('status')=='nonaktif' ? 'border-primary' : 'border-gray-300' }} flex items-center justify-center">
                                @if(old('status')=='nonaktif')<span class="w-2 h-2 rounded-full bg-primary"></span>@endif
                            </span>
                            <span class="text-sm font-medium">Nonaktif</span>
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Foto Unit</label>
                <div id="dropzone" class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer hover:border-primary transition">
                    <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p class="text-sm text-gray-600">Klik atau seret file untuk mengunggah</p>
                    <p class="text-xs text-gray-400 mt-1">Format JPG/PNG, maks 2 MB</p>
                    <input type="file" name="foto" id="fotoInput" accept="image/*" class="hidden">
                    <img id="fotoPreview" class="mt-3 mx-auto h-24 rounded-lg hidden" alt="preview">
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-primary text-white px-5 py-2.5 rounded-lg font-medium hover:bg-primary-dark">Simpan Unit</button>
                <a href="{{ url('/admin/unit') }}" class="px-5 py-2.5 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const dropzone = document.getElementById('dropzone');
            const input = document.getElementById('fotoInput');
            const preview = document.getElementById('fotoPreview');
            dropzone.addEventListener('click', function () { input.click(); });
            dropzone.addEventListener('dragover', function (e) { e.preventDefault(); dropzone.classList.add('border-primary'); });
            dropzone.addEventListener('dragleave', function () { dropzone.classList.remove('border-primary'); });
            dropzone.addEventListener('drop', function (e) {
                e.preventDefault();
                dropzone.classList.remove('border-primary');
                if (e.dataTransfer.files.length) {
                    input.files = e.dataTransfer.files;
                    showPreview(input.files[0]);
                }
            });
            input.addEventListener('change', function () {
                if (input.files.length) showPreview(input.files[0]);
            });
            function showPreview(file) {
                const reader = new FileReader();
                reader.onload = function (e) { preview.src = e.target.result; preview.classList.remove('hidden'); };
                reader.readAsDataURL(file);
            }

            // status radio toggle
            document.querySelectorAll('.status-radio').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    document.querySelectorAll('.status-card').forEach(function (card) {
                        card.classList.remove('bg-[#EEF3FF]', 'border-primary');
                        card.classList.add('border-gray-200');
                        const dot = card.querySelector('span.w-2');
                        if (dot) dot.remove();
                        const ring = card.querySelector('span.w-4');
                        if (ring) { ring.classList.remove('border-primary'); ring.classList.add('border-gray-300'); }
                    });
                    const card = radio.parentElement.querySelector('.status-card');
                    card.classList.add('bg-[#EEF3FF]', 'border-primary');
                    card.classList.remove('border-gray-200');
                    const ring = card.querySelector('span.w-4');
                    if (ring) { ring.classList.add('border-primary'); ring.classList.remove('border-gray-300'); ring.innerHTML = '<span class="w-2 h-2 rounded-full bg-primary"></span>'; }
                });
            });
        })();
    </script>
@endsection