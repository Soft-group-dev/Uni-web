<?php

namespace App\Http\Controllers;

use App\Events\ContactStatusUpdatedEvent;
use App\Models\Contact;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ContactController extends Controller
{



    public function index()
    {
        $contacts = Contact::whereNull('status')->orderBy('created_at', 'desc')->paginate(10);
        $RespondedContact = Contact::whereNotNull('status')->orderBy('created_at', 'desc')->paginate(10);
        return view('back-end.contact.index', compact('contacts', 'RespondedContact'));
    }


    public function submitForm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|regex:/^\+998-\d{2}-\d{3}-\d{2}-\d{2}$/',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:5',
            'status' => 'nullable|string',
            'short_message' => 'nullable|string'
        ]);

        Contact::create($request->all());


        Alert::success('Muvaffaqiyatli!', 'Xabaringiz yuborildi! ');
        return redirect()->back();
    }
    // app/Http/Controllers/Admin/ContactController.php
    public function updateStatus(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->status = $request->status; // select-dan kelgan qiymat
        $contact->short_message = $request->short_message; // select-dan kelgan qiymat
        $contact->save();

        event(new ContactStatusUpdatedEvent($contact));
        Alert::success('Muvaffaqiyatli!', 'Xabarga status berildi! ');
        return back()->with('success', 'Status yangilandi');
    }

}

