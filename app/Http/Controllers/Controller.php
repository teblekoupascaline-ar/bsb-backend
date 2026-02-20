<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController


{
    // 1. Lister toutes les catégories (pour ton menu de forum)
    public function getCategories() {
        return response()->json(Category::orderBy('ordre', 'asc')->get());
    }

    // 2. Lister les posts (avec l'auteur et la catégorie)
    public function getPosts() {
        // On récupère les posts avec les infos de l'utilisateur et de la catégorie
        $posts = Post::with(['user:id,name,prenom', 'category'])
                     ->orderBy('created_at', 'desc')
                     ->get();
        return response()->json($posts);
    }

    // 3. Créer un nouveau sujet (nécessite d'être connecté)
    public function storePost(Request $request) {
        $fields = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
        ]);

        $post = Post::create([
            'user_id' => Auth::id(), // Récupère l'ID du membre connecté
            'category_id' => $fields['category_id'],
            'titre' => $fields['titre'],
            'contenu' => $fields['contenu']
        ]);

        return response()->json(['message' => 'Sujet créé !', 'post' => $post], 201);
    }
}