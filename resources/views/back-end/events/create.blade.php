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
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Yangi tadbir qo'shish</h2>
                <p class="mt-2 text-sm text-gray-500">To'ldiring va saqlang</p>
            </div>

            <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 animate-slideUp">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Sarlavha --}}
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">Sarlavha</label>
                        <input type="text" id="title" name="title"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            placeholder="Sarlavha" required>
                    </div>

                    {{-- Asosiy rasm --}}
                    <div>
                        <label for="image" class="block text-sm font-semibold text-gray-700 mb-1">Asosiy rasm</label>
                        <input type="file" id="image" name="image"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                    </div>

                    {{-- Boshlanish vaqti --}}
                    <div>
                        <label for="start_time" class="block text-sm font-semibold text-gray-700 mb-1">Boshlanish
                            vaqti</label>
                        <input type="datetime-local" id="start_time" name="start_time"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            required>
                    </div>

                    {{-- Tugash vaqti --}}
                    <div>
                        <label for="end_time" class="block text-sm font-semibold text-gray-700 mb-1">Tugash vaqti</label>
                        <input type="datetime-local" id="end_time" name="end_time"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            required>
                    </div>

                    {{-- Manzil --}}
                    <div>
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-1">Manzil</label>
                        <input type="text" id="address" name="address"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            placeholder="Manzil" required>
                    </div>

                    {{-- Tadbir turi --}}
                    <div>
                        <label for="category" class="block text-sm font-semibold text-gray-700 mb-1">Tadbir turi</label>
                        <select id="category" name="category"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                            <option value="Akademik">Akademik</option>
                            <option value="Sport">Sport</option>
                            <option value="Madaniy">San'at & Madaniyat</option>
                            <option value="Trening">Trening dasr</option>
                            <option value="Seminar">Seminar</option>
                            <option value="Musobaqalar">Musobaqalar</option>
                        </select>
                    </div>

                    {{-- Tashkilotchi ismi --}}
                    <div>
                        <label for="organizer_name" class="block text-sm font-semibold text-gray-700 mb-1">Tashkilotchi
                            ismi</label>
                        <input type="text" id="organizer_name" name="organizer_name"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            placeholder="Tashkilotchi ismi" required>
                    </div>

                    {{-- Tashkilotchi rasmi --}}
                    <div>
                        <label for="organizer_image" class="block text-sm font-semibold text-gray-700 mb-1">Tashkilotchi
                            rasmi</label>
                        <input type="file" id="organizer_image" name="organizer_image"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                    </div>
                </div>

                {{-- Tadbir haqida ma'lumot (full width) --}}
                <div>
                    <label for="about" class="block text-sm font-semibold text-gray-700 mb-1">Tadbir haqida
                        ma'lumot</label>
                    <textarea id="editor" name="about" rows="6"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Tadbir haqida batafsil ma'lumot yozing..."></textarea>
                </div>

                {{-- Highlights --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Highlights</label>
                    <div id="highlights-wrapper" class="space-y-3">
                        <div class="flex gap-2">
                            <input type="text" name="highlights[]"
                                class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                                placeholder="Biror highlight yozing">
                            <button type="button"
                                class="add-highlight px-4 py-2 bg-green-500 text-white rounded-xl font-semibold shadow hover:bg-green-600 transition duration-300">+</button>
                        </div>
                    </div>
                </div>

                {{-- Tugmalar --}}
                <div class="flex justify-end gap-4 pt-6">
                    <a href="{{ route('events.index') }}"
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const wrapper = document.getElementById('highlights-wrapper');

            wrapper.addEventListener('click', function(e) {
                if (e.target.classList.contains('add-highlight')) {
                    let div = document.createElement('div');
                    div.classList.add('flex', 'gap-2');
                    div.innerHTML = `
                    <input type="text" name="highlights[]" class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300" placeholder="Biror highlight yozing">
                    <button type="button" class="remove-highlight px-4 py-2 bg-red-500 text-white rounded-xl font-semibold shadow hover:bg-red-600 transition duration-300">-</button>
                `;
                    wrapper.appendChild(div);
                }

                if (e.target.classList.contains('remove-highlight')) {
                    e.target.parentElement.remove();
                }
            });
        });
    </script>
@endsection
