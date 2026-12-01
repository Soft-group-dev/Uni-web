@extends('back-end.dashboard.master')
@section('content')
<script src="https://cdn.tailwindcss.com"></script>
@vite(['resources/js/app.js'])  

<link rel="stylesheet" href="{{ asset('Front-end/assets/css/animation.css') }}">
<script src="{{ asset('Front-end/assets/js/animation.js') }}" defer></script>

<!-- Animated bubbles background -->
<div id="bubbles-bg"></div>

<!-- Form section -->
<div class="relative z-10 min-h-screen flex items-center justify-center bg-transparent py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl w-full space-y-8 bg-white/90 backdrop-blur-md p-10 rounded-2xl shadow-2xl transform transition-all duration-500 hover:scale-[1.01]">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Yangi yangilik qo'shish</h2>
            <p class="mt-2 text-sm text-gray-500">To'ldiring va saqlang</p>
        </div>

        <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 animate-slideUp">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Sarlavha --}}
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">Sarlavha</label>
                    <input type="text" id="title" name="title"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Sarlavha" required>
                </div>

                {{-- Kategoriya --}}
                <div class="md:col-span-2">
                    <label for="category" class="block text-sm font-semibold text-gray-700 mb-1">Kategoriya</label>
                    <select id="category" name="category"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        required>
                        <option value="Akademik">Akademik yangiliklar</option>
                        <option value="Talabalar">Talabalar</option>
                        <option value="E'lonlar">Umumiy</option>
                        <option value="Sport">Sport</option>
                        <option value="Talabalar premium klubi">Talabalar premium klubi</option>
                    </select>
                </div>

                {{-- Rasm yuklash --}}
                <div class="md:col-span-2">
                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-1">Rasm yuklash</label>
                    <input type="file" id="image" name="image"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                </div>
            </div>

            {{-- Qisqa matn --}}
            <div>
                <label for="short_content" class="block text-sm font-semibold text-gray-700 mb-1">Qisqa matn</label>
                <textarea name="short_content" rows="3"
                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                    placeholder="Qisqa matn yozing..." required></textarea>
            </div>

            {{-- To‘liq matn --}}
            <div>
                <label for="editor" class="block text-sm font-semibold text-gray-700 mb-1">To‘liq matn</label>
                <textarea id="editor" name="content" rows="8"
                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                    placeholder="To‘liq matn yozing..." ></textarea>
            </div>

            {{-- Tugmalar --}}
            <div class="flex justify-end gap-4 pt-6">
                <a href="{{ route('news.index') }}"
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
