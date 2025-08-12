<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post; // Jangan lupa import model Post

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get(); // Ambil semua data dari model Post (diurutkan dari yg terbaru)

        // Kirim data $posts ke view 'posts.index'
        return view('posts.index', [
            'posts' => $posts 
        ]);
    }
}
