<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    function index()
    {
       $data=Tag::all();
       return view('tag/index',["tags"=>$data,"pageTitle"=>"Tag"]);
    }

   
   function create(){

        Tag::create([
            "title" => "Css",
           
        ]);

        return redirect('/tags');
    }
 function testManyToMany()
{
//     $post1 = Post::find(1);
//     $post2 = Post::find(2);
//     $post1->tags()->attach([1,2]); 
//     $post2->tags()->attach([1]);

//     return response()->json([
//         'message' => 'Tags attached successfully',
//         'post1' => $post1->tags,
//         'post2' => $post2->tags,
        //     ])};
    // Attaching tag with ID 1 to post with ID 2
    
    $tag=Tag::find(3);
    $tag->posts()->attach(3);
    return response()->json([
        'tag' => $tag->title,',
        posts' => $tag->posts,
   ])
   ;}}