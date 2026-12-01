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
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Fakultetni Tahrirlash</h2>
            <p class="mt-2 text-sm text-gray-500">Ma'lumotlarni yangilang va saqlang</p>
        </div>

        <form action="{{ route('faculties.update', $faculty) }}" method="POST" enctype="multipart/form-data" class="space-y-6 animate-slideUp">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nomi --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nomi</label>
                    <input type="text" name="title"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        value="{{ $faculty->title }}" placeholder="Yo'nalish nomini kiriting">
                </div>

                {{-- Narxi --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Narxi</label>
                    <input type="number" name="price"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        value="{{ $faculty->price }}" placeholder="0">
                </div>

                {{-- Davomiyligi --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Davomiyligi (yil)</label>
                    <input type="number" name="duration"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        value="{{ $faculty->duration }}" placeholder="4">
                </div>

                {{-- Darajasi --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Darajasi</label>
                    <input type="text" name="degree"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        value="{{ $faculty->degree }}" placeholder="Bakalavr, Magistr, yoki boshqa">
                </div>

                {{-- Talabalar soni --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Talabalar soni</label>
                    <input type="number" name="students"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        value="{{ $faculty->students }}" placeholder="0">
                </div>

                {{-- Qabul link --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Qabul {{ \Carbon\Carbon::now()->year }} uchun havola</label>
                    <input type="text" name="qabul_link"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        value="{{ $faculty->qabul_link }}" placeholder="https://qabul.kuaf.uz/">
                    <small class="text-gray-500 text-xs mt-1 block">Misol uchun: https://qabul.kuaf.uz/ - link to'liq yozilishi shart</small>
                </div>
            </div>

            {{-- Qisqa ma'lumot (full width) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Qisqa ma'lumot</label>
                <textarea name="short_content" id="editor" rows="3"
                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                    placeholder="Yo'nalish haqida qisqacha tavsif">{{ $faculty->short_content }}</textarea>
            </div>

            {{-- Rasm (full width) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Rasm</label>
                <input type="file" name="image"
                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                @if ($faculty->image)
                    <div class="mt-3">
                        <img src="{{ asset('storage/' . $faculty->image) }}" class="rounded-xl max-h-32 shadow-md border border-gray-200">
                    </div>
                @endif
            </div>

            {{-- Tugmalar --}}
            <div class="flex justify-end gap-4 pt-6">
                <a href="{{ route('faculties.index') }}"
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