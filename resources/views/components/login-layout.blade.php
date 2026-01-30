<!doctype html>
<html class="h-full bg-gray-900">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    
  </head>
  <body class="h-full">
    <x-loginNavbar></x-loginNavbar>
    <div class="min-h-full">
        <x-header>
            {{ $title }}
        </x-header>
    <main>
        <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
            {{ $slot }}
        </div>
    </main>
    </div>


  </body>
</html>