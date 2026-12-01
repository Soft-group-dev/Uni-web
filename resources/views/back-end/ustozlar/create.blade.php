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
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Yangi O'qituvchi Qo'shish
                </h2>
                <p class="mt-2 text-sm text-gray-500">To'ldiring va saqlang</p>
            </div>

            <form action="{{ route('ustoz.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 animate-slideUp">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Ism --}}
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Ism</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('name') border-red-500 @enderror"
                            placeholder="O'qituvchi ismini kiriting">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Familiya --}}
                    <div>
                        <label for="surname" class="block text-sm font-semibold text-gray-700 mb-1">Familiya</label>
                        <input type="text" id="surname" name="surname" value="{{ old('surname') }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('surname') border-red-500 @enderror"
                            placeholder="O'qituvchi familiyasini kiriting">
                        @error('surname')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tug'ilgan sana --}}
                    <div>
                        <label for="birthday" class="block text-sm font-semibold text-gray-700 mb-1">Tug'ilgan sana</label>
                        <input type="date" id="birthday" name="birthday" value="{{ old('birthday') }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('birthday') border-red-500 @enderror">
                        @error('birthday')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Mutaxassisligi --}}
                    <div>
                        <label for="specialist"
                            class="block text-sm font-semibold text-gray-700 mb-1">Mutaxassisligi</label>
                        <input type="text" id="specialist" name="specialist" value="{{ old('specialist') }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('specialist') border-red-500 @enderror"
                            placeholder="Mutaxassislikni kiriting">
                        @error('specialist')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Darajasi --}}
                    <div>
                        <label for="teacher_position"
                            class="block text-sm font-semibold text-gray-700 mb-1">Darajasi</label>
                        <select id="teacher_position" name="teacher_position"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('teacher_position') border-red-500 @enderror">
                            <option value="">Daraja tanlang</option>
                            <option value="Professor">Professor</option>
                            <option value="Phd">Falsafa doktori (PhD)</option>
                            <option value="Dotsent">Dotsent</option>
                            <option value="Magistr">Magistr</option>
                            <option value="Registrator">Registrator</option>
                            <option value="Ko'rsatilmagan">Ko'rsatilmagan</option>
                        </select>
                        @error('teacher_position')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- Lavozim --}}
                    <div>
                        
                        <label for="role">Lavozim</label>
                        <select id="role" name="role"  class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('teacher_position') border-red-500 @enderror">
                            <option value="">Lavozimni tanlang</option>
                            <option value="Direktor">Direktor</option>
                            <option value="Rektor">Rektor</option>
                            <option value="Prorektor">Prorektor</option>
                            <option value="Dekan">Dekan</option>
                            <option value="Dekan o'rinbosari">Dekan o'rinbosari</option>
                            <option value="Kanfedra mudiri">Kanfedra mudiri</option>
                            <option value="Katta O'qituvchi">Katta o'qituvchi</option>
                            <option value="O'qituvchi">O'qituvchi</option>
                            <option value="Assistent O'qituvchi">Assistent o'qituvchi</option>
                            <option value="Tadqiqotchi">Tadqiqotchi</option>
                            <option value="Yordamchi O'qituvchi">Yordamchi o'qituvchi</option>
                            <option value="Postdoktoral Tadqiqotchi">Postdoktoral tadqiqotchi</option>
                            <option value="Tadqiqot Assistenti">Tadqiqot assistenti</option>
                            <option value="Laboratoriya Rahbari">Laboratoriya rahbari</option>
                            <option value="Kurs Koordinatori">Kurs koordinatori</option>
                            <option value="Akademik Maslahatchi">Akademik maslahatchi</option>
                            <option value="Registrator">Registrator</option>
                        </select>


                        @error('teacher_position')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Mutaxassis haqida qisqacha --}}
                    <div class="md:col-span-2">
                        <label for="short_content" class="block text-sm font-semibold text-gray-700 mb-1">Mutaxassis haqida
                            qisqacha</label>
                        <textarea type="text" id="editor" name="short_content" value="{{ old('short_content') }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('short_content') border-red-500 @enderror"
                            placeholder="Mutaxassis haqida qisqacha"></textarea>
                        @error('short_content')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Rasm yuklash --}}
                    <div class="md:col-span-2">
                        <label for="image" class="block text-sm font-semibold text-gray-700 mb-1">Rasm yuklash</label>
                        <input type="file" id="image" name="image"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('image') border-red-500 @enderror">
                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Tugmalar --}}
                <div class="flex justify-end gap-4 pt-6">
                    <a href="{{ route('ustoz.index') }}"
                        class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold shadow hover:bg-gray-200 transition duration-300">
                        Bekor qilish
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-semibold shadow hover:bg-indigo-700 transition duration-300">
                        Saqlash
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
