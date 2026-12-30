<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>{{ $title ?? 'Administration Fintch Web' }}</title>
  <link rel="icon" type="image/svg+xml" href="/favico.svg">
  <link rel="apple-touch-icon" href="/apple-touch-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700&display=swap" rel="stylesheet">
  @vite('resources/css/app.css')
  @livewireStyles
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
  {{ $slot }}
  @livewireScripts
</body>
</html>
