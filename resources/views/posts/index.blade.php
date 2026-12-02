<!DOCTYPE html>
<html>
<head>
    <title>All Posts</title>
</head>
<body>
    <h1>All Posts</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @forelse ($posts as $post)
        <h3>{{ $post->title }}</h3>
        <p>{{ $post->body }}</p>
        <hr>
    @empty
        <p>No posts yet.</p>
    @endforelse

    <a href="/posts/create">Add new post</a>
</body>
</html>