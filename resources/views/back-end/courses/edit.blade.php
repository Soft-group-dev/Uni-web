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
        <div class="max-w-3xl w-full space-y-8 bg-white/90 backdrop-blur-md p-10 rounded-2xl shadow-2xl">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Kursni tahrirlash</h2>
                <p class="mt-2 text-sm text-gray-500">Ma'lumotlarni yangilang va saqlang</p>
            </div>

            <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 animate-slideUp">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Ism --}}
                    <div>
                        <label for="teacher_name" class="block text-sm font-semibold text-gray-700 mb-1">Ism</label>
                        <input type="text" name="teacher_name"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ old('teacher_name', $course->teacher_name) }}" placeholder="Ism" required>
                    </div>

                    {{-- Telegram --}}
                    <div>
                        <label for="telegram" class="block text-sm font-semibold text-gray-700 mb-1">Telegram foydalanuvchi
                            nomi</label>
                        <input type="text" name="telegram"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ old('telegram', $course->telegram) }}" placeholder="https://t.me/username">
                    </div>

                    {{-- Kurs nomi --}}
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">Kurs nomi</label>
                        <input type="text" name="title"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ old('title', $course->title) }}" placeholder="Kurs nomi">
                    </div>

                    {{-- Qisqacha tavsif --}}
                    <div>
                        <label for="short_content" class="block text-sm font-semibold text-gray-700 mb-1">Kurs haqida
                            qisqacha</label>
                        <input type="text" name="short_content"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ old('short_content', $course->short_content) }}" placeholder="Qisqacha tavsif">
                    </div>

                    {{-- Rasm --}}
                    <div>
                        <label for="image" class="block text-sm font-semibold text-gray-700 mb-1">Rasm</label>
                        <input type="file" name="image"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                        @if ($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}"
                                class="mt-3 rounded-xl max-h-32 shadow-md border border-gray-200">
                        @endif
                    </div>

                    {{-- Narxi --}}
                    <div>
                        <label for="price" class="block text-sm font-semibold text-gray-700 mb-1">Narxi (so'm)</label>
                        <input type="number" name="price"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ old('price', $course->price) }}" placeholder="Narxi" required>
                    </div>
                </div>

                {{-- Tavsif (full width) --}}
                <div>
                    <label for="editor" class="block text-sm font-semibold text-gray-700 mb-1">Tavsif</label>
                    <textarea name="description" id="editor" rows="4"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Kurs haqida to'liq tavsif yozing..." required>{{ old('description', $course->description) }}</textarea>
                </div>

                {{-- Tugmalar --}}
                <div class="flex justify-end gap-4 pt-6">
                    <a href="{{ route('courses.index') }}"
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
