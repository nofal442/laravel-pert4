<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;    


class AuthorController extends Controller
{
    public function index()
    {
        return Author::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'birth_date' => 'nullable|date'
        ]);

        $author = Author::create($request->all());
        return response()->json($author, 201);
    }
}