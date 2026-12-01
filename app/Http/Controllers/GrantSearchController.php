<?php

namespace App\Http\Controllers;

use App\Models\Grant;
use Illuminate\Http\Request;

class GrantSearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        if (!$query) {
            return redirect()->back()->with('error', "Iltimos, qidiruv uchun matn kiriting!");
        }

        // Scout orqali qidiruv va pagination
        $grants = Grant::search($query)->paginate(10);

        if ($grants->isEmpty()) {
            return redirect()->back()->with('error', "“{$query}” bo‘yicha hech narsa topilmadi!");
        }

        return view('back-end.search.search', compact('grants', 'query'));
    }
}
