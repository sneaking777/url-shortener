 @extends('layouts.app')

 @section('title', 'Регистрация')

 @section('content')
 <div class="max-w-md mx-auto">
     <div class="bg-white rounded-xl shadow-md p-8">
         <h1 class="text-2xl font-bold text-center mb-6">Регистрация</h1>

         <form action="{{ route('register') }}" method="POST" class="space-y-4">
             @csrf

             <div>
                 <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Имя</label>
                 <input type="text" name="name" id="name" value="{{ old('name') }}" required
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                 @error('name')
                 <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                 @enderror
             </div>

             <div>
                 <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                 <input type="email" name="email" id="email" value="{{ old('email') }}" required
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                 @error('email')
                 <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                 @enderror
             </div>

             <div>
                 <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Пароль</label>
                 <input type="password" name="password" id="password" required
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                 @error('password')
                 <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                 @enderror
             </div>

             <div>
                 <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Подтвердите пароль</label>
                 <input type="password" name="password_confirmation" id="password_confirmation" required
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
             </div>

             <button type="submit"
                 class="w-full bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700 font-medium cursor-pointer">
                 Зарегистрироваться
             </button>
         </form>

         <p class="text-center text-gray-500 text-sm mt-4">
             Уже есть аккаунт?
             <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Войти</a>
         </p>
     </div>
 </div>
 @endsection