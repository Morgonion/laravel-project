@extends('layouts.main_layout')
@section('main')
    <div class="main">
        <div class="box-promo">
            <h1>{{ $promotion->title }}</h1>
            <img src="{{$promotion->image}}" alt="{{ $promotion->title }}">
            <p>{{ $promotion->description }}</p>
            
        </div>
        <a href="/">Вернуться на главную</a>
    </div>
@endsection