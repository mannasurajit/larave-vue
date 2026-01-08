<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class Postaddedit extends Controller
{
  public function addedit(Request $request,$id=null)
  {
    if($request->isMethod('post'))
    {
      
        $data=[
          'name'=>$request->title,
          'email'=>$request->email,
          'phone'=>$request->phone
        ];

        Student::insert($data);      

    } 

    if($request->isMethod('get'))
    {
        $data=$request->all();
        dd($data);
        $student=Student::find($id);
        $student->name=$request->title;
        $student->email=$request->email;
        $student->phone=$request->phone;
        $student->save();     

    }  

  } 
  
  public function editpost(Request $request,$id=null)
  {
     if($request->isMethod('post'))
    {        
        $student=Student::find($id);
        $student->name=$request->title;
        $student->email=$request->email;
        $student->phone=$request->phone;
        $student->save();     

    }  

  }

  public function deletepost($id=null)
  {
    $student=Student::find($id);  
    $student->delete();
  }



}
