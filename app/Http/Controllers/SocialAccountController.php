<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\SocialAccount;

class SocialAccountController extends Controller
{
     public function index($id){    //    '/users'
        $social_account = SocialAccount::where("user_id",$id)->first();
        return response()->json([
           'status' => 'loaded accounts and projects successfully', 
           'message' =>  $social_account
        ]);
        // return view("",compact("users"));
    }





    public function store(Request $request, $id){       // For 1 to 1 relation, we will not allow more than 1 acc against 1 user(however, we could also use CreateOrUpdate but we don't want to update also)

        $user = User::findOrFail($id);
        if ($user->socialAccount) {
            return response()->json([
                "success" => false,
                "message" => "User already has a social account"
            ], 400);
        }


       
        $social_account = SocialAccount::create([             //   /users/{id}/social-account

            "linkedin" => $request->linkedin,
            "facebook" => $request->facebook,
            "github" => $request->github,
            "user_id"=> $id,

        ]);

        return response()->json([
            "success" => true,
            "social_account"=> $social_account,
            "message"=> "Social Account is created successfully"
            ]);
    }

    public function update(Request $request, $id){
        $social_account = SocialAccount::where("user_id",$id)->first();
        $social_account->update([
            "linkedin"=> $request->linkedin,
            "github"=> $request->github,
            "facebook" => $request->facebook
            ]);
           
            return response()->json([
                "success"=> true,
                "message"=> $social_account,
            ]);       
    }

    public function destroy($id){
        $social_account = SocialAccount::where("user_id",$id)->first();
        $social_account->delete();
        return response()->json([
            "success"=> "deleted successfully",
            "message"=> $social_account
        ]);
    }
}

