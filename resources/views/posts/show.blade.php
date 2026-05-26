<x-layout>
    <x-slot:title>
        {{ $post->content }}
    </x-slot:title>
    <h1>{{ $post->content }}</h1>
    <p>{{$post->Category->category_name}}</p>
    <a href="{{ $post->id }}/edit">
        <button>
            Edit
        </button>
    </a>
    <form action="{{$post->id}}/delete"method="POST">
        @csrf
        @method("DELETE")
        <button>
            Dzēst
        </button>
    </form>
    <h1>Izveidot komentāru</h1>
        <form action="/comments" method="POST">
            @csrf
            @error("author")
                <p>{{ $message }}</p>
            @enderror
            <label> Autors:<input type="text" name="author"></label>
            @error("creation_time")
                <p>{{ $message }}</p>
            @enderror
            <label>Datums: <input type="datetime-local" name="creation_time"></label>
            @error("content")
                <p>{{ $message }}</p>
            @enderror
            <label>Jūsu komentārs: <input type="text" name="content"> </label>
            <input type="hidden" value="{{$post->id}}" name="post_id">
            <button>Komentēt</button>
        </form>
        @foreach ($post->comments as $comment)
            <div>
                <div>
                   {{$comment->author}} 
                </div>
                <div>
                   {{$comment->creation_time}} 
                </div>
                <div>
                   {{$comment->content}} 
                </div>
                <a href="comments/{{ $comment->id }}/edit">
                    <button>
                        Edit
                    </button>
                </a>
                <form action="comments/{{$comment->id}}/delete"method="POST">
                    @csrf
                    @method("DELETE")
                    <button>
                        Dzēst
                    </button>
                </form>
            </div>
        @endforeach

</x-layout>