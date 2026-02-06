<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\medical_job;
use Illuminate\Http\Request;
use Carbon\Carbon;//للتعامل مع التاريخ والوقت بسهولة.
use App\Models\accepted_applicant;

class DashboardController extends Controller
{
    //
    public function jopadmin(){
        $jopadmin=medical_job::all();
        return view('layouts.dashboard.jops',['jpadmin'=>$jopadmin]);
    }
    public function addjop(){

        return view('layouts.dashboard.addjop');
    }
  public function storeaddjop(Request $request)
{
    $request->validate([
        'title'          => 'required|string|max:255',
        'medical_field'  => 'required|string|max:255',
        'city'           => 'required|string|max:255',
        'description'    => 'required|string',
        'requirements'   => 'nullable|string',
    ]);

    $storeaddjop = new medical_job();
    $storeaddjop->title = $request->title;
    $storeaddjop->medical_field = $request->medical_field;
    $storeaddjop->city = $request->city;
    $storeaddjop->description = $request->description;
    $storeaddjop->requirements = $request->requirements;
    $storeaddjop->save();

    return redirect('/jopadmin')->with('success', 'تمت إضافة الوظيفة بنجاح');
}

   public function deletejop($id){
    $deletejop=medical_job::find($id);
    $deletejop->delete();
    return redirect('/jopadmin')->with('success', '  تم حذف  الوضيفه بنجاح');;
   }
 public function editjop($id){

$editjop=medical_job::find($id);

        return view('layouts.dashboard.editjop',['editjop'=>$editjop]);
    }
 public function storeeditjop(Request $request){
       $request->validate([
        'title'          => 'required|string|max:255',
        'medical_field'  => 'required|string|max:255',
        'city'           => 'required|string|max:255',
        'description'    => 'required|string',
        'requirements'   => 'nullable|string',
    ]);

$editeproduct = medical_job::findOrFail($request->id);
    $editeproduct->title=$request->title;
        $editeproduct->medical_field=$request->medical_field;
        $editeproduct->city=$request->city;
        $editeproduct->description=$request->description;
        $editeproduct->requirements=$request->requirements;
        $editeproduct->save();
        return redirect('/jopadmin')->with('success', '  تم تعديل  الوضيفه بنجاح');;
    }

    public function application(){
        $application=Application::all();
        return view('layouts.dashboard.application',['application'=>$application]);
    }
    public function addacceptedapplicants(){

        return view('layouts.dashboard.addacceptedapplicants');
    }
    public function storeaddacceptedapplicants(Request $request){


        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'job_title' => 'required|string|max:255',
            'photo' => 'nullable|image|max:2048', // صورة jpg/png حتى 2MB
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
        }

        accepted_applicant::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'job_title' => $request->job_title,
            'photo' => $photoPath,
        ]);

        return redirect('addacceptedapplicants')->with('success', 'تم إضافة المقبول بنجاح');

        // return view('layouts.dashboard.storeaddacceptedapplicants');
    }

}



