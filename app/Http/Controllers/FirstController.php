<?php

namespace App\Http\Controllers;

use App\Models\accepted_applicant;
use App\Models\medical_job;
use App\Models\Contact;
use Illuminate\Http\Request;

class FirstController extends Controller
{
    //
    public function about(){
    return view('about');
}
public function jops(){
    // جلب الوظائف مع ترتيب الأحدث أولاً
    $jop = medical_job::orderBy('id', 'desc')->get();

    return view('jops', compact('jop'));
}
public function Contact(){
    return view('Contact');

}
public function storesendContact(Request $request){

        // التحقق من صحة البيانات
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // حفظ البيانات في جدول contacts
        Contact::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        // إعادة توجيه مع رسالة نجاح
        return back()->with('success', 'تم إرسال رسالتك بنجاح، سوف نتواصل معك قريبًا.');
    // return view('storesendContact');

}
public function services(){
    return view('services');

}
public function Readmore(){
    return view('Readmore');

}
public function acceptedapplicants(){
    $acceptedapplicants=accepted_applicant::all();
    return view('acceptedapplicants',['acceptedapplicants'=>$acceptedapplicants]);

}

}
