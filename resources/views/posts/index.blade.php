<h1>Posts</h1>

<form method="POST" action="{{ route('posts.store') }}">
    @csrf
    <input type="text" name="title" placeholder="Title">
    <br><br>
    <textarea name="content" placeholder="Content"></textarea>
    <br><br>
    <button type="submit">Add Post</button>
</form>

<hr>

@foreach ($posts as $post)
    <h3>{{ $post->title }}</h3>
    <p>{{ $post->content }}</p>
    <small>
    By {{ $post->user->name }} |
    Roles:
    @foreach ($post->user->roles as $role)
        {{ $role->name }}
    @endforeach
</small>

    <form method="POST" action="{{ route('posts.destroy', $post->id) }}">
        @csrf
        @method('DELETE')
        <button>Delete</button>
    </form>

    <hr>
@endforeach

{{ $posts->links() }}
<hr>

<h2>AJAX Posts</h2>
<button id="loadPosts">Load Posts using AJAX</button>

<div id="ajaxPosts"></div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $('#loadPosts').click(function () {
        $.ajax({
            url: '/api/posts',
            method: 'GET',
            success: function (data) {
                let output = '';

                data.forEach(function (post) {
                    output += '<h3>' + post.title + '</h3>';
                    output += '<p>' + post.content + '</p>';
                    output += '<small>By ' + post.user.name + '</small><hr>';
                });

                $('#ajaxPosts').html(output);
            }
        });
    });
</script>
