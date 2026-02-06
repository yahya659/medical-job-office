<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\medical_job;

class ApplicationController extends Controller
{
    // حفظ طلب التقديم
    public function formgop($jopid){
           $job = medical_job::findOrFail($jopid);
        return view('formgop',compact('job'));
    }
    public function store(Request $request)
    {
        // التحقق من البيانات (Validation)
        $validated = $request->validate([
            'job_id' => 'required|exists:medical_jobs,id',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'medical_field' => 'required|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'cv' => 'required|mimes:pdf,doc,docx|max:2048', // PDF/DOC
            'license' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        // رفع الملفات
        if ($request->hasFile('cv')) {
            $validated['cv'] = $request->file('cv')->store('uploads/cv', 'public');
        }

        if ($request->hasFile('license')) {
            $validated['license'] = $request->file('license')->store('uploads/license', 'public');
        }

        // حفظ الطلب
        Application::create($validated);

        return back()->with('success', '  تم التقديم في الوضيفه بنجاح');
        // return redirect('/');
    }
}
