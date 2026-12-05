@extends('layouts.main_layout')
@section('main')
    <div class="main">
    <div class="left">
        <a href="/profile">Профиль</a>><a href="client/change-password">Смена пароля</a>
    </div>
    <h1 class="page_title">Смена пароля</h1>
          @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
         @endif
         @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
         @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form class="edit-profile-box wide-50" action="{{ route('client.update-password') }}" method="POST">
            @csrf
            
                <label for="current_password" class="form-label">Текущий пароль</label>
                <input type="password" class="form-control" id="current_password" name="current_password" required>
                <label for="password" class="form-label">Новый пароль</label>
                <input type="password" class="form-control" id="password" name="password" required>
                <label for="password_confirmation" class="form-label">Подтверждение нового пароля</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                <button type="submit" class="confirm-btn col-right">Изменить пароль</button>
        </form>
        <a href="/">Вернуться на главную</a>
    </div>
@endsection