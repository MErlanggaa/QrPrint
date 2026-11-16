@extends('layouts.admin')

@section('title', 'Sesuaikan Formulir Pendaftaran')
@section('page_title', 'Sesuaikan Formulir: ' . $event->title)

@section('top_actions')
    <a href="{{ route('public.register', $event->slug) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition flex items-center shadow-xs">
        <i class="fa-solid fa-arrow-up-right-from-square mr-1.5"></i> Lihat Formulir Publik
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Header & Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.events.index') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600 transition flex items-center">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar Kegiatan
        </a>
    </div>

    <!-- Info Guide Banner -->
    <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-4 text-xs text-indigo-950 flex items-start space-x-3">
        <i class="fa-solid fa-sliders text-indigo-600 text-base mt-0.5 shrink-0"></i>
        <div class="leading-relaxed">
            <strong>Penyesuaian Formulir Pendaftaran:</strong>
            Anda dapat menambah atau mengurangi kolom pendaftaran yang harus diisi peserta untuk kegiatan ini (seperti <em>Program Studi, Alamat, No WhatsApp, Instansi</em>, dll). Kolom yang Anda buat akan langsung muncul di halaman pendaftaran publik dan terekam di file Excel!
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Column: Current Form Fields (7 cols) -->
        <div class="lg:col-span-7 space-y-4">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Kolom Pendaftaran Saat Ini</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kolom yang aktif dan akan ditampilkan ke peserta.</p>
                    </div>
                    <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full border border-blue-200">
                        {{ $fields->count() + 2 }} Kolom Aktif
                    </span>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    <!-- Fixed Core Field: Nama Lengkap -->
                    <div class="p-4 bg-slate-50/80 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <span class="w-6 h-6 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-[10px]">
                                1
                            </span>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm">Nama Lengkap</h3>
                                <p class="text-[11px] text-slate-500">Key: <code class="bg-slate-200 px-1 rounded">name</code> &bull; Tipe: Teks Singkat</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                Wajib (Bawaan)
                            </span>
                        </div>
                    </div>

                    <!-- Fixed Core Field: Alamat Email -->
                    <div class="p-4 bg-slate-50/80 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <span class="w-6 h-6 rounded-full bg-indigo-600 text-white font-bold flex items-center justify-center text-[10px]">
                                2
                            </span>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm">Alamat Email</h3>
                                <p class="text-[11px] text-slate-500">Key: <code class="bg-slate-200 px-1 rounded">email</code> &bull; Tipe: Email (Unik 1x Daftar)</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                Wajib (Bawaan)
                            </span>
                        </div>
                    </div>

                    <!-- Dynamic Fields -->
                    @forelse($fields as $index => $field)
                        <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition">
                            <div class="flex items-center space-x-3">
                                <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-700 font-bold flex items-center justify-center text-[10px]">
                                    {{ $index + 3 }}
                                </span>
                                <div>
                                    <h4 class="font-bold text-slate-900 text-sm">{{ $field->label }}</h4>
                                    <div class="text-[11px] text-slate-500 flex flex-wrap gap-x-2 mt-0.5">
                                        <span>Key: <code class="bg-slate-100 px-1 rounded text-slate-700">{{ $field->field_name }}</code></span>
                                        <span>&bull;</span>
                                        <span>Tipe: <span class="capitalize font-semibold text-slate-700">{{ $field->field_type }}</span></span>
                                        @if($field->options)
                                            <span>&bull;</span>
                                            <span class="text-blue-600 italic">({{ count($field->parsed_options) }} Opsi)</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center space-x-3">
                                @if($field->is_required)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Wajib
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-500">
                                        Opsional
                                    </span>
                                @endif

                                <form action="{{ route('admin.events.fields.destroy', [$event, $field]) }}" method="POST" onsubmit="return confirm('Hapus kolom {{ $field->label }} dari formulir?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition" title="Hapus kolom">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-slate-400">
                            Belum ada kolom kustom tambahan. Formulir hanya meminta Nama Lengkap.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Add Field Form (5 cols) -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 sticky top-20">
                <h3 class="text-sm font-bold text-slate-900 mb-1 flex items-center">
                    <i class="fa-solid fa-plus-circle text-blue-600 mr-2 text-base"></i>
                    Tambah Kolom Pendaftaran
                </h3>
                <p class="text-xs text-slate-500 mb-5">
                    Buat kolom pengisian baru untuk formulir pendaftaran kegiatan ini.
                </p>

                <form action="{{ route('admin.events.fields.store', $event) }}" method="POST" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Label Kolom <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="label" required placeholder="Misal: Program Studi / Alamat"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs">
                    </div>

                    <div>
                        <label class="block font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Nama Variabel / Key <span class="text-[10px] font-normal text-slate-400">(otomatis jika kosong)</span>
                        </label>
                        <input type="text" name="field_name" placeholder="misal: prodi atau alamat"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Tipe Input <span class="text-rose-500">*</span>
                        </label>
                        <select name="field_type" id="fieldTypeSelect" onchange="toggleOptionsBox(this.value)"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="text">Teks Singkat (Text)</option>
                            <option value="select">Pilihan Menu Dropdown (Select)</option>
                            <option value="tel">Nomor Telepon / WhatsApp (Tel)</option>
                            <option value="email">Alamat Email</option>
                            <option value="number">Angka / Nominal (Number)</option>
                            <option value="textarea">Teks Panjang / Alamat Lengkap (Textarea)</option>
                        </select>
                    </div>

                    <!-- Dynamic Options Box for Select Dropdown -->
                    <div id="optionsBox" class="hidden">
                        <label class="block font-bold uppercase tracking-wider text-blue-700 mb-1">
                            Pilihan Dropdown <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="options" rows="3" placeholder="Pisahkan dengan tanda koma (,), contoh:&#10;Teknik Informatika, Sistem Informasi, Teknik Elektro"
                            class="w-full px-3.5 py-2 rounded-xl border border-blue-300 bg-blue-50/30 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        <p class="text-[10px] text-slate-400 mt-0.5">Ketik tiap pilihan dipisahkan dengan tanda koma.</p>
                    </div>

                    <div>
                        <label class="block font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Teks Contoh / Placeholder
                        </label>
                        <input type="text" name="placeholder" placeholder="Misal: Contoh: Jl. Melati No. 12"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="flex items-center cursor-pointer select-none">
                            <input type="checkbox" name="is_required" value="1" checked class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <span class="ml-2 font-semibold text-slate-800">Wajib Diisi oleh Peserta</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition flex items-center justify-center shadow-xs">
                            <i class="fa-solid fa-plus mr-1.5"></i> Tambahkan ke Formulir
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleOptionsBox(type) {
        const box = document.getElementById('optionsBox');
        if (type === 'select') {
            box.classList.remove('hidden');
        } else {
            box.classList.add('hidden');
        }
    }
</script>
@endpush

