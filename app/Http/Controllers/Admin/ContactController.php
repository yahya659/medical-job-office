<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->paginate(10); // 10 رسائل لكل صفحة
        return view('layouts.dashboard.contacts', compact('contacts'));
    }
}
