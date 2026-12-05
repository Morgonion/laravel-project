@extends('layouts.main_layout')

@section('main')
<div class="main">
    <h1 class="page_title">Добавить новый продукт</h1>
    <div class="add-category-form">
        <form action="{{ route('product.addProduct') }}" method="POST" enctype="multipart/form-data">
            @csrf
    
            <div>
                <label for="name">Название:</label>
                <input type="text" name="name" id="name" required>
            </div>
    
            <div>
                <label for="slug">Slug:</label>
                <input type="text" name="slug" id="slug" required>
            </div>
    
            <div>
                <label for="brand">Бренд:</label>
                <input type="text" name="brand" id="brand" required>
            </div>
    
            <div>
                <label for="form">Форма выпуска:</label>
                <input type="text" name="form" id="form" required>
            </div>
    
            <div>
                <label for="dosage">Дозировка:</label>
                <input type="text" name="dosage" id="dosage" required>
            </div>
    
    
            <div>
                <label for="inside">Внутренний состав:</label>
                <textarea name="inside" id="inside" required></textarea>
            </div>
    
            <div>
                <label for="manufacturer">Производитель:</label>
                <input type="text" name="manufacturer" id="manufacturer" required>
            </div>
    
            <div>
                <label for="country_manufacturer">Страна производителя:</label>
                <input type="text" name="country_manufacturer" id="country_manufacturer" required>
            </div>
    
            <div>
                <label for="active_substance">Активное вещество:</label>
                <input type="text" name="active_substance" id="active_substance" required>
            </div>
    
            <div>
                <label for="instruction">Инструкция:</label>
                <textarea name="instruction" id="instruction" required></textarea>
            </div>
    
            <div>
                <label for="contraindications">Противопоказания:</label>
                <textarea name="contraindications" id="contraindications" required></textarea>
            </div>
    
            <div>
                <label for="description">Описание:</label>
                <textarea name="description" id="description" required></textarea>
            </div>
    
            <div>
                <label for="price">Цена:</label>
                <input type="number" step="0.01" name="price" id="price" required>
            </div>
    
            <div>
                <label for="category_id">Категория:</label>
                <select name="category_id" id="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
    
            <div>
                <label for="image">Изображение:</label>
                <input type="file" name="image" id="image">
            </div>
            @if ($errors->any())
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <button type="submit">Добавить продукт</button>
        </form>
    </div>
</div>
@endsection