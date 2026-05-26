<x-layout>
    <x-slot:title>Kategorijas</x-slot:title>
    <h1>Kategorijas</h1>
    @foreach ($categories as $category)
        <ul>
            <li>
                <a href="categories/{{ $category->id }}">{{$category->category_name}}</a>
            </li>
        </ul>
    @endforeach
</x-layout>