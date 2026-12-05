@extends('layouts.main_layout')
@section('main')
    <div class="main">
    <div class="left">
        <a href="/profile">Профиль</a>><a href="profile/edit">Редактирование профиля</a>
    </div>
    <h1 class="page_title">Редактирование профиля</h1>
        <form class="edit-profile-box wide-50" method="POST" action="{{ route('client.update-profile') }}">
            @csrf
                <label for="username" class="form-label">ФИО</label>
                <input type="text" class="profile-input" id="username" name="username" value="{{ auth()->user()->username }}" required>
                <label for="email" class="form-label">Email</label>
                <input type="email" class="profile-input" id="email" name="email" value="{{ auth()->user()->email }}" required>

               <label for="phone" class="form-label">Номер телефона</label>
              <input type="text" class="profile-input" id="phone" name="phone" value="{{ auth()->user()->phone }}" >

                 <label for="address" class="form-label">Адрес</label>
                <input type="text" class="profile-input" id="address" name="address" value="{{ auth()->user()->address }}" >
            <button type="submit" class="confirm-btn col-right">Сохранить</button>
        </form>
    </div>
</div>
@endsection