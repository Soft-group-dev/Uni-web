@extends('back-end.dashboard.master')

@section('content')
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/js/app.js'])

    <!-- Custom CSS va JS -->
    <link rel="stylesheet" href="{{ asset('Front-end/assets/css/animation.css') }}">
    <script src="{{ asset('Front-end/assets/js/animation.js') }}" defer></script>

    <div id="bubbles-bg"></div>

    <div class="relative z-10 min-h-screen flex items-center justify-center bg-transparent py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl w-full space-y-8 bg-white/90 backdrop-blur-md p-10 rounded-2xl shadow-2xl">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Kampusni tahrirlash</h2>
                <p class="mt-2 text-sm text-gray-500">Kampus ma'lumotlarini yangilang</p>
            </div>

            <form action="{{ route('campuses.update', $campus->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 animate-slideUp">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Kampus nomi --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kampus nomi</label>
                        <input type="text" name="name" value="{{ old('name', $campus->name) }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('name') border-red-500 @enderror"
                            placeholder="Masalan: Andijon kampusi">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- Maps --}}
                    <div class="mb-3">
                        <label for="location_iframe" class="form-label">Google Maps Iframe</label>

                        {{-- Iframe textarea (edit) --}}
                        <textarea name="location_iframe" id="location_iframe" rows="4" class="form-control"
                            placeholder="<iframe>...</iframe>">{{ old('location_iframe', $campus->location_iframe) }}</textarea>

                        {{-- Preview mavjud bo'lsa ko'rsatamiz --}}
                        @if (!empty($campus->location_iframe))
                            <div class="mt-3 border p-2 rounded" style="height: 300px; overflow:hidden;">
                                {!! $campus->location_iframe !!}
                            </div>
                        @endif
                    </div>

                    {{-- Telefon raqami --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Telefon raqami</label>
                        <input type="text" name="phone" value="{{ old('phone', $campus->phone) }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('phone') border-red-500 @enderror"
                            placeholder="+998901234567">
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $campus->email) }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('email') border-red-500 @enderror"
                            placeholder="info@campus.uz">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Manzil --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Manzil</label>
                        <input type="text" name="address" value="{{ old('address', $campus->address) }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('address') border-red-500 @enderror"
                            placeholder="Andijon shahri, Bobur ko'chasi 12">
                        @error('address')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Rasm --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Rasm yuklash</label>
                        <input type="file" name="image"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('image') border-red-500 @enderror">
                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror

                        @if ($campus->image)
                            <div class="mt-4">
                                <p class="text-sm text-gray-600 mb-2">Hozirgi rasm:</p>
                                <img src="{{ asset('storage/' . $campus->image) }}" alt="Campus Image"
                                    class="rounded-xl max-h-48 shadow-lg border-2 border-gray-200 hover:shadow-xl transition duration-300">
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Qisqa ma'lumot --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Qisqa ma'lumot</label>
                    <textarea name="short_info" rows="4" id="editor"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('short_info') border-red-500 @enderror"
                        placeholder="Kampus haqida qisqacha ma'lumot...">{{ old('short_info', $campus->short_info) }}</textarea>
                    @error('short_info')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tugmalar --}}
                <div class="flex justify-end gap-4 pt-6">
                    <a href="{{ route('campuses.index') }}"
                        class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold shadow hover:bg-gray-200 transition duration-300">
                        Bekor qilish
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-semibold shadow hover:bg-indigo-700 transition duration-300">
                        Yangilash
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
