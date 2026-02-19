<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\information;
use App\Models\education;
use App\Models\experience;
use App\Models\skill;
use App\Models\invoice;
use App\Models\client;
use App\Models\users;
use App\Models\Certificate;
use App\Models\Activities;
use PDF;
use Illuminate\Support\Facades\Hash;
class InformationController extends Controller
{
//     public function add(Request $request)
//     {

//         // $uid = session('loggedin_user')->id;
//         // $information = information::find($uid);
//         $request->validate([
//             'first' => 'required',
//             'last' => 'required',
//             'age' => 'required',
//             'address' => 'required',
//             'dob' => 'required',
//             'phone' => 'required',
//             'name'=>'required',
//             'profile_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
//         ]);

//         $information = new information;
//         $information->first = $request->input('first');
//         $information->last = $request->input('last');
//         $information->name = $request->input('name');
//         if (Auth::user() && Auth::user()->Role == 2) {
//             $information->email = Auth::user()->email;
//         } else if(Auth::user() && Auth::user()->Role == 1) {
//             $request->validate([
//                 'email' => 'required',
//            ]);
//         }
//         $information->age = $request->input('age');
//         $information->email = $request->input('email');
//         $information->address = $request->input('address');
//         $information->dob = $request->input('dob');
//         $information->phone = $request->input('phone');
//         $information->password = Hash::make($request->input('password'));
//         if ($request->hasFile('profile_image')) {
//             $image = $request->file('profile_image');
//             $imageName = time() . '.' . $image->getClientOriginalExtension();
//             $image->move(public_path('uploads'), $imageName);
//             $information->profile_image = $imageName;
//         }
//         $information->save();
//         return redirect('/personaldetail')->withSuccess('Great! You have Successfully Added a Record');
//     }

//     public function display()
// {
//     $userRole = Auth::user()->Role;
//     $uid = Auth::user()->id;

//     if ($userRole == 1) {
//         $information = information::where('Role', '2')->get();
//     return view('admin.personaldetail', ['information' => $information]);

//     } elseif ($userRole == 2) {
//     $information = information::where('Role', '2')->where('id', $uid)->get();
//     return view('admin.personaldetail', ['information' => $information]);

//     }
// }
//      public function delete($id)
//     {
//         $information=information::find($id);
//         $information->delete();
//         return redirect('/personaldetail')->with('error', 'Data deleted successfully.');
//     }
//     public function editpersonal($id)
//     {
//         $information = information::find($id);
//         return view('admin.EditpersonalDetail', compact('information'));
//     }



//     public function updatepersonal(Request $request, $id)
//     {
//         $information = information::find($id);

//         $request->validate([
//             'first' => 'required',
//             'last' => 'required',
//             'age' => 'required',
//             'address' => 'required',
//             'dob' => 'required',
//             'phone' => 'required',
//             'profile_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
//         ]);

//         $information->First = $request->input('first');
//         $information->last = $request->input('last');
//         $information->age = $request->input('age');
//         $information->address = $request->input('address');
//         $information->dob = $request->input('dob');
//         $information->phone = $request->input('phone');

//         if ($request->hasFile('profile_image')) {
//             if ($information->profile_image && File::exists(public_path('uploads/' . $information->profile_image))) {
//                 File::delete(public_path('uploads/' . $information->profile_image));
//             }
//             $image = $request->file('profile_image');
//             $imageName = time() . '.' . $image->getClientOriginalExtension();
//             $image->move(public_path('uploads'), $imageName);
//             $information->profile_image = $imageName;
//         }
//         $information->save();
//         return redirect('/personaldetail')->with('success', 'Personal details updated successfully.');
//     }
//     public function addeducation(Request $request)
// {

//     $request->validate([
//         'Degree.*' => 'required',
//         'Institute.*' => 'required',
//         'G_year.*' => 'required',
//         'Duration.*' => 'required',
//     ]);

//     $uid =  Auth::user()->id;
//     $educationData = [];

//     foreach ($request->Degree as $key => $Degree) {
//         $educationData[] = [
//             'uid' => $uid,
//             'Degree' => $Degree,
//             'Institute' => $request->Institute[$key],
//             'G_year' => $request->G_year[$key],
//             'Duration' => $request->Duration[$key],
//             'created_at' => now(),
//             'updated_at' => now(),
//         ];
//     }

//     education::insert($educationData);

//     $msg = "Education added Successfully.";
//     return redirect('/educationdetail')->with('success', $msg);
// }

// public function show()
// {
//     $userRole = Auth::user()->Role;
//     $uid = Auth::user()->id;

//     if ($userRole == 1) {
//         $educationData = education::get();
//         return view('admin.educationdetail', ['educationData' => $educationData]);
//     } elseif ($userRole == 2) {
//         $educationData = education::where('uid', $uid)->get();
//         return view('admin.educationdetail', ['educationData' => $educationData]);
//     }
// }

// public function deleteeducation($id)
// {
//     $educationData=education::find($id);
//     $educationData->delete();
//     return redirect('/educationdetail')->with('error', 'Data deleted successfully.');
// }

// public function editeducation($id)
// {
//     $educationData = education::find($id);
//     return view('admin.updateducation', compact('educationData'));
// }
// public function updateeducation(Request $request, $id)
// {
//     $request->validate([
//         'Degree.*' => 'required',
//         'Institute.*' => 'required',
//         'G_year.*' => 'required',
//         'Duration.*' => 'required',
//     ]);

//     $education = education::findOrFail($id);
//     $education->update([
//         'Degree' => $request->input('Degree'),
//         'Institute' => $request->input('Institute'),
//         'G_year' => $request->input('G_year'),
//         'Duration' => $request->input('Duration'),
//     ]);

//     $msg = "Education details updated successfully.";
//     return redirect('/educationdetail')->with('success', $msg);
// }

// public function addexperience(Request $request)
// {
//     $request->validate([
//         'job.*' => 'required',
//         'Company.*' => 'required',
//         'start.*' => 'required',
//         'end.*' => 'required',
//     ]);
//     $uid =  Auth::user()->id;
//     $experienceData = [];

//     foreach ($request->input('job') as $key => $job) {
//         $experienceData[] = [
//             'uid' => $uid,
//             'Job_title' => $job,
//             'Company' => $request->Company[$key],
//             'start_date' => $request->start[$key],
//             'End_date' => $request->end[$key],
//             'created_at' => now(),
//             'updated_at' => now(),
//         ];
//     }

//     experience::insert($experienceData);
//     $msg = "Experience details added successfully.";
//      return redirect('/experiencedetail')->with('success', $msg);
// }

// public function showexperience()
// {
// $userRole = Auth::user()->Role;
//     $uid = Auth::user()->id;

//     if ($userRole == 1) {
//     $experienceData = experience::get();
//     return view('admin.experiencedetail', ['experienceData' => $experienceData]);
// } elseif ($userRole == 2) {
//         $experienceData = experience::where('uid', $uid)->get();
//         return view('admin.experiencedetail', ['experienceData' => $experienceData]);
//     }

// }
// public function deleteexperience($id)
// {
//     $experienceData=experience::find($id);
//     $experienceData->delete();
//     return redirect('/experiencedetail')->with('error', 'Data deleted successfully.');
// }

// public function editexperience($id)
// {
//     $experienceData = experience::find($id);
//     return view('admin.Editexperience', compact('experienceData'));
// }
// public function updateexperience(Request $request, $id)
// {
//     $request->validate([
//         'job.*' => 'required',
//         'Company.*' => 'required',
//         'start.*' => 'required',
//         'end.*' => 'required',
//     ]);

//     $experienceData = experience::findOrFail($id);

//     foreach ($request->input('job') as $key => $value) {
//         $experienceData->update([
//             'Job_title' => $value,
//             'Company' => $request->input('Company')[$key],
//             'start_date' => $request->input('start')[$key],
//             'End_date' => $request->input('end')[$key],
//         ]);
//     }

//     $msg = "Experience details updated successfully.";
//     return redirect('/experiencedetail')->with('success', $msg);
// }


// public function addSkills(Request $request)
// {
//     $request->validate([
//         'skill.*' => 'required|string|max:255',
//         'level.*' => 'required|in:Entry,Intermediate,Experienced,Senior',
//     ]);

//     $uid =  Auth::user()->id;

//     $skillsData = [];

//     foreach ($request->input('skill') as $key => $skill) {
//         $skillsData[] = [
//             'uid' => $uid,
//             'skill' => $skill,
//             'level' => $request->input('level')[$key],
//             'created_at' => now(),
//             'updated_at' => now(),
//         ];
//     }

//     skill::insert($skillsData);

//     $msg = "Skills Added Successfully.";
//     return redirect('/skilldetail')->with('success', $msg);
// }

// public function showskills()
// {
// $userRole =Auth::user()->Role;
//     $uid =Auth::user()->id;

//     if ($userRole == 1) {
//     $skillsData = skill::get();
//     return view('admin.skilldetail', ['skillsData' => $skillsData]);
// }elseif ($userRole == 2) {
//         $skillsData = skill::where('uid', $uid)->get();
//         return view('admin.skilldetail', ['skillsData' => $skillsData]);
//     }

// }
// public function deleteskills($id)
// {
//     $skillsData = skill::find($id);
//     $skillsData->delete();
//     return redirect('/skilldetail')->with('error', 'Data deleted successfully.');
// }

// public function editskills($id)
// {
//     $skillsData = skill::find($id);
//     return view('admin.updateskill', compact('skillsData'));
// }
// public function updateskill(Request $request, $id)
// {
//     $request->validate([
//         'skill.*' => 'required',
//         'level.*' => 'required',
//     ]);

//     $skillsData = skill::findOrFail($id);

//     foreach ($request->input('skill') as $key => $value) {
//         $skillsData->update([
//             'skill' => $value,
//             'level' => $request->input('level')[$key],
//         ]);
//     }

//     $msg = "skills details updated successfully.";
//     return redirect('/skilldetail')->with('success', $msg);
// }

// public function storeCertificates(Request $request)
// {
//     $request->validate([
//         'name.*' => 'required',
//         'Organization.*' => 'required',
//         'date.*' => 'required',
//     ]);

//     $uid =  Auth::user()->id;
// $certificatesData = [];
// foreach ($request->input('name') as $key => $name) {
//     $certificatesData[] = [
//         'uid' => $uid,
//         'Name' => $name,
//         'organization' => $request->Organization[$key],
//         'issue_date' => $request->date[$key],
//         'created_at' => now(),
//         'updated_at' => now(),
//     ];
// }

// Certificate::insert($certificatesData);

//     $msg = "Certificates details added successfully.";
//     return redirect('/certificatedetail')->with('success', $msg);
// }

// public function showcertificates()
// {
// $userRole = Auth::user()->Role;
//     $uid = Auth::user()->id;

//     if ($userRole == 1) {
//     $certificatesData = Certificate::get();
//     return view('admin.certificatedetail', ['certificatesData' => $certificatesData]);
// }elseif ($userRole == 2) {
//         $certificatesData = Certificate::where('uid', $uid)->get();
//         return view('admin.certificatedetail', ['certificatesData' => $certificatesData]);
//     }

// }
// public function deletecertificates($id)
// {
//     $certificatesData = Certificate::find($id);
//     $certificatesData->delete();
//     return redirect('/certificatedetail')->with('error', 'Data deleted successfully.');
// }

// public function editCertificates($id)
// {
//     $certificatesData = Certificate::findOrFail($id);
//     return view('admin.updatecertificates', compact('certificatesData'));
// }
// public function updateCertificates(Request $request, $id)
// {
//     $request->validate([
//         'name.*' => 'required',
//         'Organization.*' => 'required',
//         'date.*' => 'required|date',
//     ]);

//     $certificatesData = Certificate::findOrFail($id);

//     foreach ($request->input('name') as $key => $value) {
//         $certificatesData->update([
//             'Name' => $value,
//             'organization' => $request->input('Organization')[$key],
//             'issue_date' => $request->input('date')[$key],
//         ]);
//     }
//     $msg = " data updated successfully.";
//     return redirect('/certificatedetail')->with('success', $msg);
// }

// public function storeactivities(Request $request)
// {
//     $request->validate([
//         'name.*' => 'required',
//         'level.*' => 'required',
//     ]);

//     $uid =  Auth::user()->id;

// $activitiesData = [];

// foreach ($request->input('name') as $key => $name) {
//     $activitiesData[] = [
//         'uid' => $uid,
//         'Name' => $name,
//         'level' => $request->level[$key],
//         'created_at' => now(),
//         'updated_at' => now(),
//     ];
// }

// Activities::insert($activitiesData);

//     $msg = "Activities details added successfully.";
//     return redirect('/activitiesdetail')->with('success', $msg);
// }

// public function showactivities()
// {
// $userRole = Auth::user()->Role;
//     $uid = Auth::user()->id;

//     if ($userRole == 1) {
//     $activitiesData = Activities::get();
//     return view('admin.activitiesdetail', ['activitiesData' => $activitiesData]);
// }elseif ($userRole == 2) {
//         $activitiesData = Activities::where('uid', $uid)->get();
//         return view('admin.activitiesdetail', ['activitiesData' => $activitiesData]);
//     }

// }
// public function deleteactivities($id)
// {
//     $activitiesData = Activities::find($id);
//     $activitiesData->delete();
//     return redirect('/activitiesdetail')->with('error', 'Data deleted successfully.');
// }

// public function editActivities($id)
// {
//     $activitiesData = Activities::findOrFail($id);
//     return view('admin.updateactivities', compact('activitiesData'));
// }

// public function updateActivities(Request $request, $id)
// {
//     $request->validate([
//         'name' => 'required',
//         'level' => 'required',
//     ]);

//     $activityData = Activities::findOrFail($id);
//     $activityData->update([
//         'Name' => $request->input('name'),
//         'level' => $request->input('level'),
//     ]);

//     $msg = " data updated successfully.";
//     return redirect('/activitiesdetail')->with('success', $msg);
// }

// public function homecv()
// {
//     $user = Auth::user();

//     if ($user) {
//         if ($user->Role == 1) {
//             $invoices = invoice::count();
//         } else {
//             $invoices = invoice::where('uid', $user->id)->count();
//         }

//         return view('admin.home', compact('invoices'));
//     }
//     return view('admin.home');
// }
public function homecv()
{
    $user = Auth::user();

    if ($user) {
        if ($user->Role == 1) {
            $invoices = invoice::all(); 
        } else {
            $invoices = invoice::where('uid', $user->id)->get(); 
        }

        $invoiceCount = $invoices->count();
        $itemCount = 0;
        $expenseCount = 0;
        $mileageCount = 0;
        $timeCount = 0;

        foreach ($invoices as $invoice) {
            $data = json_decode($invoice->items, true);
            if ($data) {
                $itemCount += isset($data['items']) ? count($data['items']) : 0;
                $expenseCount += isset($data['expenses']) ? count($data['expenses']) : 0;
                $mileageCount += isset($data['mileages']) ? count($data['mileages']) : 0;
                $timeCount += isset($data['time']) ? count($data['time']) : 0;
            }
        }

        return view('admin.home', compact(
            'invoiceCount',
            'itemCount',
            'expenseCount',
            'mileageCount',
            'timeCount'
        ));
    }

    return view('admin.home')->with([
        'invoiceCount' => 0,
        'itemCount' => 0,
        'expenseCount' => 0,
        'mileageCount' => 0,
        'timeCount' => 0,
    ]);
}


// public function generatePDF($template)
// {
//     $user = Auth::user();
//     $information = Information::where('id', $user->id)->first();
//     $education = Education::where('uid', $user->id)->get();
//     $experience = Experience::where('uid', $user->id)->get();
//     $skill = Skill::where('uid', $user->id)->get();
//     $certificate = Certificate::where('uid', $user->id)->get();
//     $activities = Activities::where('uid', $user->id)->get();

//     switch ($template) {
//         case 'template_1':
//         case 'template_2':
//         case 'template_3':
//         case 'template_4':
//             $pdf = PDF::loadView('admin.' . $template, compact('information', 'education', 'experience', 'skill', 'certificate', 'activities'));
//             break;
//         default:
//             echo "Please Select Template First";
//             return;
//     }

//     // return $pdf->stream('.pdf');
//     return $pdf->download('.pdf');
// }

public function profile()
{
    $user = Auth::user();
    $information = Information::where('id', $user->id)->get();

    return view('admin.profile', compact('information'));
}
 }
