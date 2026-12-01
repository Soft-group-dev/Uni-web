@extends('back-end.dashboard.master')
@section('content')
<script src="https://cdn.tailwindcss.com"></script>
@vite(['resources/js/app.js'])

<!-- Custom CSS va JS -->
<link rel="stylesheet" href="{{ asset('Front-end/assets/css/animation.css') }}">
<script src="{{ asset('Front-end/assets/js/animation.js') }}" defer></script>

<!-- Animated bubbles background -->
<div id="bubbles-bg"></div>

<!-- Form section -->
<div class="relative z-10 min-h-screen flex items-center justify-center bg-transparent py-12 px-4 sm:px-6 lg:px-8">
    <div
        class="max-w-3xl w-full space-y-8 bg-white/90 backdrop-blur-md p-10 rounded-2xl shadow-2xl transform transition-all duration-500 hover:scale-[1.01]">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Fakultetni tahrirlash</h2>
            <p class="mt-2 text-sm text-gray-500">Ma’lumotlarni o‘zgartiring va saqlang</p>
        </div>

        <form action="{{ route('facultys.update', $faculty->id) }}" method="POST" class="space-y-6 animate-slideUp">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Fakultet nomi -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nom</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $faculty->name) }}"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Masalan: Informatika fakulteti" required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fakultet kodi -->
                <div>
                    <label for="code" class="block text-sm font-semibold text-gray-700 mb-1">Kod</label>
                    <input type="text" id="code" name="code" value="{{ old('code', $faculty->code) }}"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Masalan: INF">
                </div>

                <!-- Dekan -->
                <div>
                    <label for="dean_name" class="block text-sm font-semibold text-gray-700 mb-1">Dekan</label>
                    <input type="text" id="dean_name" name="dean_name" value="{{ old('dean_name', $faculty->dean_name) }}"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Masalan: Otabekov Oybek">
                </div>

                <!-- Telefon -->
                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1">Telefon</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $faculty->phone) }}"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Masalan: +998901234567">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $faculty->email) }}"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Masalan: info@fakultet.uz">
                </div>

            </div>

            <!-- Form actions -->
            <div class="flex justify-end gap-4 pt-6">
                <a href="{{ route('facultys.index') }}"
                    class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold shadow hover:bg-gray-200 transition duration-300">
                    Bekor qilish
                </a>
                <button type="submit"
                    class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-semibold shadow hover:bg-indigo-700 active:scale-95 transition duration-300 pulse-on-hover">
                    Saqlash
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
