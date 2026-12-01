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
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Yangi TTJ qo'shish</h2>
                <p class="mt-2 text-sm text-gray-500">To'ldiring va saqlang</p>
            </div>

            <form action="{{ route('dormitory.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 animate-slideUp">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- TTJ nomi -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">TTJ nomi</label>
                        <input type="text" id="name" name="name"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            placeholder="Masalan: TTJ-1" required>
                    </div>

                    <!-- Manzil -->
                    <div>
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-1">Manzil</label>
                        <input type="text" id="address" name="address"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            placeholder="Andijon, Bog'ishamol ko'chasi" required>
                    </div>
                    <div>

                        <label for="category">Turi</label>
                        <select id="category" name="category"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('teacher_position') border-red-500 @enderror">
                            <option value="">Turini tanlang</option>
                            <option value="Talabalar turar joyi">Talabalar turar joyi</option>
                            <option value="Vaqtinchalik turarjoy uylari (kvratira)">Vaqtinchalik turarjoy uylari (kvratira)</option>                          
                        </select>


                        @error('teacher_position')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Sig'imi -->
                    <div>
                        <label for="capacity" class="block text-sm font-semibold text-gray-700 mb-1">Sig'imi</label>
                        <input type="number" id="capacity" name="capacity" min="1"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            required>
                    </div>

                    <!-- Bo'sh joylar -->
                    <div>
                        <label for="available_slots" class="block text-sm font-semibold text-gray-700 mb-1">Bo'sh
                            joylar</label>
                        <input type="number" id="available_slots" name="available_slots" min="0"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            required>
                    </div>
                </div>

                <!-- Qoidalar (full width) -->
                <div>
                    <label for="rules" class="block text-sm font-semibold text-gray-700 mb-1">Qoidalar</label>
                    <textarea id="editor" name="rules"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"></textarea>
                </div>

                <!-- Rasm (full width) -->
                <div>
                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-1">Rasm</label>
                    <input type="file" id="image" name="image"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                </div>

                <div class="flex justify-end gap-4 pt-6">
                    <a href="{{ route('dormitory.index') }}"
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
