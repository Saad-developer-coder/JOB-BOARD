<x-layout :title="$pageTitle">
    <h2>
        Comments exploring(testing)
    </h2>

    @foreach ($comments as $comment )
<h3>{{ $comment->author }}</h3> 
<h1>{{ $comment->content}}</h1> 
<a href="/blog/{{ $comment->post->id }}">{{ $comment->post->title}}</a> 

    @endforeach
</x-layout>
