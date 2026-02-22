 @extends('layouts.app')

 @section('title', 'Статистика')

 @section('content')
 <div class="mb-6">
     <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:underline">&larr; Назад к дашборду</a>
 </div>

 {{-- Информация о ссылке --}}
 <div class="bg-white rounded-xl shadow-md p-6 mb-8">
     <h1 class="text-xl font-semibold mb-4">Статистика ссылки</h1>
     <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
         <div>
             <span class="text-sm text-gray-500">Короткая ссылка:</span>
             <p class="font-mono text-indigo-600">{{ url($link->code) }}</p>
         </div>
         <div>
             <span class="text-sm text-gray-500">Оригинальный URL:</span>
             <p class="text-gray-700 break-all">{{ $link->original_url }}</p>
         </div>
         <div>
             <span class="text-sm text-gray-500">Создана:</span>
             <p class="text-gray-700">{{ $link->created_at->format('d.m.Y H:i') }}</p>
         </div>
         <div>
             <span class="text-sm text-gray-500">Всего кликов:</span>
             <p class="text-2xl font-bold text-indigo-600">{{ $clicks->count() }}</p>
         </div>
     </div>
 </div>

 {{-- Таблица кликов --}}
 <div class="bg-white rounded-xl shadow-md overflow-hidden">
     <div class="px-6 py-4 border-b">
         <h2 class="text-lg font-semibold">История кликов</h2>
     </div>

     @if ($clicks->isEmpty())
     <div class="px-6 py-12 text-center text-gray-500">
         По этой ссылке ещё не было кликов.
     </div>
     @else
     <div class="overflow-x-auto">
         <table class="w-full">
             <thead class="bg-gray-50">
                 <tr>
                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP-адрес</th>
                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Браузер</th>
                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Источник</th>
                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Время</th>
                 </tr>
             </thead>
             <tbody class="divide-y divide-gray-200">
                 @foreach ($clicks as $click)
                 <tr class="hover:bg-gray-50">
                     <td class="px-6 py-4 font-mono text-sm">{{ $click->ip_address }}</td>
                     <td class="px-6 py-4 text-sm text-gray-700 max-w-xs truncate" title="{{ $click->user_agent }}">
                         {{ Str::limit($click->user_agent, 50) }}
                     </td>
                     <td class="px-6 py-4 text-sm text-gray-700">
                         {{ $click->referer ?? '—' }}
                     </td>
                     <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                         {{ $click->clicked_at }}
                     </td>
                 </tr>
                 @endforeach
             </tbody>
         </table>
     </div>
     @endif
 </div>
 @endsection