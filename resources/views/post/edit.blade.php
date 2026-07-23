<x-layout :title="$pageTitle">
    <form method='POST' action="/blog/{{$post->id}}">
    @csrf <!--حماية حتى شخص اخر ميستخدمها-->
    @method('Patch') 

    <input type="hidden" name="id" value="{{$post->id}}"/>
          
  <div class="space-y-12">
    <!-- Profile Section -->
    <div class="border-b border-gray-900/10 pb-12">
      <h2 class="text-base/7 font-semibold text-gray-900">Edit Post:{{$post->title}}</h2>
      <p class="mt-1 text-sm/6 text-gray-600">Use this form to Update post data form  the blog</p>
      <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
        <div class="sm:col-span-3">
          <label for="title" class="block text-sm/6 font-medium text-gray-900">Title</label>
          <div class="mt-2">
            <input type="text" value="{{ old('title',$post->title) }}" name="title" id="title"
             autocomplete="given-name" 
             class= "outline outline-2 {{ $errors->has('title') ? 'outline-red-500' : 'outline-gray-300' }} block w-full rounded-md border bg-white px-3 py-1.5 text-base text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 sm:text-sm/6">
          </div>
          @error('title')
          <span class="mt-2 text-sm/6 text-red-600" id="title-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="sm:col-span-3">
          <label for="author" class="block text-sm/6 font-medium text-gray-900">Author</label>
          <div class="mt-2">
              <input type="text" value=" {{ old('author',$post->author) }} " name="author" id="author"
               autocomplete="family-name"
               class="outline outline-2 {{ $errors->has('author') ? 'outline-red-500' : 'outline-gray-300' }} block w-full rounded-md border bg-white px-3 py-1.5 text-base text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 sm:text-sm/6">
          </div>
          @error('author')
          <span class="mt-2 text-sm/6 text-red-600" id="author-error">{{ $message }}</span>
          @enderror
        </div>
        

        <div class="col-span-full">
          <label for="body" class="block text-sm/6 font-medium text-gray-900">Content</label>
          <div class="mt-2">
            <textarea name="body" id="body" rows="3" 
            class=" outline outline-2 {{ $errors->has('body') ? 'outline-red-500' : 'outline-gray-300' }} block w-full rounded-md border bg-white px-3 py-1.5 text-base text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 sm:text-sm/6">
               {{ old('body',$post->body) }}  
            </textarea>
          </div>
          <p class="mt-3 text-sm/6 text-gray-600">Write a few sentences about the article.</p>
        </div>
        @error('body')
          <span class="mt-2 text-sm/6 text-red-600" id="body-error">{{ $message }}</span>
          @enderror
       </div>
       <div class="flex gap-3">
       <div class="flex h-6 items-center">
        
         <input id="published" name="published"
          type="checkbox" value= "1" {{old('published') || (!old()&& $post->published) ? 'checked' : ''}}
          class="size-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
       </div>
       <div class="text-sm/6">
         <label for="published" class="font-medium text-gray-900">Is published ?</label>
         <p class="text-gray-500">Do you want it published or saved as draft?</p>
       </div>
 </div>
            
        
        
      </div>
    </div>  
  </div>

  <div class="mt-6 flex items-center justify-end gap-x-6">
      <a href="/blog" class="text-sm/6 font-semibold text-gray-900">Cancel</a>
      <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
  </div>
</form>
   
</x-layout>