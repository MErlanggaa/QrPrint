@extends('layouts.app')

@section('title', 'Form Pendaftaran - ' . $event->title)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">

    <!-- Back to events link -->
    <div class="mb-6">
        <a href="{{ route('home') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Daftar Kegiatan
        </a>
    </div>

    <!-- Event Header Card -->
    <div class="bg-gradient-to-r from-blue-700 to-indigo-800 rounded-3xl p-6 sm:p-8 text-white shadow-lg mb-8">
        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white/20 text-blue-100 mb-3">
            Formulir Registrasi Peserta
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $event->title }}</h1>
        @if($event->description)
            <p class="mt-2 text-sm text-blue-100 font-normal leading-relaxed">{{ $event->description }}</p>
        @endif

        <div class="mt-4 pt-4 border-t border-white/20 flex flex-wrap gap-4 text-xs text-blue-100">
            @if($event->event_date)
                <div class="flex items-center">
                    <i class="fa-regular fa-calendar mr-2 text-amber-300"></i>
                    <span>{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('l, d F Y') }}</span>
                </div>
            @endif
            @if($event->location)
                <div class="flex items-center">
                    <i class="fa-solid fa-location-dot mr-2 text-rose-300"></i>
                    <span>{{ $event->location }}</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Registration Form -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="border-b border-slate-100 pb-4 mb-6">
            <h2 class="text-lg font-bold text-slate-900">Isi Data Pendaftaran</h2>
            <p class="text-xs text-slate-500 mt-1">Harap isi formulir dengan benar. Setelah mendaftar, Anda akan mendapatkan Kode QR e-tiket.</p>
        </div>

        <form action="{{ route('public.register.store', $event->slug) }}" method="POST" class="space-y-5">
            @csrf

            <!-- 1. Mandatory Field: Nama Lengkap -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-user text-sm"></i>
                    </div>
                    <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Masukkan nama lengkap Anda"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }} text-sm focus:outline-none focus:ring-3 transition">
                </div>
                @error('name')
                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mandatory Field: Alamat Email (Mencegah Daftar Ganda) -->
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Alamat Email <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-envelope text-sm"></i>
                    </div>
                    <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="nama@email.com"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }} text-sm focus:outline-none focus:ring-3 transition">
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Satu email hanya dapat mendaftar 1 kali untuk kegiatan ini.</p>
                @error('email')
                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. Dynamic Fields Configured by Admin -->
            @foreach($event->fields as $field)
                @php
                    $inputName = 'field_' . $field->field_name;
                    $fieldVal = old($inputName);
                @endphp

                <div>
                    <label for="{{ $inputName }}" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        {{ $field->label }}
                        @if($field->is_required)
                            <span class="text-rose-500">*</span>
                        @else
                            <span class="text-[11px] font-normal text-slate-400 lowercase">(opsional)</span>
                        @endif
                    </label>

                    @if($field->field_type === 'select')
                        <div class="relative">
                            <select name="{{ $inputName }}" id="{{ $inputName }}" {{ $field->is_required ? 'required' : '' }}
                                class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has($inputName) ? 'border-rose-400' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }} text-sm focus:outline-none focus:ring-3 transition bg-white appearance-none">
                                <option value="">-- {{ $field->placeholder ?? 'Pilih ' . $field->label }} --</option>
                                @foreach($field->parsed_options as $opt)
                                    <option value="{{ $opt }}" {{ $fieldVal == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>

                    @elseif($field->field_type === 'textarea')
                        <textarea name="{{ $inputName }}" id="{{ $inputName }}" rows="3" {{ $field->is_required ? 'required' : '' }}
                            placeholder="{{ $field->placeholder ?? 'Masukkan ' . $field->label }}"
                            class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has($inputName) ? 'border-rose-400' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }} text-sm focus:outline-none focus:ring-3 transition">{{ $fieldVal }}</textarea>

                    @else
                        <input type="{{ $field->field_type }}" name="{{ $inputName }}" id="{{ $inputName }}" {{ $field->is_required ? 'required' : '' }}
                            value="{{ $fieldVal }}" placeholder="{{ $field->placeholder ?? 'Masukkan ' . $field->label }}"
                            class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has($inputName) ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }} text-sm focus:outline-none focus:ring-3 transition">
                    @endif

                    @error($inputName)
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <!-- Submit Button & Notice -->
            <div class="pt-6 border-t border-slate-100">
                <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 transition flex items-center justify-center">
                    <i class="fa-solid fa-qrcode mr-2 text-base"></i> Daftar & Dapatkan Kode QR Tiket
                </button>
                <p class="mt-3 text-center text-xs text-slate-400">
                    <i class="fa-solid fa-shield-halved mr-1"></i> Data Anda aman dan hanya digunakan untuk keperluan verifikasi tiket event.
                </p>
            </div>
        </form>
    </div>
</div>
@endsection

