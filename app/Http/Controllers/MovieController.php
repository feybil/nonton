<?php

namespace App\Http\Controllers;
use App\Models\Movie; 
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index() {
        $movies = Movie::all(); 
        return view('movie_manage', compact('movies'));
    }
    public function store(Request $request) {
        Movie::create($request->all()); 
        return back()->with('success', 'Film baru berhasil ditambahkan!');
    }
    public function update(Request $request, $id) {
        $movie = Movie::findOrFail($id); 
        $movie->update($request->all()); 
        return redirect()->route('movies.manage')->with('success', 'Data film berhasil diperbarui!');
    }
    public function destroy($id) {
        Movie::destroy($id); 
        return back()->with('success', 'Film telah dihapus.');
    }
}