<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Create Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Create New Post</h3>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="mb-3">
            <label>Post By</label>
            <input type="text" name="posted_by" class="form-control">
        </div>

        <div class="mb-3">
            <label>Post Link</label>
            <input type="text" name="PostLink" class="form-control">
        </div>

        <button class="btn btn-success">Save</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
