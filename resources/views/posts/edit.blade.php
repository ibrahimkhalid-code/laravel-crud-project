<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edite</title>
</head>
<body>

    <div class="container mt-5">
        <h3>Update Post {{$post->title}}</h3>
        <form action="{{ route('posts.update', $post->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="{{ $post->title }}">
            </div>

            <div class="mb-3">
                <label>Posted By</label>
                <input type="text" name="posted_by" class="form-control" value="{{ $post->posted_by }}">
            </div>

            <div class="mb-3">
                <label>Post Link</label>
                <input type="text" name="PostLink" class="form-control" value="{{ $post->PostLink }}">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>

</body>
</html>