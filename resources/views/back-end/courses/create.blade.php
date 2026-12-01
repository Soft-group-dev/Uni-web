@extends('back-end.dashboard.master')
@section('content')
@vite(['resources/js/app.js'])  
<script src="https://cdn.tailwindcss.com"></script>
<!-- Custom CSS va JS -->
<link rel="stylesheet" href="{{ asset('Front-end/assets/css/animation.css') }}">
<script src="{{ asset('Front-end/assets/js/animation.js') }}" defer></script>

<!-- Animated bubbles background -->
<div id="bubbles-bg"></div>

<!-- Form section -->
<div class="relative z-10 min-h-screen flex items-center justify-center bg-transparent py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl w-full space-y-8 bg-white/90 backdrop-blur-md p-10 rounded-2xl shadow-2xl transform transition-all duration-500 hover:scale-[1.01]">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Kurs Qo'shish</h2>
            <p class="mt-2 text-sm text-gray-500">To'ldiring va saqlang</p>
        </div>

        <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 animate-slideUp">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Ism --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Ism</label>
                    <input type="text" id="name" name="teacher_name"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Ism" required>
                </div>

                {{-- Telegram --}}
                <div>
                    <label for="telegram" class="block text-sm font-semibold text-gray-700 mb-1">Telegram foydalanuvchi nomi</label>
                    <input type="text" id="telegram" name="telegram"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="https://t.me/username">
                </div>

                {{-- Kurs nomi --}}
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">Kurs nomi</label>
                    <input type="text" id="title" name="title"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Masalan: Laravel Masterclass">
                </div>

                {{-- Qisqacha tavsif --}}
                <div>
                    <label for="short_content" class="block text-sm font-semibold text-gray-700 mb-1">Kurs haqida qisqacha</label>
                    <input type="text" id="short_content" name="short_content"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Masalan: Dasturlash asoslari">
                </div>

                {{-- Rasm --}}
                <div>
                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-1">Rasm</label>
                    <input type="file" id="image" name="image"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                      >
                    <img id="imgPreview" class="mt-3 rounded-xl hidden max-h-32 shadow-md" />
                </div>

                {{-- Narxi --}}
                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-700 mb-1">Narxi (so'm)</label>
                    <input type="number" id="price" name="price"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="100000" required>
                </div>
            </div>

            {{-- Tavsif (full width) --}}
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Tavsif</label>
                <textarea id="editor" name="description" rows="4"
                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                    placeholder="Kurs haqida to'liq tavsif yozing..."   ></textarea>
            </div>

            {{-- Tugmalar --}}
            <div class="flex justify-end gap-4 pt-6">
                <a href="{{ route('courses.index') }}"
                    class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold shadow hover:bg-gray-200 transition duration-300">
                    Bekor qilish
                </a>
                <button type="submit"
                    class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-semibold shadow hover:bg-indigo-700  transition duration-300 pulse-on-hover">
                    Saqlash
                </button>
            </div>
        </form>
    </div>
</div>

@endsection