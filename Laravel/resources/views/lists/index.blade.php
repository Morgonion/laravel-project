@extends('layouts.main_layout')
@section('main')
    <div class="main">
        <div class="left">
            <a href="/">Главная</a>
        </div>

    <div class="slider-menu">
        <div class="slider-images">
            <!-- Слайды -->
            <div class="slider-menu-item active">
                <img src="/assets/img/linax.jpg" alt="Акции 1">
            </div>
            <div class="slider-menu-item">
                <img src="/assets/img/max.jpg" alt="Акции 2">
            </div>
            <div class="slider-menu-item">
                <img src="/assets/img/arb.jpg" alt="Акции 3">
            </div>
        </div>

    <!-- Индикаторы -->
    <div class="slider-menu-rounds">
        <div class="slider-menu-round active" data-index="0"></div>
        <div class="slider-menu-round" data-index="1"></div>
        <div class="slider-menu-round" data-index="2"></div>
    </div>
</div>
 
        <div id="promo" class="stock">
            <h2>Акции</h2>
            <div class="grid">
            @if($promotions->count() > 0)
                    @foreach($promotions as $promotion)
                            <a class="stock-item" href="{{ route('promo.show', ['slug' => $promotion->slug]) }}">
                                <div class="stock-item-img">
                                    <img src="{{$promotion->image}}" alt="{{ $promotion->title }}">
                                </div>
                                <div class="stock-item-text">
                                    <h3>{{ $promotion->title }}</h3>
                                    <p>{{ $promotion->description }}</p>
                                </div>
                            </a>
                    @endforeach
            @else
                <p>Нет активных акций.</p>
            @endif
                
            </div>
        </div>
            <!-- Popular requests -->
            
            <div class="popular-requests">
                <h2>Популярные запросы</h2>
                <div class="grid">
                @if(isset($firstProducts) && count($firstProducts) > 0)
                    @foreach($categories as $category)
                       @if(isset($firstProducts[$category->id]))
                            <a class="request-item" href="{{ route('catalog.showProduct', ['categorySlug' => $category->slug, 'slug' => $firstProducts[$category->id]->slug]) }}">
                                <div class="request-item-img">
                                    @if($firstProducts[$category->id]->image)
                                        <img src="{{$firstProducts[$category->id]->image}}" alt="{{$firstProducts[$category->id]->name}}">
                                    @endif
                                </div>
                                <div class="request-item-text">
                                    <h3>{{ $firstProducts[$category->id]->name }}</h3>
                                </div>
                            </a>
                        @endif
                    @endforeach
                @endif
                </div>
             </div>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
    const sliderImages = document.querySelector(".slider-images");
    const slides = document.querySelectorAll(".slider-menu-item");
    const indicators = document.querySelectorAll(".slider-menu-round");

    let currentIndex = 0;
    let interval;

    function updateSlider(index) {
        sliderImages.style.transform = `translateX(-${index * 100}%)`;

        indicators.forEach((indicator, i) => {
            indicator.classList.toggle("active", i === index);
        });

        currentIndex = index;
    }

    indicators.forEach((indicator, index) => {
        indicator.addEventListener("click", () => {
            clearInterval(interval);
            updateSlider(index);
            startAutoSlide(); 
        });
    });

    function autoSlide() {
        currentIndex = (currentIndex + 1) % slides.length;
        updateSlider(currentIndex);
    }
    function startAutoSlide() {
        interval = setInterval(autoSlide, 5000);
    }
    updateSlider(currentIndex);
    startAutoSlide();
    });
    </script>
    </div>
@endsection