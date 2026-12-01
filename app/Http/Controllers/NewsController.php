<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::all();

        // So‘nggi 12 oy uchun statistika (1-yanvardan boshlab)
        $currentYear = now()->year;
        $dates = collect(range(0, 11))->map(fn($i) => now()->create($currentYear, $i+1, 1)->format('M Y'));
        $counts = $dates->map(function($monthYear) {
            [$month, $year] = explode(' ', $monthYear);
            $monthNum = date('m', strtotime($month));
            return News::whereYear('created_at', $year)->whereMonth('created_at', $monthNum)->count();
        });

        // Kategoriyalar bo‘yicha statistika
        $categories = News::select('category')
            ->groupBy('category')
            ->pluck('category')
            ->toArray();

        $categoryCounts = array_map(fn($cat) => News::where('category', $cat)->count(), $categories);

        $totalCategory = News::count();

        return view('back-end.news.index', compact(
            'news',
            'dates',
            'counts',
            'categories',
            'categoryCounts',
            'totalCategory'
        ));
    }

    public function create()
    {
        return view('back-end.news.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        News::create($data);

        
        Alert::success('Muvaffaqiyatli', 'Yangilik muvaffaqiyatli qo‘shildi!');

        return redirect()->route('news.index');
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('back-end.news.edit', compact('news'));
    }

    public function show($id)
    {
        $news = News::findOrFail($id);
        return view('front-end.news-details', compact('news'));
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            if ($news->image && Storage::disk('public')->exists($news->image)) {
                Storage::disk('public')->delete($news->image);
            }
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($data);

        
        Alert::success('Yangilandi', 'Yangilik muvaffaqiyatli yangilandi!');

        return redirect()->route('news.index');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);

        if ($news->image && Storage::disk('public')->exists($news->image)) {
            Storage::disk('public')->delete($news->image);
        }

        $news->delete();

      
        Alert::error(' O‘chirildi', 'Yangilik muvaffaqiyatli o‘chirildi!');

        return redirect()->route('news.index');
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'short_content' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    }
}
