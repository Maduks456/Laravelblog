<x-layout>
    <x-slot:title>{{ $category->category_name}} edit</x-slot:title>
    <h1>{{ $category->category_name}} edit</h1>
    <form action="/categories/{{ $category->id }}" method="POST">
        @csrf
        @method('PUT')
        <label>
            <input type="text" name="category_name" value="{{ old('category_name', $category->category_name)}}">
        </label>
        @error("category_name")
            <p>{{ $message }}</p>
        @enderror      
        <button>Saglabāt</button>
    </form>
</x-layout>