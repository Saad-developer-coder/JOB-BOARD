<x-layout :title="$pageTitle">
 
         <h1>{{ $post->title }}</h1> 
        <p>{{ $post->body }}</p>
   <ul>
        @foreach ($post->comments as $comment)
            <li class="bg-gray-100 rounded-md shadow-sm" >
            <p class="text-gray-800">{{ $comment->content }}</p>
            <span class="mt-1 text-sm text-gray-600">{{ $comment->author }}</span></li>
        
        @endforeach
    </ul>
</x-layout>
