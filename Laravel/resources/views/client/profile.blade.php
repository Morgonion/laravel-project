@extends('layouts.main_layout')
@section('main')
<div class="main">
    <div class="left">
        <a href="/profile">Профиль</a>
    </div>
    <h2>Профиль</h2>
    @auth
    <form action="{{ route('logout') }}" method="post">
        @csrf
        <button class="exit" type="submit">Выйти из аккаунта</button>
    </form>
    @endauth
    @if(auth()->user()->role == 1)
        <a href="/admin">Панель администратора</a>
    @endif
    <div class="profile-box">
        <div class="profile-image">
            <img src="{{ asset('assets/img/user.png') }}" alt="Аватар">
        </div>
        <form class="profile-info">
            <h3>ФИО: <input disabled class="profile-input" type="text" name="FIO" id="FIO" value="{{ auth()->user()->username }}"></h3>
            <h3>Email: <input disabled class="profile-input" type="text" name="email" id="email" value="{{ auth()->user()->email }}"></h3>
            <h3>Номер телефона:<input disabled class="profile-input" type="text" name="phone" id="phone" value="{{ auth()->user()->phone }}"></h3>
            <h3>Адрес:<input disabled class="profile-input" type="text" name="address" id="address" value="{{ auth()->user()->address }}"></h3>
        </form>
        <div class="profile-edit">
            <a href="profile/edit">Редактировать</a>
        </div>
        <div class="profile-edit">
            <a href="client/change-password">Сменить пароль</a>
        </div>
    </div>
    <h2>Заказы</h2>
    <div class="orders">
      @if (count($orders) > 0)
          @foreach($orders as $order)
             <div class="order">
                <h3>Номер заказа: {{ $order->id }}</h3>
                <h3>Дата заказа: {{ $order->created_at }}</h3>
                <h3>Сумма заказа: {{ $order->total_price }}</h3>
                <!-- <a href="#">Просмотреть</a> -->
            </div>
          @endforeach
      @else
          <p>У вас нет заказов.</p>
      @endif
  </div>
</div>
@endsection