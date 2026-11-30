@extends('layouts.app')

@section('title', 'Pendaftaran - SNMIP 2026')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">

    <!-- Card Container -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        
        <!-- Official Header Artwork from Reference Image -->
        <div class="border-b border-slate-200 bg-[#f9b233]">
            <img src="{{ asset('images/badge_header.png') }}" alt="SNMIP 2026 Banner" class="w-full h-auto object-cover block">
        </div>

        <!-- Event Description & Meta -->
        <div class="p-6 sm:p-8 border-b border-slate-100 bg-slate-50/60">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 leading-tight">
                Formulir Pendaftaran SNMIP 2026
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                Seminar Nasional Manajemen Industri dan Rantai Pasok diselenggarakan oleh Politeknik APP Jakarta bersama MNC University.
            </p>

            <div class="mt-4 flex flex-wrap gap-3 text-xs text-slate-600 font-medium">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-white border border-slate-200 shadow-2xs">
                    <i class="fa-regular fa-calendar-check text-amber-600 mr-1.5"></i> 3 Desember 2026
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-white border border-slate-200 shadow-2xs">
                    <i class="fa-solid fa-location-dot text-rose-600 mr-1.5"></i> Auditorium MNC University, Jakarta
                </span>
            </div>
        </div>

        <!-- Form Section -->
        <div class="p-6 sm:p-8">
            <form action="{{ route('public.register.store', $event->slug) }}" method="POST" class="space-y-5">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Contoh: MUHAMMAD REZKI"
                        class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300 focus:border-[#0f2b5c] focus:ring-1 focus:ring-[#0f2b5c]' }} text-sm text-slate-900 focus:outline-none transition">
                    <p class="text-[11px] text-slate-400 mt-1">Nama ini akan dicetak pada tanda pengenal / ID Card.</p>
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Alamat Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                        Alamat Email (Gmail) <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="nama@gmail.com"
                        class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300 focus:border-[#0f2b5c] focus:ring-1 focus:ring-[#0f2b5c]' }} text-sm text-slate-900 focus:outline-none transition">
                    <p class="text-[11px] text-slate-500 mt-1">
                        <i class="fa-solid fa-envelope text-slate-400 mr-1"></i>
                        Barcode e-tiket resmi akan dikirimkan ke email ini. Satu nama & email hanya dapat mendaftar 1 kali.
                    </p>
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Dynamic Event Fields (Campus, Role, WhatsApp, etc.) -->
                @foreach($event->fields as $field)
                    @php
                        $inputName = 'field_' . $field->field_name;
                        $fieldVal = old($inputName);
                    @endphp

                    <div>
                        <label for="{{ $inputName }}" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                            {{ $field->label }}
                            @if($field->is_required)
                                <span class="text-rose-500">*</span>
                            @else
                                <span class="text-[10px] font-normal text-slate-400 normal-case">(opsional)</span>
                            @endif
                        </label>

                        @if($field->field_type === 'select')
                            <div class="relative">
                                <select name="{{ $inputName }}" id="{{ $inputName }}" {{ $field->is_required ? 'required' : '' }}
                                    class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has($inputName) ? 'border-rose-400' : 'border-slate-300 focus:border-[#0f2b5c] focus:ring-1 focus:ring-[#0f2b5c]' }} text-sm text-slate-900 focus:outline-none transition bg-white appearance-none">
                                    <option value="">-- {{ $field->placeholder ?? 'Pilih ' . $field->label }} --</option>
                                    @foreach($field->parsed_options as $opt)
                                        <option value="{{ $opt }}" {{ $fieldVal == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 text-xs">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                            </div>

                        @elseif($field->field_type === 'textarea')
                            <textarea name="{{ $inputName }}" id="{{ $inputName }}" rows="2" {{ $field->is_required ? 'required' : '' }}
                                placeholder="{{ $field->placeholder ?? 'Masukkan ' . $field->label }}"
                                class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has($inputName) ? 'border-rose-400' : 'border-slate-300 focus:border-[#0f2b5c] focus:ring-1 focus:ring-[#0f2b5c]' }} text-sm text-slate-900 focus:outline-none transition">{{ $fieldVal }}</textarea>

                        @else
                            <input type="{{ $field->field_type }}" name="{{ $inputName }}" id="{{ $inputName }}" {{ $field->is_required ? 'required' : '' }}
                                value="{{ $fieldVal }}" placeholder="{{ $field->placeholder ?? 'Masukkan ' . $field->label }}"
                                class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has($inputName) ? 'border-rose-400' : 'border-slate-300 focus:border-[#0f2b5c] focus:ring-1 focus:ring-[#0f2b5c]' }} text-sm text-slate-900 focus:outline-none transition">
                        @endif

                        @error($inputName)
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                <!-- Mode Kehadiran: Offline / Online -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-2">
                        Mode Kehadiran <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="relative flex items-start p-3.5 rounded-xl border-2 cursor-pointer transition {{ old('attendance_mode', 'offline') === 'offline' ? 'border-[#0f2b5c] bg-blue-50/50' : 'border-slate-200 hover:border-slate-300 bg-white' }}">
                            <input type="radio" name="attendance_mode" value="offline" class="mt-0.5 mr-3 accent-[#0f2b5c]" {{ old('attendance_mode', 'offline') === 'offline' ? 'checked' : '' }} required>
                            <div>
                                <span class="block text-sm font-bold text-slate-900">
                                    <i class="fa-solid fa-building-user text-[#0f2b5c] mr-1"></i> Offline (Di Lokasi)
                                </span>
                                <span class="block text-[11px] text-slate-500 mt-0.5 leading-snug">
                                    Hadir langsung di venue. Panitia akan scan barcode tiket Anda saat registrasi.
                                </span>
                            </div>
                        </label>

                        <label class="relative flex items-start p-3.5 rounded-xl border-2 cursor-pointer transition {{ old('attendance_mode') === 'online' ? 'border-emerald-600 bg-emerald-50/50' : 'border-slate-200 hover:border-slate-300 bg-white' }}">
                            <input type="radio" name="attendance_mode" value="online" class="mt-0.5 mr-3 accent-emerald-600" {{ old('attendance_mode') === 'online' ? 'checked' : '' }} required>
                            <div>
                                <span class="block text-sm font-bold text-slate-900">
                                    <i class="fa-solid fa-laptop text-emerald-600 mr-1"></i> Online (Daring / Zoom)
                                </span>
                                <span class="block text-[11px] text-slate-500 mt-0.5 leading-snug">
                                    Hadir secara daring. Saat acara berlangsung, Anda scan QR dari panitia untuk absen.
                                </span>
                            </div>
                        </label>
                    </div>
                    @error('attendance_mode')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-slate-100">
                    <button type="submit" class="w-full py-3 px-5 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-bold text-sm transition cursor-pointer shadow-sm flex items-center justify-center">
                        <i class="fa-solid fa-paper-plane mr-2 text-xs"></i> Kirim Pendaftaran & Dapatkan Tiket Barcode
                    </button>
                    
                    <div class="mt-4 p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-600 flex items-start space-x-2">
                        <i class="fa-solid fa-circle-info text-slate-400 text-sm mt-0.5 shrink-0"></i>
                        <span class="leading-relaxed">
                            <strong>Petunjuk:</strong><br>
                            • <strong>Offline:</strong> Perlihatkan barcode tiket Anda kepada panitia di meja registrasi untuk dicetak ID Card.<br>
                            • <strong>Online:</strong> Simpan Kode Tiket dari email Anda, lalu scan QR Code yang ditampilkan panitia saat acara dimulai.
                        </span>
                    </div>
                </div>
            </form>
        </div>

    </div>

</div>
<script>
    document.querySelectorAll('input[name="attendance_mode"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('input[name="attendance_mode"]').forEach(r => {
                const label = r.closest('label');
                label.classList.remove('border-[#0f2b5c]', 'bg-blue-50/50', 'border-emerald-600', 'bg-emerald-50/50');
                label.classList.add('border-slate-200', 'bg-white');
                if (r.checked) {
                    label.classList.remove('border-slate-200', 'bg-white');
                    if (r.value === 'online') {
                        label.classList.add('border-emerald-600', 'bg-emerald-50/50');
                    } else {
                        label.classList.add('border-[#0f2b5c]', 'bg-blue-50/50');
                    }
                }
            });
        });
    });
</script>
@endsection
