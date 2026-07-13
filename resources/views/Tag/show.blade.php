<x-layout :title="$pageTitle">
    <h2>Tag by {{ $tag->name }}</h2>
    <h3>Related Posts</h3>
</x-layout>
    <ul>
    @forelse ($tag->posts as $post)
        <li>
            <strong>{{$post->title}}</strong>
            <p>{{ $post->body }}</p>
            <p>Author: {{ $post->author }}</p>
            <a href="{{ route('blog.show', $post->id) }}">View Post</a>
        </li>
        
    @empty
        <p>No related post found for this tag.</p>
   @endforelse
</ul>
</x-layout>