@extends('layouts.main_layout')
@section('main')
<div class="main">
<h2>Регистрация</h2>
<div class="box">

<form action="{{ route('registration') }}" method="post" class="form-group-register">
 @csrf

     <label for="username">ФИО:</label>
     <input type="text" id="username" name="username" value="{{ old('username') }}" required
            class="form-control @error('username') is-invalid @enderror">
     @error('username')
         <span class="invalid-feedback" role="alert">
             <strong>{{ $message }}</strong>
         </span>
     @enderror

     <label for="email">Email:</label>
     <input type="email" id="email" name="email" value="{{ old('email') }}" required
            class="form-control @error('email') is-invalid @enderror">
     @error('email')
     <span class="invalid-feedback" role="alert">
             <strong>{{ $message }}</strong>
         </span>
     @enderror

     <label for="password">Пароль:</label>
    <input type="password" id="password" name="password" required class="form-control @error('password') is-invalid @enderror">
    @error('password')
        <span class="invalid-feedback" role="alert">
          <strong>{{ $message }}</strong>
        </span>
    @enderror

     <label for="confirm_password">Подтвердите пароль:</label>
    <input type="password" id="confirm_password" name="password_confirmation" required
           class="form-control @error('password_confirmation') is-invalid @enderror">
       @error('password_confirmation')
         <span class="invalid-feedback" role="alert">
             <strong>{{ $message }}</strong>
          </span>
       @enderror

 <a href="{{ route('auth') }}" class="link">Уже есть аккаунт?</a>
 <button class="submit" type="submit">Зарегистрироваться</button>
</form>

</div>
</div>

@endsection