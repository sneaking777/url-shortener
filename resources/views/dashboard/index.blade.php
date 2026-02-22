 @extends('layouts.app')

 @section('title', 'Дашборд')

 @section('content')
 @if (session('success'))
 <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
     {{ session('success') }}
 </div>
 @endif

 {{-- Форма создания ссылки --}}
 <div class="bg-white rounded-xl shadow-md p-6 mb-8">
     <h2 class="text-lg font-semibold mb-4">Создать короткую ссылку</h2>

     <form action="{{ route('links.store') }}" method="POST">
         @csrf
         <div class="flex flex-col sm:flex-row gap-4">
             <div class="flex-1">
                 <input type="url" name="original_url" placeholder="https://example.com/very-long-url" required
                     value="{{ old('original_url') }}"
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                 @error('original_url')
                 <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                 @enderror
             </div>

             <div>
                 <input type="text" name="expires_at" id="expires_at" value="{{ old('expires_at') }}"
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                     placeholder="Срок действия">
             </div>

             <button type="submit"
                 class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 font-medium whitespace-nowrap cursor-pointer">
                 Сократить
             </button>
         </div>
     </form>
 </div>

 {{-- Список ссылок --}}
 <div class="bg-white rounded-xl shadow-md overflow-hidden">
     <div class="px-6 py-4 border-b">
         <h2 class="text-lg font-semibold">Мои ссылки</h2>
     </div>

     @if ($links->isEmpty())
     <div class="px-6 py-12 text-center text-gray-500">
         У вас пока нет ссылок. Создайте первую!
     </div>
     @else
     <div class="overflow-x-auto">
         <table class="w-full">
             <thead class="bg-gray-50">
                 <tr>
                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Короткая ссылка</th>
                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Оригинальный URL</th>
                     <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Клики</th>
                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Создана</th>
                     <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Действия</th>
                 </tr>
             </thead>
             <tbody class="divide-y divide-gray-200">
                 @foreach ($links as $link)
                 <tr class="hover:bg-gray-50">
                     <td class="px-6 py-4">
                         <a href="{{ url($link->code) }}" target="_blank"
                             class="text-indigo-600 hover:underline font-mono text-sm">
                             {{ url($link->code) }}
                         </a>
                     </td>
                     <td class="px-6 py-4 max-w-xs truncate text-gray-700 text-sm" title="{{ $link->original_url }}">
                         {{ $link->original_url }}
                     </td>
                     <td class="px-6 py-4 text-center">
                         <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                             {{ $link->clicks_count }}
                         </span>
                     </td>
                     <td class="px-6 py-4 text-gray-500 text-sm">
                         {{ $link->created_at->format('d.m.Y H:i') }}
                     </td>
                     <td class="px-6 py-4 text-right space-x-3">
                         <a href="{{ route('links.stats', $link->id) }}"
                             class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                             Статистика
                         </a>
                         <form action="{{ route('links.destroy', $link->id) }}" method="POST" class="inline"
                             onsubmit="return confirm('Удалить ссылку?')">
                             @csrf
                             @method('DELETE')
                             <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium cursor-pointer">
                                 Удалить
                             </button>
                         </form>
                     </td>
                 </tr>
                 @endforeach
             </tbody>
         </table>
     </div>
     @endif
 </div>
 @endsection

 @push('scripts')
 <script>
     flatpickr('#expires_at', {
         locale: 'ru',
         enableTime: true,
         dateFormat: 'Y-m-d H:i',
         time_24hr: true,
         minDate: 'today',
         allowInput: true,
     });
 </script>
 @endpush