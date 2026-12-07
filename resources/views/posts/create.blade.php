<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>
    <h1>Create Something</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="/posts">
        @csrf

        <p>
            <label>Title</label><br>
            <input type="text" name="title" value="{{ old('title') }}">
        </p>

        <p>
            <label>Body</label><br>
            <textarea name="body" rows="5">{{ old('body') }}</textarea>
        </p>

        <button type="submit">Save</button>
    </form>

    <p><a href="/posts">View all posts</a></p>
</body>
</html>