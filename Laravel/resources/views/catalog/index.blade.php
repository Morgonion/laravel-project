@extends('layouts.main_layout')

@section('main')
<div class="main">
    <div class="left">
        <a href="/">Главная</a> > <a href="/catalog">Каталог</a>
    </div>
    <h1 class="page_title">Каталог</h1>

    @if($user && $user->role == 1)
        <a href="/catalog/new-catalog">Добавить категорию</a>
    @endif

    <div class="grid-cat">
        @foreach($categories as $category)
                <a href="{{ route('catalog.category', ['slug' => $category->slug]) }}" class="cat-item">
                    {{ $category->name }}
                @if($user && $user->role == 1)
                    <form action="{{ route('catalog.deleteCategory', ['id' => $category->id]) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('POST')
                        <button type="submit" onclick="return confirm('Вы уверены, что хотите удалить эту категорию?')">Удалить</button>
                    </form>
                @endif
                </a>
        @endforeach
    </div>
</div>
@endsection