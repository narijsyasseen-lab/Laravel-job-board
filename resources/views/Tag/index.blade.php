<x-layout :title="$pageTitle">
   <h2>Tags</h2>
   @foreach($tags as $tag)
   <h1 class="text-2xl font-bold mb-2">{{ $tag->title }}</h1>
   @endforeach
</x-layout>