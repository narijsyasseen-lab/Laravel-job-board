<x-layout-simple :title="$pageTitle">

<div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-sm">
    <a href="/">
    <!-- الشعار -->
      <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
        alt="Your Company" class="mx-auto h-10 w-auto" />
     </a>
    <!-- عنوان الصفحة أصبح بلون داكن واضح جداً -->
    <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-slate-900">Login with your account</h2>
  </div>

  <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
    <form action="/login" method="POST" class="space-y-6">
      @csrf

      <!-- حقل البريد الإلكتروني -->
      <div>
        <label for="email" class="block text-sm/6 font-medium text-slate-800">Email address</label>
        <div class="mt-2">
          <input id="email" type="email" name="email" required autocomplete="email" required value="{{ old('email') }}"
                 class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-slate-900 border-2 border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:text-sm/6" />
        </div>
      </div>

      <!-- حقل كلمة المرور -->
      <div>
        <div class="flex items-center justify-between">
          <label for="password" class="block text-sm/6 font-medium text-slate-800">Password</label>
        </div>
        <div class="mt-2">
          <input id="password" type="password" name="password" required autocomplete="current-password" 
                 class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-slate-900 border-2 border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:text-sm/6" />
        </div>
      </div>


     <div>
        <button type="submit" class="flex w-full justify-center rounded-md bg-blue-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-sm hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
            Login </button>
      </div>
      @if($errors->any())
        @foreach ($errors->all() as $error)
          <div class="text-red-500 text-sm">
              {{$error}}
          </div>
        @endforeach
      @endif    
    </form>
    <!-- النص السفلي بلون غامق واضح ورابط أزرق --> 
  </div>
</div>

</x-layout-simple>