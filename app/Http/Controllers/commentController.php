<?php

namespace App\Http\Controllers;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class commentController extends Controller
{
function index()
{
   $data=Comment::all();
   return view('comment/index',["comments"=>$data,"pageTitle"=>"Comments"]);

}

function create()
{
   
// Comment::create([
//     'author' => 'Saad',
//     'content' => 'this is another test of  comment',
//   'post_id' => 2,
// ]);


Comment::factory(5)->create();
return redirect('/comments');
}
}
