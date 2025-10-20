<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage; 

class AuthorController extends Controller
{
    public function index(){
        $authors = Author::all(); 
        
        return response()->json([
            "success" => true,
            "message" => "Get all resources",
            "data" => $authors
        ], 200);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [ 
            "name" => "required|string|max:100",
            "photo"=> "required|image|mimes:jpeg,jpg,png|max:2048",
            "bio"=> "required|string",
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422); 
        }
    
        $image = $request->file('photo');
        $image->store('authors', 'public');

        $author = Author::create([
            'name' => $request->name,
            'photo' => $image->hashName(),
            'bio' => $request->bio,
        ]);

        return response()->json([
            "success" => true,
            "message" => "Resource created successfully",
            "data" => $author
        ], 201);
    }

    public function show(string $id)
    {
        $author = Author::find($id);

        if(!$author){
            return response()->json([
                "success" => false,
                "message" => "Resource not found",
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Get resource details",
            "data" => $author
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $author = Author::find($id);

        if(!$author){
            return response()->json([
                "success" => false,
                "message" => "Resource not found",
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            "name" => "required|string|max:100",
            "photo"=> "nullable|image|mimes:jpeg,jpg,png|max:2048", 
            "bio"=> "required|string",
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422); 
        }

        $data = [
            'name'=> $request->name,
            'bio'=> $request->bio,
        ];

        if($request->hasFile('photo')){
            if($author->photo){
                Storage::disk('public')->delete('authors/'.$author->photo);
            }

            $image = $request->file('photo');
            $image->store('authors', 'public');
            
            $data['photo'] = $image->hashName();
        }

        $author->update($data);

        return response()->json([
            "success" => true,
            "message" => "Resource updated successfully",
            "data" => $author
        ], 200);
    }
    
    public function destroy(string $id)
    {
        $author = Author::find($id);
        if(!$author){
            return response()->json([
                "success" => false,
                "message" => "Resource not found",
            ], 404);
        }

        if($author->photo){
            Storage::disk('public')->delete('authors/'.$author->photo);
        }
        
        $author->delete();

        return response()->json([
            "success" => true,
            "message" => "Resource deleted successfully",
        ], 200);
    }
}

