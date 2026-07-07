<x-layout :title="$pageTitle">
   <h2>Blog</h2>
   @foreach($posts as $post)
   <h1 class="text-2xl font-bold mb-2"> {{ $post->title }}</h1>
   <p>{{ $post->body }}</p>
   <p class="text-1xl font-bold mb-2">by {{ $post->author }}</p>
   <ul>
   @foreach($post->comments as $comment)
    <li>{{ $comment->content }} by {{ $comment->author }}</li>
   @endforeach
   </ul>
   
    @endforeach  
    {{ $posts->links() }}
   
</x-layout>