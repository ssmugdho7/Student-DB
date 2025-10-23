<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    //  users/{id}/projects

    public function index($id){
        $projects = Project::where("user_id",$id)->get();
        return $projects;
    }

    public function store(Request $request, $id)
{

    if ($request->hasFile('image')){
        $image = $request->file('image');
        $fileNametoStore = 'project_' . md5(time()) . '_' . $image->getClientOriginalName();
        $image->move(public_path('images'), $fileNametoStore); // corrected
    }

    $projects = Project::create([
        "project_name" => $request->project_name,
        "user_id" => $id,
        "description" => $request->description,
        "languagess" => $request->languagess,
        "github_repo" => $request->github_repo,
        "project_image" => $fileNametoStore ?? "no-img"
    ]);

    return response()->json([
        "status"=> "success",
        "message"=> "Project is Created Successfully",
        "projects"=> $projects
    ]);
    }



    public function update(Request $request,$id,$project_id){

       $project = Project::where('user_id',$id)->where('id',$project_id)->first(); 

       if ($request->hasFile('image')){
        $image = $request->file('image');
        $fileNametoStore = 'project_'. md5(time()) . $image->getClientOriginalName() ;
        $image->move(public_path('images'),  $fileNametoStore); 
       }

       $project->update([
             'project_name' => $request->project_name,
             'description' => $request->description,
             'languagess'=> $request->languagess,
             'github_repo'=> $request->github_repo,
             'project_image'=> $fileNametoStore ?? $project->project_image
       ]);

           // Refresh model to get the latest data from DB
           // $project->refresh();
           // $project->load();

       return response()->json([
        'status'=> 'Project is updated successfully',
        'message'=> $project
        ],200);


    }

    public function destroy($id, $project_id){     
        $project = Project::where('user_id',$id)
                  ->where('id',$project_id)
                  ->first();


    if ($project->project_image) {
        $imagePath = public_path('images/' . $project->project_image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
      

        $project->delete();
        return response()->json([
            'status'=> 'Project is Deleted Successfully', 
            'message'=> $project
        ]);

    }


    // If your goal is to delete all projects by a user (not just one), you can do: 👇👇👇

            // $projects = Project::where('user_id', $id)->get();
            // foreach ($projects as $project) {
            // if ($project->project_image && file_exists(public_path('images/'.$project->project_image))) {
            //     unlink(public_path('images/'.$project->project_image));
            //     }
            // $project->delete();
            // }

}
