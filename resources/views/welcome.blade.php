<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>
  <body>
    <div class="container mt-5">
        <table class="table ">
            <thead>
                <a href="{{ route('posts.create') }}" class="btn btn-success mb-3">
                    Create Post
                </a>


                <form action="{{ route('posts.truncate') }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger mb-3" style="margin-left:10px;">
                        Delete All Posts & Reset ID
                    </button>
                </form>



                <tr>
                <th scope="col">ID</th>
                <th scope="col">Title</th>
                <th scope="col">Post By</th>
                <th scope="col">Create At</th>
                <th scope="col">Post Link</th>
                <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
              @foreach($posts as $post)
                <tr>
                  <th scope="row">{{$post->id}}</th>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->posted_by }}</td>
                     <td>
                        {{ optional($post->created_at)->format('Y-m-d') }}
                    </td>
                    <td scope="col" style="max-width: 400px; color:red;overflow:hidden;text-overflow: ellipsis;"><a href="{{$post->PostLink}}" target="_blank">{{$post->PostLink}}</a></td>
                    <td>
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm p-1">Delete</button>
                        </form>
                        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-success btn-sm">
                            <button type="submit" class="btn btn-success btn-sm p-0">Edit</button>
                        </a>
                    </td>
                    
                </tr>
              @endforeach
            </tbody>
            </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
  </body>
</html>