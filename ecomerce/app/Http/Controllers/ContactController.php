<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function index()
    {
        $contacts = Contact::where('user_id', Auth::id())->latest()->get();
        return view('contacts.index', compact('contacts'));
    }

    public function store(Request $req)
    {
        $rules = [
            'message' => 'required|string|min:5|max:500',
        ];

        if (!Auth::check()) {
            $rules['name'] = 'required|string|min:2|max:100';
            $rules['email'] = 'required|email|max:150';
        }

        $validated = $req->validate($rules);

        $data = [
            'message' => $validated['message'],
            'reply' => null,
        ];

        if (Auth::check()) {
            $data['user_id'] = Auth::id();
            $data['name'] = Auth::user()->name;
            $data['email'] = Auth::user()->email;
        } else {
            $data['name'] = $validated['name'];
            $data['email'] = $validated['email'];
        }

        Contact::create($data);

        return back()->with('success', 'Message sent successfully!');
    }

    public function reply(Request $req, $contact)
    {
        if (is_numeric($contact)) {
            $contact = Contact::findOrFail($contact);
        }
        
        $this->authorize('update', $contact);

        $validated = $req->validate([
            'reply' => 'required|string|min:5|max:500',
        ]);

        $contact->update(['reply' => $validated['reply']]);

        return back()->with('success', 'Reply sent successfully!');
    }

    public function destroy($contact)
    {
        if (is_numeric($contact)) {
            $contact = Contact::findOrFail($contact);
        }
        
        $this->authorize('delete', $contact);
        
        $contact->delete();

        return back()->with('success', 'Message deleted successfully!');
    }
}