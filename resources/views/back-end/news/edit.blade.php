@extends('back-end.dashboard.master')
@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<!-- Custom CSS va JS -->
<link rel="stylesheet" href="{{ asset('Front-end/assets/css/animation.css') }}">
<script src="{{ asset('Front-end/assets/js/animation.js') }}" defer></script>
@vite(['resources/js/app.js'])  

<!-- Animated bubbles background -->
<div id="bubbles-bg"></div>

<!-- Form section -->
<div class="relative z-10 min-h-screen flex items-center justify-center bg-transparent py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl w-full space-y-8 bg-white/90 backdrop-blur-md p-10 rounded-2xl shadow-2xl">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Yangilikni tahrirlash</h2>
            <p class="mt-2 text-sm text-gray-500">Ma'lumotlarni yangilang va saqlang</p>
        </div>

        <form action="{{ route('news.update', $news->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 animate-slideUp">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Sarlavha --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sarlavha</label>
                    <input type="text" name="title"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        value="{{ $news->title }}" placeholder="Sarlavha" required>
                </div>

                {{-- Kategoriya --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kategoriya</label>
                    <select name="category"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        required>
                        <option value="Akademik" {{ $news->category == 'Akademik' ? 'selected' : '' }}>Akademik yangiliklar</option>
                        <option value="Talabalar" {{ $news->category == 'Talaba' ? 'selected' : '' }}>Talabalar</option>
                        <option value="E'lonlar" {{ $news->category == "E'lonlar" ? 'selected' : '' }}>Umumiy</option>
                        <option value="Sport" {{ $news->category == "Sport" ? 'selected' : '' }}>Sport</option>
                        <option value="Talabalar premium klubi" {{ $news->category == "Talabalar premium klubi" ? 'selected' : '' }}>Talabalar premium klubi</option>
                    </select>
                </div>

                {{-- Rasm yuklash --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Rasm yuklash</label>
                    <input type="file" name="image"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                    @if($news->image)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $news->image) }}" class="rounded-xl max-h-32 shadow-md border border-gray-200">
                        </div>
                    @endif
                </div>
            </div>

            {{-- Qisqa matn (full width) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Qisqa matn</label>
                <textarea name="short_content"  rows="3"
                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                    placeholder="Qisqa matn yozing..." required>{{ $news->short_content }}</textarea>
            </div>

            {{-- To'liq matn (full width) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">To'liq matn</label>
                <textarea name="content"  id="editor"
                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                    placeholder="To'liq matn yozing..." >{{ $news->content }}</textarea>
            </div>

            {{-- Tugmalar --}}
            <div class="flex justify-end gap-4 pt-6">
                <a href="{{ route('news.index') }}"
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