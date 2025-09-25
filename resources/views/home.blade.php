<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>

    @if ($errors->any())
    <ul>
    @foreach($errors->all() as $error)
        <li>{{$error}}</li>
    @endforeach
    </ul>
    @endif

    @auth
     <?php 
     $user = auth()->user();
     echo $user->name; ?>

    <h2>Create a post!</h2>
    <form action="/create-post" method="post">
        @CSRF
        <input type="text" name="title" placeholder="Title">
        <div>
        <textarea name="body" placeholder="Your thoughts"></textarea>
        </div>
        <button type="submit">Post</button>
    </form>

     <form action="/logout" method="post">
        @CSRF
        <button type="submit">Logout</button>
     </form>
    @else
    <form action="/register" method="post">
        @CSRF
        <input placeholder= "email" type="email" name="email">
        <input placeholder = "name" type="text" name="name">
        <input placeholder = "password" type="password" name="password">
        <button type="submit">Register</button>
        </form>

        <div>
        <form action="/login" method="post">
        @CSRF
        <input placeholder = "name" type="text" name="loginname">
        <input placeholder = "password" type="password" name="loginpassword">
        <button type="submit">Login</button>
        </form>
        </div>
    @endauth

        <div>
            <h2>Posts</h2>
            @foreach($posts as $post)
            <div>
                <h3>{{$post['title']}} by {{$post->user->name}}</h3>
                <br>
                {{$post['body']}}
                <p><a href="/edit-post/{{$post->id}}">Edit</a></p>
                <form action="/delete-post/{{$post->id}}" method="POST">
                    @CSRF
                    @method('DELETE')
                    <button>Delete</button>
                </form>
            </div>
            @endforeach
        </div>

    </body>
</html>