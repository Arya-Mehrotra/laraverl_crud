<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class Website extends Controller
{
    public function index(){
       
        return view('registration');
    
    }
    public function save_data(Request $request){
        //data collection
        $fn=$request->input('first_name');
        $ln=$request->input('last_name');
        $email=$request->input('email');
        $dob=$request->input('dob');
        $phone=$request->input('phone');
        $gender=$request->input('gender');
        $blood_group=$request->input('blood_group');
        $address=$request->input('address');
        $city=$request->input('city');
        $state=$request->input('state');
        $pincode=$request->input('postal_code');
        $course=$request->input('course');
        $department=$request->input('department');
        $en=$request->input('enrollment_number');
        $admission_year=$request->input('admission_year');
        $parent_name=$request->input('parent_name');
        $parent_phone=$request->input('parent_phone');
        $photo=$request->file('photo');
       
       //check if file exists or not
       if($request->hasFile('photo') && $request->file('photo')->isValid()){
        //validate data
        $request->validate([
            'first_name'=>'required|alpha',
            'last_name'=>'required|alpha',
            'email'=>'required|email',
            'dob'=>'required',
            'phone'=>'required|numeric',
            'gender'=>'required',
            'blood_group'=>'required',
            'address'=>'required',
            'city'=>'required|alpha',
            'state'=>'required|alpha',
            'postal_code'=>'required|numeric',
            'course'=>'required',
            'department'=>'required',
            'enrollment_number'=>'required',
            'admission_year'=>'required',
            'parent_name'=>'required',
            'parent_phone'=>'required|numeric',
        ]);
$pic_name=$request->photo->getClientOriginalName();
$query=DB::insert("insert into student_register(first_name,last_name,email,dob,phone,gender,blood_group,address,city,state,postal_code,
course,department,enrollment_num,year_of_admission,parent_name,parent_contact,pic) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
["$fn","$ln","$email","$dob","$phone","$gender","$blood_group","$address","$city","$state","$pincode","$course","$department","$en","$admission_year","$parent_name","$parent_phone","$pic_name"]);
  if($query){
//store image
$request->photo->storeAs('pic',$pic_name);
return back()->with('success','Data Save Successfull');
  }    
}else{
 return back()->with('fail','Error Cannot Create');
    } 
    }
public function records(){
    $records=DB::select('select * from student_register');
    return view('records',['sturecords'=>$records]);
}
public function update_record($id){
 $record=DB::select('select * from student_register where id="'.$id.'"');
 return view('registration',['sturecord'=>$record]);
}
}
