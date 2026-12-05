@extends('layouts.main_layout')
@section('main')
    <div class="main">
    <h1 class="page_title">Оформление заказа</h1>

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if(count($cart) > 0)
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
            <h2>Данные клиента</h2>
        
    <form class="profile-box" action="{{ route('checkout.place') }}" method="POST">
        @csrf
            <label for="name" class="form-label">Имя</label>
            <input type="text" class="profile-input" id="name" name="name" value="{{ auth()->user()->username ?? '' }}" required>
            <label for="address" class="form-label">Адрес</label>
            <textarea class="profile-input" id="address" name="address" required>{{ auth()->user()->address ?? '' }}</textarea>
           <label for="phone" class="form-label">Номер телефона</label>
           <input type="text" class="profile-input" id="phone" name="phone" value="{{ auth()->user()->phone ?? '' }}" required>
        <button type="submit" class="confirm-btn">Подтвердить заказ</button>
    </form>
</div>
@else
<p>Корзина пуста</p>
@endif
    </div>
@endsection