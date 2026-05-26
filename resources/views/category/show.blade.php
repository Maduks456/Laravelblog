<x-layout>
    <x-slot:title>
        {{ $category->category_name }}
    </x-slot:title>
    <h1>{{ $category->category_name }}</h1>
    <a href="{{ $category->id }}/edit">
        <button>
            Edit
        </button>
    </a>
    <form action="{{$category->id}}/delete"method="POST">
        @csrf
        @method("DELETE")
        <button>
            Dzēst
        </button>
    </form>
</x-layout>