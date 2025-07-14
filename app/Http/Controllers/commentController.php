<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
         $data=Comment::paginate(10);
   return view('comment/index',["comments"=>$data,"pageTitle"=>"Comments"]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         return view('comment.create', ['pageTitle' => 'Comment-Create New Comment']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
         $comment = Comment::find($id);
       return view('comment.showid', ["comment" => $comment,"pageTitle" => 'Comment']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
         return view('comment.edit', ['pageTitle' => 'Comment Post']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
