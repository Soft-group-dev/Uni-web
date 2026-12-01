@extends('front-end.master')

@section('content')
    <script src="https://cdn.tailwindcss.com"></script>

    <main class=" bg-gradient-to-tr from-indigo-50 to-purple-100 py-12 px-4 md:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">

            {{-- Sidebar --}}
            <aside class="md:col-span-1 bg-white/90   backdrop-blur-md rounded-2xl shadow-lg p-6 flex flex-col space-y-6">
                <div class="flex flex-col items-center">
                    <img src="{{ Auth::user()->profile_photo_url ?? asset('Front-end/assets/img/person/default.jfif') }}"
                        alt="User Avatar"
                        class="w-24 h-24 rounded-full border-4 border-indigo-200 object-cover shadow-md mb-3">
                    <h2 class="text-xl font-semibold text-gray-800">{{ Auth::user()->name }}</h2>
                    <a href="{{ route('profile.show') }}" class="text-lg">Edit profile</a>

                </div>

                <div class="flex flex-col space-y-3">
                    <a href="{{ route('notifications.readAll') }}"
                        class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-xl py-2 shadow transition">
                        Hammasini o‘qildi
                    </a>

                    <form action="{{ route('clearAll') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white font-medium rounded-xl py-2 shadow transition">
                            Tozalash
                        </button>
                    </form>
                </div>


            </aside>

            {{-- Main Content --}}
            <section class="md:col-span-3 bg-white/90 backdrop-blur-md rounded-2xl shadow-xl p-6 flex flex-col space-y-6">
                <div class="flex justify-between items-center mb-4">
                    <h1 class="text-3xl font-bold text-gray-800">Yangi Xabarlar</h1>
                    <span class="text-gray-500">O‘qilmagan: <b
                            class="text-indigo-900">{{ Auth::user()->unreadNotifications->count() }}</b></span>
                </div>

                @php
                    $notifications = Auth::user()->notifications()->latest()->get();
                @endphp

                @if ($notifications->count())
                    <div class="grid grid-cols-1 gap-4">
                        @foreach ($notifications as $notification)
                            <div
                                class="flex justify-between items-start p-4 rounded-xl bg-gray-50 shadow hover:shadow-md transition gap-4 flex-col md:flex-row">
                                <div class="flex-1 flex flex-col gap-2">
                                    <h2 class="font-semibold text-gray-800 break-words">
                                        {{ $notification->data['title'] ?? 'Title mavjud emas' }} </h2>
                                    <p class="text-gray-600">
                                        {{ strip_tags($notification->data['message'] ?? 'Xabar mavjud emas') }}</p>
                                    <p class="text-sm text-gray-500">
                                        {{ $notification->created_at->locale('uz_Latn')->diffForHumans() }}</p>
                                    <p class="text-gray-700 text-sm">
                                        @if (isset($notification->data['from']) && $notification->data['from'] === 'Yuboruvchi: Admin')
                                            <span class=" font-medium">Yuboruvchi: Admin</span>
                                        @endif
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 mt-2 md:mt-0">
                                    @if (!$notification->read_at)
                                        <a href="{{ route('notifications.read', $notification->id) }}"
                                            class="px-3 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition text-sm">
                                            O‘qish
                                        </a>
                                    @else
                                        <span
                                            class="px-3 py-1 rounded-full bg-gray-300 text-gray-700 text-xs">O‘qilgan</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 text-gray-500">
                        <p class="text-lg font-medium">Hozircha xabar yo‘q</p>
                        <p class="text-sm">Yangi bildirishnomalar chiqqanda bu yerda paydo bo‘ladi.</p>
                    </div>
                @endif
            </section>

        </div>
    </main>
@endsection
