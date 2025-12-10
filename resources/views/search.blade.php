<!doctype html>
<html lang="dk">
<head>
    <title>Search</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8">
    <h1>Search Results</h1>
    <form action="">
        <input
            type="search"
            name="q"
            class="border border-gray-300 border-b-0 w-full"
            value="{{ request('q') }}"

        >
    </form>
<ul class="border border-gray-300 py-2 px-4">
    @forelse ($results as $result)
        <li>{!! $result !!}</li>
        @empty
        <li>No results found</li>
        @endforelse
</ul>
</body>
</html>
