@extends('layouts.main_layout')
@section('main')
    <div class="main">
        <div class="box">        
        <h2>Заказ успешно оформлен!
        <br> Спасибо за ваш заказ. Номер вашего заказа: {{ $orderId }}.</h2>
        </div>
        <a href="/">Вернуться на главную</a>
    </div>
@endsection