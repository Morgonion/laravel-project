@extends('layouts.main_layout')

@section('main')
@if($user && $user->role == 1)
<div class="main">
    <h1 class="page_title">Панель администратора</h1>

    <!-- Управление категориями -->
    <div class="admin-section">
        <h2>Категории</h2>
        <a href="/catalog/new-catalog" class="btn btn-primary">Добавить категорию</a>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Ссылка</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>
                            <form action="{{ route('catalog.deleteCategory', ['id' => $category->id]) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('POST')
                                <button type="submit" onclick="return confirm('Вы уверены, что хотите удалить эту категорию?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Управление продуктами -->
    <div class="admin-section">
        <h2>Продукты</h2>
        <a href="{{ route('product.addProductForm') }}" class="btn btn-primary">Добавить товар</a>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? 'Без категории' }}</td>
                        <td>{{ $product->price }} руб.</td>
                        <td>
                            <form action="{{ route('product.deleteProduct', ['id' => $product->id]) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('POST')
                                <button type="submit" onclick="return confirm('Вы уверены, что хотите удалить этот продукт?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
    <h2>У вас нет прав доступа к этой странице.</h2>
@endif
@endsection