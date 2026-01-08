<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class Studentcontroller extends Controller
{
    
  public function viewpost()
  {  
   $student=Student::all();  
   return $student;
  }

}
