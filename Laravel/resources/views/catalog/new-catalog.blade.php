@extends('layouts.main_layout')
@section('main')
    <div class="main">
    <h3>Добавить новую категорию</h3>
        <div class="add-category-form">
            <form action="{{ route('catalog.addCategory') }}" method="POST">
                @csrf
                <div>
                    <label for="name">Название категории:</label>
                    <input type="text" name="name" id="name" required>
                </div>
                <div>
                    <label for="slug">Slug категории:</label>
                    <input type="text" name="slug" id="slug" required>
                </div>
                <button type="submit">Добавить категорию</button>
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <a href="/">Вернуться на главную</a>
    </div>
@endsection