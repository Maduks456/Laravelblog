<x-layout>
    <h1>Blogs</h1>
    @foreach ($posts as $post)
        <ul>
            <li>
                <a href="posts/{{ $post->id }}">{{$post->content}}</a>
            </li>
        </ul>
    @endforeach
</x-layout>