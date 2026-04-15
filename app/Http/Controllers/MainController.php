<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MainController extends Controller
{
    public function index(): View {

        //Get all posts and their authors from database:
        $posts = Post::with("user")->get();

        return view("home", compact("posts"));
    }

    public function update($id) {
        
        $post = Post::find($id);

        //Verify if the user is allower to update the post:
        if (Auth::user()->can("update", $post)) {
            echo "O usuário pode atualizar o post!";
        } else {
            echo "O usuário não pode atualizar o post!";
        }
    }

    public function delete($id) {

        $post = Post::find($id);

        //Verify if the user is allower to update the post:
        if (Auth::user()->can("delete", $post)) {
            echo "O usuário pode eliminar o post!";
        } else {
            echo "O usuário não pode eliminar o post!";
        }
    }

    public function create() {
        //Verify if the user is allower to create the post:
        // if (Auth::user()->can("create", Post::class)) {
        //     echo "O usuário pode criar o post!";
        // } else {
        //     echo "O usuário não pode criar o post!";
        // }

        //--------------------------------------------------
        // $response = Gate::inspect("create", Post::class);

        // if ($response->allowed()) {
        //     echo "Usuário pode criar um post.";
        // } else {
        //     echo $response->message();
        // }
        //--------------------------------------------------

        $response = Gate::inspect("create", Post::class);

        if ($response->allowed()) {
            echo "Usuário pode criar um post.";
        } else {
            if ($response->status() === 403) {
                abort(403, $response->message());
            }
        }
    }
}
