<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->judul }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow border">
        <h1 class="text-3xl font-bold mb-4 text-slate-800">{{ $page->judul }}</h1>
        <hr class="mb-4">
        <div class="prose text-slate-600">
            {!! $page->konten !!}
        </div>
    </div>
</body>
</html>