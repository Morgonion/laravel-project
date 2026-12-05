<link rel="stylesheet" href="/css/style.css">
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="yandex-verification" content="59272eb537f0a515" />
    <!-- Yandex.Metrika counter -->
<script type="text/javascript" >
    (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
    m[i].l=1*new Date();
    for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
    k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
    (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");
 
    ym(99134789, "init", {
         clickmap:true,
         trackLinks:true,
         accurateTrackBounce:true,
         webvisor:true
    });
 </script>
 <noscript><div><img src="https://mc.yandex.ru/watch/99134789" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
 <!-- /Yandex.Metrika counter -->
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-7SBP5J5CW9"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-7SBP5J5CW9');
</script>
  <!-- /Google tag (gtag.js) -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аптечка — онлайн аптека с низкими ценами</title>
    <meta name="robots" content="">
    <meta name="description" content="Аптечка — ваш надежный помощник в заботе о здоровье.
    Широкий ассортимент лекарственных препаратов, медицинских товаров и косметики по выгодным ценам.
    Удобный онлайн-заказ и быстрая доставка.">
</head>
<header class="header">
        <a href="/" class="logo">
            <div class="logo-img">
                <img src="/assets/img/logo.png" alt="Аптечка">
            </div>
        </a>

        <div class="box-header">
            <form class="search-form" action="{{ route('search') }}" method="GET">
                <input class="search-form-input" type="text" name="query" placeholder="Поиск">
                <button class="search-form-submit" type="submit">Поиск</button>
            </form>
        </div>
        <a id="contactsbtn" class="contacts" href="{{route('about')}}/#contacts">Контакты</a>    
        <div class="header-right">
            @guest
                <a href="/auth" class="header-right-round cart">
                    <img src="/assets/img/cart.svg" alt="Корзина">
                </a>
            @endguest
            @auth
                <a href="/cart" class="header-right-round login">
                    <img src="/assets/img/cart.svg" alt="Корзина">
                </a>
            @endauth
            @guest
                <a href="/register" class="header-right-round login">
                    <img src="/assets/img/door.svg" alt="Вход">
                </a>
            @endguest
            @auth
                <a href="/profile" class="header-right-round login">
                    <img src="/assets/img/profile.svg" alt="Личный кабинет">
                </a>
            @endauth
        </div>
        </header>
    <nav class="under-header">
        <a href="/catalog" class="catalog">Каталог</a>
        @foreach($categories as $category)
            @if($category->id <= 3)
              <a class="catalog-item" href="{{ route('catalog.category', ['slug' => $category->slug]) }}">{{ $category->name }}</a>
            @endif
        @endforeach
        <div class="box-header phone">
            <form class="search-form" action="{{ route('search') }}" method="GET">
                <input class="search-form-input" type="text" name="query" placeholder="Поиск">
                <button class="search-form-submit" type="submit">Поиск</button>
            </form>
        </div>
    </nav>

<main>
    @yield('main')
</main>
<footer class="footer">
        <div class="footer-menu">
            <h2>Акции</h2>
            <ul>
                <li><a href="/#promo">Акции и предложения</a></li>
                <li><a href="/#promo">Программы лояльности</a></li>
            </ul>
        </div>
        <div class="footer-menu">
            <h2>О нас</h2>
            <ul>
                <li><a href="{{route('about')}}/#service">О сервисе</a></li>
                <li><a href="{{route('about')}}/#loyal">Программы лояльности</a></li>
                <li><a href="{{route('about')}}/#license">Лицензия и реквизиты</a></li>
                <li><a href="{{route('about')}}/#contacts">Контакты</a></li>
            </ul>
        </div>
        <div class="footer-menu">
            <h2>Важная информация</h2>
            <ul>
                <li><a href="{{route('help')}}/#how">Как сделать заказ?</a></li>
                <li><a href="{{route('help')}}#delivery">Правила доставки</a></li>
                <li><a href="{{route('help')}}#questions">Частозадаваемые вопросы</a></li>
                <li><a href="{{route('help')}}#returns">Предложить идею</a></li>
            </ul>
        </div>
        <div class="footer-map">
            <iframe src="https://yandex.ru/map-widget/v1/?ll=47.247731%2C56.139920&z=12"></iframe>
        </div>
</footer>
</div>
