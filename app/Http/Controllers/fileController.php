<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FileController extends Controller
{
     public function upload(Request $request)
     {
        $request->validate([
            "image"=>'required|mimes:jpg,png|max:2048'
        ]);

        if($request->file('image'))
            {    
                $file=$request->file('image');
                $filename=time().'.'.$file->getClientOriginalExtension();//FILE NAME  20261015.JPG
                $file->move(public_path('uploads'),$filename);
                return "file uploaded sucessfully";

            }
     }
}
                       