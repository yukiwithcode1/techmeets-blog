<h1>記事を書く</h1>
@if ($errors->any())
    <div style="color: red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
<form method="POST" action="/posts">
    @csrf
    <p>タイトル<br><input type="text" name="title"></p>
    <p>本文<br><textarea name="content" rows="5"></textarea></p>
    <button type="submit">投稿する</button>
</form>