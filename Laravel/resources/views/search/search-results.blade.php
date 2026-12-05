@extends('layouts.main_layout')

@section('main')
<div class="main">

    <h1 class="page_title">Поиск</h1>

    <h2>Результаты поиска по запросу: "{{ $query }}"</h2>

    @if($products->isEmpty() && $categories->isEmpty())
        <p>Ничего не найдено.</p>
    @endif

    @if(!$categories->isEmpty())
        <h3>Категории:</h3>
        <ul>
            @foreach($categories as $category)
                <li>
                    <a href="{{ route('catalog.category', $category->slug) }}">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    @if(!$products->isEmpty())
        <h3>Товары:</h3>
        <ul>
            @foreach($products as $product)
                <li>
                    <a href="{{ route('catalog.showProduct', [
                        'categorySlug' => $product->category->slug,
                        'slug' => $product->slug
                    ]) }}">
                        {{ $product->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection