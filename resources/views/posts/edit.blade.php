<x-layout>
    <x-slot:title>{{ $post->content}} edit</x-slot:title>
    <h1>{{ $post->content}} edit</h1>
    <form action="/posts/{{ $post->id }}" method="POST">
        @csrf
        @method('PUT')
        <label>
            <input type="text" name="content" value="{{ old('content', $post->content)}}">
        </label>
        @error("content")
            <p>{{ $message }}</p>
        @enderror      
        @error("category_name")
            <p>{{ $message }}</p>
        @enderror
        <select name="category_id">
            <option>Izvēlies kategoriju</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id}}"{{$post->category_id==$category->id? "selected" : " " }} name="category_id">{{$category->category_name}}</option>
            @endforeach
        </select>
        <button>Saglabāt</button>
    </form>
</x-layout>