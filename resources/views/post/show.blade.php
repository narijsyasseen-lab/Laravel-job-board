<x-layout :title="$pageTitle">
    <h2>{{ $post->title }}</h2>
    <p>{{ $post->body }}</p>
    <p>{{ $post->author }}</p>
    <ul>
    @foreach($post->comments as $comment)
        <li>{{ $comment->content }} by {{ $comment->author }}</li>
    @endforeach
    </ul>
    <div class="mt-8 pt-8 border-t border-gray-200 w-full">
    
    <!-- 1. التعليق الثابت الموضح داخل التحديد الأحمر -->
    <div class="flex items-start justify-between border-b border-gray-100 pb-4 mb-6">
        <div class="text-sm text-gray-600">
            <p class="italic">Harum rerum odio eveniet fugit est aut.</p>
        </div>
        <div class="text-sm font-semibold text-gray-800 bg-blue-50 px-2 py-1 rounded">
            Marcos Pacocha IV
        </div>
    </div>

    <!-- 2. نموذج إضافة التعليق (Form) ممتد على كامل العرض -->
    <form action="#" method="GET" class="space-y-4 w-full">
        @csrf
        
        <!-- حقل الاسم -->
        <div>
            <label for="Your Name" class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
            <input type="text" id="Your Name" name="name" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
        </div>

        <!-- حقل نص التعليق -->
        <div>
            <label for="Your Comment" class="block text-sm font-medium text-gray-700 mb-1">Your Comment</label>
            <textarea id="Your Comment" name="comment" rows="4" required
                      class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"></textarea>
        </div>

        <!-- زر الإرسال في جهة اليسار بالأسفل -->
        <div class="flex justify-start">
            <button type="submit" 
                    class="py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Add Comment
            </button>
        </div>
    </form>
</div>

</x-layout>