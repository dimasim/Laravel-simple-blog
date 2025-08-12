<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-g">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-5">
    <h1>Daftar Postingan</h1>
    <hr>

    @foreach ($posts as $post)
        <article class="mb-4">
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->body }}</p>
        </article>
    @endforeach

</body>
</html>