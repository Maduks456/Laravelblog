<x-layout>
    <x-slot:title>Comment edit</x-slot:title>
    <h1>Comment edit</h1>
    <form action="/posts/comments/{{ $comment->id }}" method="POST">
        @csrf
        @method('PUT')
        @error("author")
                <p>{{ $message }}</p>
            @enderror
            <label> Autors: <input type="text" name="author" value="{{ old('author', $comment->author)}}"></label>
            @error("creation_time")
                <p>{{ $message }}</p>
            @enderror
            <label>Datums: <input type="datetime-local" name="creation_time" value="{{ old('creation_time', $comment->creation_time)}}"></label>
            @error("content")
                <p>{{ $message }}</p>
            @enderror
            <label>Jūsu komentārs: <input type="text" name="content" value="{{ old('content', $comment->content)}}"> </label>
            <input type="hidden" value="{{$comment->post_id}}" name="post_id">
        <button>Saglabāt</button>
    </form>
</x-layout>