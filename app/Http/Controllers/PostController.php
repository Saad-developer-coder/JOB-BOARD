<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    function index()
    {
       $data=Post::cursorPaginate(5);
       return view('post/index',["posts"=>$data,"pageTitle"=>"Blog"]);
    }

    function showid($id)
    {
    //    $post = Post::find($id);
    //    return view('post.showid', ["post" => $post]);
    
    $post = Post::findOrFail($id);
    return view('post.showid', [
        'post' => $post,
        'pageTitle' => 'Blog',]); // or any title you want
    }

    
    function create(){
       
            
        // $post = Post::create([
        //     'title' =>"New Post",
        //     'body' => 'This is a new post.',
        //     'published' => true,
        // ]);
Post::factory(100)->create();
        return redirect('/blog');;
    }

    function delete()
    {
        post::destoroy(4);
       
}}
