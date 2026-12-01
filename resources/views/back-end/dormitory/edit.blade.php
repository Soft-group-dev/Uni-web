@extends('back-end.dashboard.master')
@section('content')
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom CSS va JS -->
    @vite(['resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('Front-end/assets/css/animation.css') }}">
    <script src="{{ asset('Front-end/assets/js/animation.js') }}" defer></script>

    <!-- Animated bubbles background -->
    <div id="bubbles-bg"></div>

    <!-- Form section -->
    <div class="relative z-10 min-h-screen flex items-center justify-center bg-transparent py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl w-full space-y-8 bg-white/90 backdrop-blur-md p-10 rounded-2xl shadow-2xl">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">TTJni tahrirlash</h2>
                <p class="mt-2 text-sm text-gray-500">Ma'lumotlarni yangilang va saqlang</p>
            </div>

            <form action="{{ route('dormitory.update', $dormitory->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 animate-slideUp">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- TTJ nomi --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">TTJ nomi</label>
                        <input type="text" name="name"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ $dormitory->name }}" placeholder="TTJ nomi" required>
                    </div>

                    {{-- Manzil --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Manzil</label>
                        <input type="text" name="address"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ $dormitory->address }}" placeholder="Manzil" required>
                    </div>

                    {{-- Turi --}}
                    <label for="category">Turi</label>
                    <select id="category" name="category"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('category') border-red-500 @enderror">
                        <option value="">Turini tanlang</option>
                        <option value="Talabalar turar joyi"
                            {{ old('category', $dormitory->category ?? '') == 'Talabalar turar joyi' ? 'selected' : '' }}>
                            Talabalar turar joyi
                        </option>
                        <option value="Vaqtinchalik turarjoy uylari (kvratira)"
                            {{ old('category', $dormitory->category ?? '') == 'Vaqtinchalik turarjoy uylari (kvratira)' ? 'selected' : '' }}>
                            Vaqtinchalik turarjoy uylari (kvratira)
                        </option>
                    </select>

                    {{-- Sig'imi --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Sig'imi</label>
                        <input type="number" name="capacity"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ $dormitory->capacity }}" required>
                    </div>

                    {{-- Bo'sh joylar --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Bo'sh joylar</label>
                        <input type="number" name="available_slots"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ $dormitory->available_slots }}" required>
                    </div>
                </div>

                {{-- Qoidalar (full width) --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Qoidalar</label>
                    <textarea name="rules" id="editor" rows="4"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Qoidalar">{{ $dormitory->rules }}</textarea>
                </div>

                {{-- Rasm (full width) --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Rasm</label>
                    <input type="file" name="image"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                    @if ($dormitory->image)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $dormitory->image) }}"
                                class="rounded-xl max-h-32 shadow-md border border-gray-200">
                        </div>
                    @endif
                </div>

                {{-- Tugmalar --}}
                <div class="flex justify-end gap-4 pt-6">
                    <a href="{{ route('dormitory.index') }}"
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
