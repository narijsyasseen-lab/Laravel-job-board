<x-layout :title="$pageTitle">
   <h2>{{ $post->title }}</h2>
    <p>{{ $post->body }}</p>
    <p>{{ $post->author }}</p>
    <ul>
   @foreach($post->comments as $comment)
    <li>{{ $comment->content }} by {{ $comment->author }}</li>
   @endforeach
   </ul>
   
</x-layout>