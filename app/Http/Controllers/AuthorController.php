<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{

    public function index()
    {
        return Author::all();
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:authors,email'
        ]);

        $author = Author::create($request->all());

        return response()->json($author, 201);
    }

    
    public function show($id)
    {
        return Author::findOrFail($id);
    }

 
    public function update(Request $request, $id)
    {
        $author = Author::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email'
        ]);

        $author->update($request->all());

        return response()->json($author);
    }

    
    public function destroy($id)
    {
        $author = Author::findOrFail($id);
        $author->delete();

        return response()->json(['message' => 'Author deleted']);
    }
}