@extends('layouts.main_layout')

@section('main')
<div class="main">
    <div class="left">
        <a href="/">Главная</a> > <a href="/catalog">Каталог</a> > <a href="/catalog/{{ $category->slug }}">{{ $category->name }}</a>
    </div>
    <h1 class="page_title">{{ $category->name }}</h1>

    <div class="grid-cat-items">
        @foreach($products as $item)
            <div class="grid-cat-item">
                <img src="{{ $item->image }}" alt="{{ $item->name }}">
                <h3>{{ $item->name }}</h3>
                <p>{{ $item->description }}</p>
                <p class="card-price">Цена: {{ $item->price }} руб.</p>
                <a href="{{ route('catalog.showProduct', ['categorySlug' => $category->slug, 'slug' => $item->slug]) }}">Подробнее</a>
            </div>
        @endforeach
    </div>
</div>
@endsection