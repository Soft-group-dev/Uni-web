<?php

namespace App\Http\Controllers;

use App\Models\Campus;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class CampusController extends Controller
{
    public function index(Request $request)
    {
        $campuses = Campus::latest()->get();

        // 1 yil uchun oylar (janvar - dekabr) — lekin xoxlasangiz sana formatida ko‘rsatsin
        $year = now()->year;

        $dates = collect(range(1, 12))
            ->map(fn ($m) => Carbon::create($year, $m, 1)->format('Y-m-d'))
            ->toArray();

        $campusCounts = collect(range(1, 12))
            ->map(fn ($m) => Campus::whereYear('created_at', $year)->whereMonth('created_at', $m)->count())
            ->toArray();

        $citiesQuery = Campus::select(
            DB::raw("COALESCE(NULLIF(address, ''), 'Unknown') as city"),
            DB::raw("COUNT(*) as total")
        )
            ->groupBy('city')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $cities = $citiesQuery->pluck('city')->toArray();
        $cityCampusCounts = $citiesQuery->pluck('total')->map(fn($v) => (int) $v)->toArray();

        return view('back-end.campus.index', compact(
            'campuses',
            'dates',
            'campusCounts',
            'cities',
            'cityCampusCounts'
        ));
    }

    public function create()
    {
        return view('back-end.campus.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'address' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:50',
        'email' => 'nullable|email|max:255',
        'short_info' => 'nullable|string',
        'location_iframe' => ['nullable', 'string', function($attribute, $value, $fail) {
            if (!empty($value)) {
                // Faqat Google Maps iframe src ga ruxsat
                if (!preg_match('/^<iframe.*src="https:\/\/www\.google\.com\/maps\/embed\?pb=.*"><\/iframe>$/', trim($value))) {
                    $fail('Faqat Google Maps iframe qo‘shishingiz mumkin!');
                }
            }
        }],
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Rasmni saqlash
    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('campus_images', 'public');
    }

    Campus::create($validated);

    Alert::success('Muvaffaqiyatli', 'Yangi campus qo‘shildi!');
    return redirect()->route('campuses.index');
}


    public function edit($id)
    {
        $campus = Campus::findOrFail($id);
        return view('back-end.campus.edit', compact('campus'));
    }

  public function update(Request $request, $id)
{
    $campus = Campus::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'address' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:50',
        'email' => 'nullable|email|max:255',
        'short_info' => 'nullable|string',
        'location_iframe' => ['nullable', 'string', function($attribute, $value, $fail) {
            if (!empty($value)) {
                // Faqat Google Maps iframe src ga ruxsat
                if (!preg_match('/^<iframe.*src="https:\/\/www\.google\.com\/maps\/embed\?pb=.*"><\/iframe>$/', trim($value))) {
                    $fail('Faqat Google Maps iframe qo‘shishingiz mumkin!');
                }
            }
        }],
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Rasmni yangilash
    if ($request->hasFile('image')) {
        if ($campus->image) {
            Storage::disk('public')->delete($campus->image);
        }
        $validated['image'] = $request->file('image')->store('campus_images', 'public');
    }

    $campus->update($validated);

    Alert::success('Yangilandi', 'Campus ma’lumotlari yangilandi!');
    return redirect()->route('campuses.index');
}


    public function destroy($id)
    {
        $campus = Campus::findOrFail($id);
        if ($campus->image) {
            Storage::disk('public')->delete($campus->image);
        }
        $campus->delete();

        Alert::success('O‘chirildi', 'Campus muvaffaqiyatli o‘chirildi!');
        return back();
    }
}
