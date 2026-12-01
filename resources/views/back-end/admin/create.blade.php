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
  <div class="max-w-3xl w-full space-y-8 bg-white/90 backdrop-blur-md p-10 rounded-2xl shadow-2xl transform transition-all duration-500 hover:scale-[1.01]">
    <div class="text-center">
      <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight animate-fadeIn">Create User</h2>
      <p class="mt-2 text-sm text-gray-500">To‘ldiring va saqlang</p>
    </div>

    <form action="{{ route('users.store') }}" method="POST" class="space-y-6 animate-slideUp">
      @csrf
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Name -->
        <div>
          <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Name</label>
          <input type="text" id="name" name="name"
            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300 "
            placeholder="Ism" required>
        </div>

        <!-- Email -->
        <div>
          <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
          <input type="email" id="email" name="email"
            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
            placeholder="Email" required>
        </div>

        <!-- Password -->
        <div>
          <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Parol</label>
          <input type="password" id="password" name="password"
            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
            placeholder="Parol" required>
        </div>

        <!-- Roles -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Role tanlang</label>
          <select name="roles[]" multiple
            class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
            @foreach ($roles as $role)
            <option value="{{ $role->name }}">{{ $role->name }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="flex justify-end gap-4 pt-6">
        <a href="{{ route('users.index') }}"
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

<!-- JS Animations -->
<script>
  // Floating bubbles generator
  const container = document.getElementById('bubbles-bg');
  for (let i = 0; i < 25; i++) {
    const bubble = document.createElement('div');
    bubble.classList.add('bubble');
    const size = Math.random() * 80 + 20;
    bubble.style.width = `${size}px`;
    bubble.style.height = `${size}px`;
    bubble.style.left = `${Math.random() * 100}%`;
    bubble.style.animationDuration = `${8 + Math.random() * 6}s`;
    bubble.style.animationDelay = `${Math.random() * 5}s`;
    container.appendChild(bubble);
  }

  // Smooth fade-in effect
  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".animate-fadeIn, .animate-slideUp").forEach(el => {
      el.style.opacity = 0;
      el.style.transform = "translateY(20px)";
      setTimeout(() => {
        el.style.transition = "all 1s ease";
        el.style.opacity = 1;
        el.style.transform = "translateY(0)";
      }, 100);
    });
  });

  // Pulse effect on button hover
  const btn = document.querySelector(".pulse-on-hover");
  if (btn) {
    btn.addEventListener("mouseover", () => {
      btn.animate([{ transform: "scale(1)" }, { transform: "scale(1.05)" }, { transform: "scale(1)" }], {
        duration: 600,
        iterations: 1,
      });
    });
  }
</script>
@endsection
