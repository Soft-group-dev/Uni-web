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
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Ustozni tahrirlash</h2>
                <p class="mt-2 text-sm text-gray-500">Ma'lumotlarni yangilang va saqlang</p>
            </div>

            <form action="{{ route('ustoz.update', $teacher->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 animate-slideUp">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Ism --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Ism</label>
                        <input type="text" name="name" value="{{ old('name', $teacher->name) }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('name') border-red-500 @enderror"
                            placeholder="O'qituvchi ismini kiriting">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Familiya --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Familiya</label>
                        <input type="text" name="surname" value="{{ old('surname', $teacher->surname) }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('surname') border-red-500 @enderror"
                            placeholder="O'qituvchi familiyasini kiriting">
                        @error('surname')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tug'ilgan sana --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tug'ilgan sana</label>
                        <input type="date" name="birthday" value="{{ old('birthday', $teacher->birthday) }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('birthday') border-red-500 @enderror">
                        @error('birthday')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Mutaxassisligi --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Mutaxassisligi</label>
                        <input type="text" name="specialist" value="{{ old('specialist', $teacher->specialist) }}"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('specialist') border-red-500 @enderror"
                            placeholder="Mutaxassislikni kiriting">
                        @error('specialist')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Darajasi --}}
                    <div class="">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Darajasi</label>
                        <select name="teacher_position"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('teacher_position') border-red-500 @enderror">
                            <option value="">Lavozimni tanlang</option>
                            @foreach ($positions as $key => $label)
                                <option value="{{ $key }}"
                                    {{ old('teacher_position', $teacher->teacher_position) == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('teacher_position')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Lavozim</label>
                        <select name="role"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('teacher_position') border-red-500 @enderror">

                            <option value="Direktor" {{ old('role', $teacher->role) == 'Direktor' ? 'selected' : '' }}>
                                Direktor</option>
                            <option value="Rektor" {{ old('role', $teacher->role) == 'Rektor' ? 'selected' : '' }}>Rektor
                            </option>
                            <option value="Prorektor" {{ old('role', $teacher->role) == 'Prorektor' ? 'selected' : '' }}>
                                Prorektor</option>
                            <option value="Dekan" {{ old('role', $teacher->role) == 'Dekan' ? 'selected' : '' }}>Dekan
                            </option>
                            <option value="Dekan o'rinbosari"
                                {{ old('role', $teacher->role) == "Dekan o'rinbosari" ? 'selected' : '' }}>Dekan
                                o'rinbosari</option>
                            <option value="Kanfedra mudiri"
                                {{ old('role', $teacher->role) == 'Kanfedra mudiri' ? 'selected' : '' }}>Kanfedra mudiri
                            </option>
                            <option value="Katta O'qituvchi"
                                {{ old('role', $teacher->role) == "Katta O'qituvchi" ? 'selected' : '' }}>Katta o'qituvchi
                            </option>
                            <option value="O'qituvchi" {{ old('role', $teacher->role) == "O'qituvchi" ? 'selected' : '' }}>
                                O'qituvchi</option>
                            <option value="Assistent O'qituvchi"
                                {{ old('role', $teacher->role) == "Assistent O'qituvchi" ? 'selected' : '' }}>Assistent
                                o'qituvchi</option>
                            <option value="Tadqiqotchi"
                                {{ old('role', $teacher->role) == 'Tadqiqotchi' ? 'selected' : '' }}>Tadqiqotchi</option>
                            <option value="Yordamchi O'qituvchi"
                                {{ old('role', $teacher->role) == "Yordamchi O'qituvchi" ? 'selected' : '' }}>Yordamchi
                                o'qituvchi</option>
                            <option value="Postdoktoral Tadqiqotchi"
                                {{ old('role', $teacher->role) == 'Postdoktoral Tadqiqotchi' ? 'selected' : '' }}>
                                Postdoktoral tadqiqotchi</option>
                            <option value="Tadqiqot Assistenti"
                                {{ old('role', $teacher->role) == 'Tadqiqot Assistenti' ? 'selected' : '' }}>Tadqiqot
                                assistenti</option>
                            <option value="Laboratoriya Rahbari"
                                {{ old('role', $teacher->role) == 'Laboratoriya Rahbari' ? 'selected' : '' }}>Laboratoriya
                                rahbari</option>
                            <option value="Kurs Koordinatori"
                                {{ old('role', $teacher->role) == 'Kurs Koordinatori' ? 'selected' : '' }}>Kurs
                                koordinatori</option>
                            <option value="Akademik Maslahatchi"
                                {{ old('role', $teacher->role) == 'Akademik Maslahatchi' ? 'selected' : '' }}>Akademik
                                maslahatchi</option>
                            <option value="Registrator"
                                {{ old('role', $teacher->role) == 'Registrator' ? 'selected' : '' }}>Registrator</option>
                        </select>
                        @error('teacher_position')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- Rasm yuklash --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Rasm yuklash</label>
                        <input type="file" name="image"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('image') border-red-500 @enderror">
                        @if ($teacher->image)
                            <div class="mt-3">
                                <img src="{{ asset('storage/' . $teacher->image) }}"
                                    class="rounded-xl max-h-32 shadow-md border border-gray-200">
                            </div>
                        @endif
                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Qisqa ma'lumot (full width) --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Qisqa ma'lumot</label>
                    <textarea name="short_content" id="editor" rows="4"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 @error('short_content') border-red-500 @enderror"
                        placeholder="Mutaxassis haqida qisqacha">{{ old('short_content', $teacher->short_content) }}</textarea>
                    @error('short_content')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tugmalar --}}
                <div class="flex justify-end gap-4 pt-6">
                    <a href="{{ route('ustoz.index') }}"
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
