
@extends('layouts.main_layout')
@section('main')
<div class="main">
    <div class="left">
        <a href="/">Главная</a>><a href="/catalog">Каталог</a>><a href="/catalog/{{ $category->slug }}">{{ $category->name }}</a>><a href="/catalog/{{ $category->slug }}/{{ $product->slug }}">{{ $product->name }}</a>
    </div>
<title>{{ $product->name }}</title>
<h1 class="page_title">{{ $product->name }}</h1>
<div class="Product-grid">
    <img src="{{$product->image}}" alt="{{ $product->name }}">
    <div class="product-data">
        <p class="product-left"> Бренд:</p>
        <p class="product-right">{{ $product->brand }}</p>
        <p class="product-left"> Форма: </p>
        <p class="product-right">{{ $product->form }} </p>
        <p class="product-left"> Дозировка: </p>
        <p class="product-right">{{ $product->dosage }} </p>
    </div>
    <form class="block" action="{{ route('cart.add') }}" method="POST">
        @csrf
        <p class="price-value">Цена: {{ $product->price }} руб.</p>
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <div class="grid-col-2">
        <label for="quantity">Количество:</label>
        <input class="count" type="number" name="quantity" value="1" min="1" max="99">
        </div>
        @guest
                <a href="/auth" class="confirm-btn" class="submit">Авторизоваться</a>
            @endguest
        @auth
            <button class="confirm-btn" type="submit">Добавить в корзину</button>
        @endauth
    </form>
</div>

<h2>Описание</h2>
    <p class="center">{{ $product->description }}</p>
<h2>Характеристики</h2>
<div class="product-data-2">
        <p class="product-left"> Срок годности:</p>
        <p class="product-right"> {{ $product->expiration_date }} </p>
        <p class="product-left"> Количество в упаковке:</p>
        <p class="product-right"> {{ $product->inside }} </p>
        <p class="product-left"> Производитель:</p>
        <p class="product-right"> {{ $product->manufacturer }} </p>
        <p class="product-left"> Страна производитель:</p>
        <p class="product-right"> {{ $product->country_manufacturer }} </p>

        <p class="product-left"> Активное вещество:</p>
        <p class="product-right"> {{ $product->active_substance }} </p>
        <p class="product-left"> Инструкция:</p>
        <p class="product-right"> {{ $product->instruction }} </p>
        <p class="product-left"> Противопоказания:</p>
        <p class="product-right"> {{ $product->contraindications }} </p>

</div>
</div>
@endsection