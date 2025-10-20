<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;


class BookController extends Controller
{
    public function index(){
        $books = Book::all(); 
        
        return response()->json([
            "success" => true,
            "message" => "Get all resources",
            "data" => $books
        ], 200);
    }
    
    public function store(Request $request){ 
        // 1. Validator
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'cover_photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'genre_id' => 'required|exists:genres,id', 
            'author_id' => 'required|exists:authors,id' 
        ]);  
        
        // 2. check validator error
        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422); 
        }

        // 3. upload image
       $image = $request->file('cover_photo');
       $image->store('books', 'public');

        // 4. insert data
        $book = Book::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'cover_photo' => $image->hashName(),
            'genre_id' => $request->genre_id, 
            'author_id' => $request->author_id 
        ]);

        // 5. response
        return response()->json([
            "success" => true,
            "message" => "Resource created successfully",
            "data" => $book
        ], 201);
    }

    public function show(string $id){
        $book = Book::find($id);

        if(!$book){
            return response()->json([
                "success" => false,
                "message" => "Resource not found",
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Get resource details",
            "data" => $book
        ], 200);
    }

    public function update(Request $request, string $id){
        //1. mencari data
        $book = Book::find($id);

        if(!$book){
            return response()->json([
                "success" => false,
                "message" => "Resource not found",
            ], 404);
        }

        //2. validator
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'cover_photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'genre_id' => 'required|exists:genres,id', 
            'author_id' => 'required|exists:authors,id' 
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422); 
        }

        //3. update data
        $data = [
            'title'=> $request->title,
            'description'=> $request->description,
            'price'=> $request->price,
            'stock'=> $request->stock,
            'genre_id'=> $request->genre_id,
            'author_id'=> $request->author_id
        ];

        //4. handle image
        if($request->hasFile('cover_photo')){
            //hapus foto lama
            if($book->cover_photo){
                Storage::disk('public')->delete('books/'.$book->cover_photo);
            }

            //upload foto baru
            $image = $request->file('cover_photo');
            $image->store('books', 'public');
            $data['cover_photo'] = $image->hashName();
        }

        //5. simpan data
        $book->update($data);

        //6. response
        return response()->json([
            "success" => true,
            "message" => "Resource updated successfully",
            "data" => $book
        ], 200);


    }

    public function destroy(string $id){
        
        $book = Book::find($id);
        if(!$book){
            return response()->json([
                "success" => false,
                "message" => "Resource not found",
            ], 404);
        }

        $book->delete();

        return response()->json([
            "success" => true,
            "message" => "Resource deleted successfully",
        ], 200);
    }
}