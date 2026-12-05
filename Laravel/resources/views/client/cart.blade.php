@extends('layouts.main_layout')
@section('main')
<div class="main">
        <h1 class="page_title">Корзина</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
            @if (count($cart) > 0)
            <div class="grid-cat-items">
                
                    @foreach ($cart as $item)  
                    <div class="cart-item">                
                    @if(isset($item['image']))
                        <img src="{{$item['image']}}" alt="{{ $item['name'] }}">
                    @else
                        <img src="" alt="{{ $item['name'] }}">
                    @endif
                    <h3>{{ $item['name'] }}</h3>
                    <form class="counter" action="{{ route('cart.update') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <label for="">Кол-во: </label>
                        <input class="" type="hidden" name="product_id" value="{{ $item['id'] }}">
                        <input class="counter-input" type="number" name="quantity" class="form-control" value="{{ $item['quantity'] }}" min="1">
                    </form>
                    <p>Сумма: {{ $item['quantity'] * $item['price']}} р.</p>
                    <form class="remove" action="{{ route('cart.remove') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                    <button type="submit" class="delete-btn-cart">Удалить</button>
                    </form>
                </div>
                @endforeach
                    
                
            </div>
            <div class="total">
                <p>Итого: {{ array_sum(array_column($cart, 'total_price')) }} р.</p>
                <a href="/checkout" class="confirm-btn-cart">Оформить заказ</a>
            </div>
            
            @else
                <h2>Корзина пуста</h2>
            @endif
        </div>
        
    </div>
@endsection

