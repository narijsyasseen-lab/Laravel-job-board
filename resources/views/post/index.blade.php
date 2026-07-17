<x-layout :title="$pageTitle">
    @if(session('success'))
        <div class="bg-green-50 px-3 py-2 rounded-md text-green-800 mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 flex items-center justify-end gap-x-6">
        <a href="/blog/create" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Create</a>
    </div>

    @foreach($posts as $post)
        <div class="flex justify-between items-center border border-gray-200 px-4 py-6 my-2">
            
            <!-- جهة اليمين: العنوان والكاتب بجانب بعضهما في سطر واحد -->
            <div class="flex flex-col items-baseline gap-2">
                <h1 class="text-lg font-bold text-gray-900">
                    <a href="/blog/{{ $post->id }}">{{ $post->title }}</a>
                 </h1>
                <span class="text-sm text-gray-500">by{{ $post->author }}</span>
            </div>

            <!-- جهة اليسار: أزرار التعديل والحذف في مكانها -->
            <div class="flex items-center gap-4">
                <a href="/blog/{{ $post->id }}/edit" class="text-blue-500 hover:text-blue-700 text-sm font-semibold">Edit</a>
                
                <form action="/blog/{{ $post->id }}" method="POST" onsubmit="return confirm('Are you sure ,this cannot be reveresed?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-semibold">Delete</button>
                </form>
            </div>

        </div>
    @endforeach

    <!-- روابط التنقل (Pagination) -->
    {{ $posts->links() }}
   
</x-layout>