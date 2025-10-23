<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){    //    '/users'
        $users = User::all();
        return $users;
        // return view("",compact("users"));
    }

    public function store(Request $request){
          if($request->hasFile('image')){
              $image = $request->file('image');
              $fileNametoStore = 'user_image_' . md5(time()) . '_' . $image->getClientOriginalName();
              $image->move(public_path('images'), $fileNametoStore ); 
      
          }

          $dob = Carbon::createFromFormat('d/m/Y', $request->date_of_birth);      // Carbon::createFromFormat('d/m/Y', '15/08/1999');

    $user = User::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'phone' => $request->phone,
            'department' => $request->department,
            'university' => $request->university, 
            'status' => $request->status,
            'skills' => $request->skills, 
            'image' => $fileNametoStore ?? null,
            'joining_year' => $request -> joining_year,
            'date_of_birth' => $dob      
          ]);

          return response()->json([
                'message' => 'User created successfully!',
                'user' => $user
        ], 201);
}
    

     public function all($id){
         $user = User::with(['socialAccount', 'projects'])
                      ->where('id',$id)
                      ->get();
         return $user;
     }

     public function update(Request $request, $id){
           
        $user = User::findOrFail($id);
        $imageName=null;      // global variable 

        if($request->hasFile('image')){
            $image = $request->file('image'); 
            $fileNametoStore = 'user_image_' . md5(time()) . '_' . $image->getClientOriginalName();  // local variable --> we need this in a global variable and so need to pass it to a global variable 
            $image->move(public_path('images'), $fileNametoStore ); 
            $imageName = $fileNametoStore; 
        }

        $dob = Carbon::createFromFormat('d/m/Y', $request->date_of_birth);

        $user->update([
            'name'=> $request->name,
            'email'=> $request->email,
            'phone'=> $request->phone,
            'department'=> $request->department,
            'university'=> $request->university,
            'status'=> $request->status,
            'skills'=> $request->skills,
            'image'=> $imageName ?? $user->image, 
            'joining_year'=> $request->joining_year,
            'date_of_birth' => $dob
        ]);

        return response()->json([
            'message'=> 'User is updated successfully',
            'user'=> $user,
        ], 200);
                
     
      }

      public function destroy($id){

        $user = User::findOrFail($id);
        if(file_exists(public_path('images/' .$user->image))){
             unlink(public_path('images/'.$user->image));
            }
        $user->delete();

        return response()->json([
            'message'=> 'User is deleted successfully', 
            'user'=> $user,
            ], 200);
      }
}

