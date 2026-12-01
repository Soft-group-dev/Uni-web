@extends('back-end.dashboard.master')
@section('content')
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom CSS va JS -->
    <link rel="stylesheet" href="{{ asset('Front-end/assets/css/animation.css') }}">
    <script src="{{ asset('Front-end/assets/js/animation.js') }}" defer></script>

    <!-- Animated bubbles background -->
    <div id="bubbles-bg"></div>

    <!-- Form section -->
    <div class="relative z-10 min-h-screen flex items-center justify-center bg-transparent py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl w-full space-y-8 bg-white/90 backdrop-blur-md p-10 rounded-2xl shadow-2xl">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Tadbirni tahrirlash</h2>
                <p class="mt-2 text-sm text-gray-500">Ma'lumotlarni yangilang va saqlang</p>
            </div>

            <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 animate-slideUp">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Sarlavha --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Sarlavha</label>
                        <input type="text" name="title"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ $event->title }}" placeholder="Sarlavha" required>
                    </div>

                    {{-- Asosiy rasm --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Asosiy rasm</label>
                        <input type="file" name="image"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                        @if ($event->image)
                            <div class="mt-3">
                                <img src="{{ asset('storage/' . $event->image) }}"
                                    class="rounded-xl max-h-32 shadow-md border border-gray-200">
                            </div>
                        @endif
                    </div>

                    {{-- Boshlanish vaqti --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Boshlanish vaqti</label>
                        <input type="datetime-local" name="start_time"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ $event->start_time }}" required>
                    </div>

                    {{-- Tugash vaqti --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tugash vaqti</label>
                        <input type="datetime-local" name="end_time"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ $event->end_time }}" required>
                    </div>

                    {{-- Manzil --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Manzil</label>
                        <input type="text" name="address"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ $event->address }}" placeholder="Manzil" required>
                    </div>

                    {{-- Tadbir turi --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tadbir turi</label>
                        <select name="category"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                            <option value="Akademik"
                                {{ old('category', $event->category) == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                            <option value="Sport" {{ old('category', $event->category) == 'Sport' ? 'selected' : '' }}>
                                Sport</option>
                            <option value="Madaniy" {{ old('category', $event->category) == 'Madaniy' ? 'selected' : '' }}>
                                San'at & Madaniyat</option>
                            <option value="Trening" {{ old('category', $event->category) == 'Trening' ? 'selected' : '' }}>
                                Trening dasr</option>
                            <option value="Seminar" {{ old('category', $event->category) == 'Seminar' ? 'selected' : '' }}>
                                Seminar</option>
                            <option value="Musobaqalar"
                                {{ old('category', $event->category) == 'Musobaqalar' ? 'selected' : '' }}>Musobaqalar
                            </option>
                        </select>
                    </div>

                    {{-- Tashkilotchi ismi --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tashkilotchi ismi</label>
                        <input type="text" name="organizer_name"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                            value="{{ $event->organizer_name }}" placeholder="Tashkilotchi ismi" required>
                    </div>

                    {{-- Tashkilotchi rasmi --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tashkilotchi rasmi</label>
                        <input type="file" name="organizer_image"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                        @if ($event->organizer_image)
                            <div class="mt-3">
                                <img src="{{ asset('storage/' . $event->organizer_image) }}"
                                    class="rounded-xl max-h-32 shadow-md border border-gray-200">
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Tadbir haqida ma'lumot (full width) --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tadbir haqida ma'lumot</label>
                    <textarea name="about" id="editor" rows="6"
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                        placeholder="Tadbir haqida batafsil ma'lumot yozing...">{{ old('about', $event->about) }}</textarea>
                </div>

                {{-- Highlights --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Highlights</label>
                    <div id="highlights-wrapper" class="space-y-3">
                        @php
                            $highlights = [];
                            if (isset($event) && $event->highlights) {
                                $highlights = is_array($event->highlights)
                                    ? $event->highlights
                                    : json_decode($event->highlights, true) ?? [];
                            }
                        @endphp

                        @if (count($highlights))
                            @foreach ($highlights as $highlight)
                                <div class="flex gap-2">
                                    <input type="text" name="highlights[]"
                                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                                        value="{{ $highlight }}">
                                    <button type="button"
                                        class="remove-highlight px-4 py-2 bg-red-500 text-white rounded-xl font-semibold shadow hover:bg-red-600 transition duration-300">
                                        −
                                    </button>
                                </div>
                            @endforeach
                            {{-- Bitta + tugma oxirida --}}
                            <div class="flex gap-2">
                                <input type="text" name="highlights[]"
                                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                                    placeholder="Biror highlight yozing">
                                <button type="button"
                                    class="add-highlight px-4 py-2 bg-green-500 text-white rounded-xl font-semibold shadow hover:bg-green-600 transition duration-300">
                                    +
                                </button>
                            </div>
                        @else
                            <div class="flex gap-2">
                                <input type="text" name="highlights[]"
                                    class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                                    placeholder="Biror highlight yozing">

                            </div>
                        @endif
                    </div>
                </div>


                {{-- Fotogalereya --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Fotogalereya (yangidan yuklasangiz eski
                        fayllar o'chadi)</label>
                    <input type="file" name="gallery[]" multiple
                        class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                </div>

                {{-- Tugmalar --}}
                <div class="flex justify-end gap-4 pt-6">
                    <a href="{{ route('events.index') }}"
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
