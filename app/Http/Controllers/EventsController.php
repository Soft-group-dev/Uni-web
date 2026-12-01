<?php

namespace App\Http\Controllers;

use App\Events\NewEventCreated;
use App\Models\Events;
use App\Models\User;
use App\Notifications\EventCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class EventsController extends Controller
{

    public function index()
    {
        $events = Events::latest()->get();


        $categories = Events::select('category')->groupBy('category')->pluck('category')->toArray();
        $categoryCounts = array_map(fn($cat) => Events::where('category', $cat)->count(), $categories);


        $currentYear = now()->year;
        $dates = collect(range(0, 11))->map(fn($i) => now()->create($currentYear, $i+1, 1)->format('M Y'));
        $dailyCounts = $dates->map(function($monthYear) {
            [$month, $year] = explode(' ', $monthYear);
            $monthNum = date('m', strtotime($month));
            return Events::whereYear('created_at', $year)->whereMonth('created_at', $monthNum)->count();
        });

        return view('back-end.events.index', compact('events', 'categories', 'categoryCounts', 'dates', 'dailyCounts'));
    }


    public function create()
    {
        return view('back-end.events.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after_or_equal:start_time',
            'address' => 'required|string|max:255',
            'highlights' => 'nullable|array',
            'highlights.*' => 'nullable|string|max:255',
            'organizer_name' => 'required|string|max:255',
            'organizer_image' => 'nullable|image|max:2048',
            'category' => 'required|string',
            'about' => 'required|string',
        ]);

        $event = new Events($request->only([
            'title',
            'start_time',
            'end_time',
            'address',
            'organizer_name',
            'category',
            'about'
        ]));

        $event->highlights = $request->highlights ? json_encode($request->highlights) : null;

        if ($request->hasFile('image')) {
            $event->image = $request->file('image')->store('events', 'public');
        }
        if ($request->hasFile('organizer_image')) {
            $event->organizer_image = $request->file('organizer_image')->store('events/organizers', 'public');
        }

        $event->save();

        Alert::success('Muvaffaqiyatli', 'Tadbir muvaffaqiyatli qo‘shildi!');
        $users = User::all();
        foreach ($users as $user) {
            $user->notify(new EventCreatedNotification($event));
        }
        return redirect()->route('events.index');
    }

    // 🔍 Bitta tadbirni ko‘rsatish (frontend)
    public function show($id)
    {
        $events = Events::findOrFail($id);
        $highlights = json_decode($events->highlights, true);

        return view('front-end.event-detail', compact('events', 'highlights'));
    }


    public function edit(Events $event)
    {

        return view('back-end.events.edit', compact('event'));
    }

    // 🔁 Tadbir yangilash
    public function update(Request $request, Events $event)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after_or_equal:start_time',
            'address' => 'required|string|max:255',
            'highlights' => 'nullable|array',
            'organizer_name' => 'required|string|max:255',
            'organizer_image' => 'nullable|image|max:2048',
            'category' => 'required|string',
            'about' => 'required|string',
        ]);

        $event->fill($request->only([
            'title',
            'start_time',
            'end_time',
            'address',
            'organizer_name',
            'category',
            'about'
        ]));

        $event->highlights = $request->highlights ? json_encode($request->highlights) : null;

        if ($request->hasFile('image')) {
            if ($event->image && Storage::disk('public')->exists($event->image)) {
                Storage::disk('public')->delete($event->image);
            }
            $event->image = $request->file('image')->store('events', 'public');
        }

        if ($request->hasFile('organizer_image')) {
            if ($event->organizer_image && Storage::disk('public')->exists($event->organizer_image)) {
                Storage::disk('public')->delete($event->organizer_image);
            }
            $event->organizer_image = $request->file('organizer_image')->store('events/organizers', 'public');
        }

        $event->save();

        Alert::success(' Yangilandi', 'Tadbir maʼlumotlari muvaffaqiyatli yangilandi!');
        return redirect()->route('events.index');
    }


    public function destroy(Events $event)
    {
        if ($event->image && Storage::disk('public')->exists($event->image)) {
            Storage::disk('public')->delete($event->image);
        }

        if ($event->organizer_image && Storage::disk('public')->exists($event->organizer_image)) {
            Storage::disk('public')->delete($event->organizer_image);
        }

        $event->delete();

        Alert::success(' O‘chirildi', 'Tadbir muvaffaqiyatli o‘chirildi!');
        return redirect()->route('events.index');
    }

    // 🔎 Tadbir qidirish (frontend)
    public function search(Request $request)
    {
        $query = $request->input('q');

        $events = Events::where('title', 'like', "%{$query}%")
            ->orWhere('about', 'like', "%{$query}%")
            ->get();

        Alert::info('Qidiruv', '"' . $query . '" bo‘yicha natijalar topildi!');
        return view('front-end.event-search', compact('events', 'query'));
    }
}
