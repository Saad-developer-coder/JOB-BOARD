<x-layout :title="$pageTitle">
 
         <h1>Comment by{{ $comment->author }}</h1> 
        <p>{{ $comment->content }}</p>
        @if($comment->post)
            <h2>Post Details</h2>
           
   <ul>
        <li>
           <strong>{{ $comment->post->title }}</strong>
           <p>{{ $comment->post->body }}</p>  
           <P>Author{{ $comment->post->author }}</P>  
           <a href="{{ route('blog.showid', $comment->post->id)}}">View full post</a> 
        </li>
        @else
            <p>No associated post found.</p>
        
       @endif
    </ul>
   
</x-layout>
