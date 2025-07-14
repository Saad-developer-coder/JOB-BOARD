<x-layout :title="$pageTitle">
 <h2>Tag:{{ $tag->title }}</h2>
 <h3>Related Posts</h3>

          
           
   <ul>
        @forelse($tag->posts as $post)
        <li>
           <strong>{{ $comment->post->title }}</strong>
           <p>{{$post->body }}</p>  
           <P>Author:{{ $post->author }}</P>  
           <a href="{{ route('blog.showid', $comment->post->id)}}">View full post</a> 
        </li>
        @empty
            <p>No posts are associated with this tag.</p>
        
      
   
    @endforelse 
     </ul>
        
</x-layout>
