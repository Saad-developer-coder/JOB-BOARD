<x-layout :title="$pageTitle">
  <?php
  $userRole = auth()->user()->role;
  
  ?>
   @if (session("success"))
<div class="bg-green-50 px-3 py-2">
{{ session('success') }}
</div>

@endif
   @if (session("fail"))
<div class="bg-red-50 px-3 py-2">
{{ session('fail') }}
</div>

@endif
@if  (in_array(   $userRole ,['admin','editor']))
  <div class="mt-6 flex items-center justify-end gap-x-6">
    <a href="/blog/create" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Create</a>
  </div>

@endif
  
    @foreach ($posts as $post )
    <div class="flex justify-between items-center border border-gray-200 px-4 py-6 my-4">
      <div>
<h1 class="text-2x1"><a href="/blog/{{$post->id }}">{{ $post->title }}</a></h1> 
<p class="text-1x1">{{ $post->user->name }}</p> 
</div>
<div>
 @if (in_array(   $userRole ,['admin','editor']))

  <a class="hover:text-gray-500 text-yellow-500" href="/blog/{{ $post->id }}/edit">Edit</a>
  @endif
  @if (  $userRole == 'admin')
  <form  method="POST" action="/blog/{{$post->id  }}" onsubmit="return confirm('are you sure ,you want to delete this?')">
    @csrf
    @method("DELETE")
<button  type="submite"  class="text-red-500 hover:text-gray-500">Delete</button>
</form>
  @endif
</div>
</div>
    @endforeach
    {{ $posts->links() }}
</x-layout>
