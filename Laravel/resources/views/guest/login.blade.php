@extends('layouts.main_layout')
@section('main')
    <div class="main">
        <div class="box">
            <form action="{{route('login')}}" method="post" class="form-group-login">
                @csrf
                <h2 class="span">Авторизация</h2>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            
                <label for="password">Пароль:</label>
                <input type="password" id="password" name="password" required>
            
                <button class="submit span" type="submit">Авторизоваться</button>
                <a href="{{route('register')}}" class="link">Нет аккаунта?</a>
                <!-- <a href="{{route('login')}}" class="link">Забыли пароль</a> -->
            </form>
        </div>
    </div>
@endsection