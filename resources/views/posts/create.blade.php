<x-layout>
    <x-slot:title>Izveidot blogu</x-slot:title>
    <h1>Izveidot blogu</h1>
    @error("content")
        <p>{{ $message }}</p>
    @enderror
    <form method="POST" action="/posts">
        @csrf
        <input name="content"/>
        @error("category_name")
            <p>{{ $message }}</p>
        @enderror
        <select name="category_id">
            <option>Izvēlies kategoriju</option>
            @foreach ($categories as $category)
                <option value="{{$category->id}}" name="category_id">{{$category->category_name}}</option>
            @endforeach
        </select>
        <button>Saglabāt</button>
    </form>
</x-layout>