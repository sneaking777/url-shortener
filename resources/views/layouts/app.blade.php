  <!DOCTYPE html>
  <html lang="ru">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>@yield('title', 'URL Shortener')</title>
      @vite(['resources/css/app.css', 'resources/js/app.js'])
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  </head>
  <body class="bg-gray-100 min-h-screen flex flex-col">

      <nav class="bg-white shadow">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
              <div class="flex justify-between h-16">
                  <div class="flex items-center">
                      <a href="/" class="text-xl font-bold text-indigo-600">URL Shortener</a>
                  </div>
                  <div class="flex items-center space-x-4">
                      @auth
                          <span class="text-gray-700">{{ auth()->user()->name }}</span>
                          <form action="{{ route('logout') }}" method="POST">
                              @csrf
                              <button type="submit" class="text-gray-500 hover:text-gray-700 cursor-pointer">
                                  Выйти
                              </button>
                          </form>
                      @else
                          <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">Войти</a>
                          <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                              Регистрация
                          </a>
                      @endauth
                  </div>
              </div>
          </div>
      </nav>

      <main class="flex-1 max-w-7xl w-full mx-auto py-8 px-4 sm:px-6 lg:px-8">
          @yield('content')
      </main>

      <footer class="bg-white border-t mt-auto">
          <div class="max-w-7xl mx-auto px-4 py-4 text-center text-gray-500 text-sm">
              URL Shortener &copy; {{ date('Y') }}
          </div>
      </footer>

      <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
      <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ru.js"></script>
      @stack('scripts')
  </body>
  </html>