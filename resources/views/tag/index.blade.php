<x-layout :title="$pageTitle">
    <h2>
        Tag
    </h2>

    @foreach ($tags as $tag )
<h1 class="text-2x1">{{ $tag->title }}</h1> 


    @endforeach
    
</x-layout>
