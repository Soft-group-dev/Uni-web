@extends('front-end.master')
@section('content')
<main class="py-10 bg-gray-50">

  <!-- Page Title -->
  <div class="max-w-5xl mx-auto px-4 mb-10">
    <h1 class="text-3xl font-bold text-gray-800">Akademik dasturlar</h1>
    <p class="text-gray-500 mt-2">Kredit-modul tizimi haqida</p>
  </div>

  <div class="max-w-5xl mx-auto px-4 space-y-8">

    <!-- Intro -->
    <div class="bg-white p-6 rounded-2xl shadow-sm">
      <h2 class="text-xl font-semibold mb-3">Kredit-modul tizimi</h2>
      <p class="text-gray-600">
        Universitetda kredit-modul tizimi — bu fanlarni kreditlar orqali baholash va o‘qish tizimi.
      </p>
    </div>

    <!-- Sodda qilib -->
    <div class="bg-white p-6 rounded-2xl shadow-sm">
      <h3 class="font-semibold mb-3">Sodda qilib:</h3>
      <ul class="list-disc pl-5 text-gray-600 space-y-1">
        <li>Har bir fan kreditga ega (3, 5 va hokazo)</li>
        <li>Semestr oxirida baho olasiz (A, B, C)</li>
        <li>GPA hisoblanadi</li>
      </ul>
    </div>

    <!-- Kredit -->
    <div class="bg-white p-6 rounded-2xl shadow-sm">
      <h3 class="font-semibold mb-3">Kredit nima?</h3>
      <p class="text-gray-600 mb-3">Kredit — fan og‘irligi yoki hajmi</p>

      <div class="flex gap-2 flex-wrap">
        <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm">Ingliz tili — 3</span>
        <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm">Matematika — 5</span>
        <span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-sm">Informatika — 4</span>
      </div>

      <p class="text-gray-500 mt-3 text-sm">Ko‘p kredit = muhim fan</p>
    </div>

    <!-- GPA -->
    <div class="bg-white p-6 rounded-2xl shadow-sm">
      <h3 class="font-semibold mb-3">GPA nima?</h3>
      <p class="text-gray-600 mb-4">O‘rtacha baho</p>

      <div class="space-y-2 text-sm">
        <div>
          <p>Matematika (A)</p>
          <div class="w-full bg-gray-200 h-2 rounded">
            <div class="bg-green-500 h-2 rounded" style="width:100%"></div>
          </div>
        </div>

        <div>
          <p>Ingliz tili (B)</p>
          <div class="w-full bg-gray-200 h-2 rounded">
            <div class="bg-yellow-500 h-2 rounded" style="width:75%"></div>
          </div>
        </div>

        <div>
          <p>Informatika (A)</p>
          <div class="w-full bg-gray-200 h-2 rounded">
            <div class="bg-green-500 h-2 rounded" style="width:100%"></div>
          </div>
        </div>
      </div>

      <p class="mt-4 font-semibold">GPA: 3.7</p>
    </div>

    <!-- Process -->
    <div class="bg-white p-6 rounded-2xl shadow-sm">
      <h3 class="font-semibold mb-3">Qanday ishlaydi?</h3>
      <ul class="list-disc pl-5 text-gray-600 space-y-1">
        <li>Fan tanlaysiz</li>
        <li>Kredit to‘playsiz</li>
        <li>Baho olasiz</li>
        <li>GPA chiqadi</li>
      </ul>
    </div>

    <!-- Benefits -->
    <div class="bg-white p-6 rounded-2xl shadow-sm">
      <h3 class="font-semibold mb-3">Nega muhim?</h3>
      <ul class="list-disc pl-5 text-gray-600 space-y-1">
        <li>Stipendiya olish</li>
        <li>Grantga o‘tish</li>
        <li>Chet elda o‘qish</li>
        <li>Ishga kirish</li>
      </ul>
    </div>

  </div>

</main>
@endsection