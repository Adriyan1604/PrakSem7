<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Suksema Coffee</title>
    <link rel="stylesheet" href="/css/menu.css">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Mukta&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Ephesis&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Madimi+One&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div class="logo">
        <img src="{{ asset('assets/trasp.png') }}" alt="Suksema Coffee Logo" class="logo-image">
    </div>
    <nav>
        <ul>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/menu') }}" class="active">Menu</a></li>
            <li><a href="{{ url('/login') }}">login</a></li>
        </ul>
    </nav>
</header>

<section class="menu-section">
    <h1>Our Menu</h1>
    <div class="menu-categories">
        <button class="menu-button active" onclick="filterMenu('all')">All</button>
        <button class="menu-button" onclick="filterMenu('coffee')">Coffee</button>
        <button class="menu-button" onclick="filterMenu('tea')">Tea</button>
        <button class="menu-button" onclick="filterMenu('makanan')">Makanan</button>
    </div>

    <div class="menu-items">
        <!-- Coffee 1 -->
        <div class="menu-item coffee">
            <img src="{{ asset('assets/eskopikodya.png') }}" alt="Es kopi kodya">
            <h2>Es kopi kodya</h2>
            <p>Rich and creamy cold coffee with a smooth finish.</p>
            <div class="price-and-button">
                <span class="price">10k</span>
                <a class="order-btn"
                   href="{{ route('order.customer', ['menu' => 'Es kopi kodya', 'price' => 10, 'image' => 'assets/eskopikodya.png']) }}">
                    Order
                </a>
            </div>
        </div>

        <!-- Coffee 2 -->
        <div class="menu-item coffee">
            <img src="{{ asset('assets/eskopikaramel.webp') }}" alt="Es kopi karamel">
            <h2>Es kopi karamel</h2>
            <p>Classic coffee with a touch of vanilla sweetness.</p>
            <div class="price-and-button">
                <span class="price">12k</span>
                <a class="order-btn"
                   href="{{ route('order.customer', ['menu' => 'Es kopi karamel', 'price' => 12, 'image' => 'assets/eskopikaramel.webp']) }}">
                    Order
                </a>
            </div>
        </div>

        <!-- Tea -->
        <div class="menu-item tea">
            <img src="{{ asset('assets/greentea.jpg') }}" alt="Green Tea">
            <h2>Green Tea</h2>
            <p>Refreshing and soothing, perfect for relaxation.</p>
            <div class="price-and-button">
                <span class="price">12k</span>
                <a class="order-btn"
                   href="{{ route('order.customer', ['menu' => 'Green Tea', 'price' => 12, 'image' => 'assets/greentea.jpg']) }}">
                    Order
                </a>
            </div>
        </div>

        <!-- Makanan 1 -->
        <div class="menu-item makanan">
            <img src="{{ asset('assets/bule.jpg') }}" alt="Indomie bule">
            <h2>Indomie bule</h2>
            <p>Refreshing and soothing, perfect for relaxation.</p>
            <div class="price-and-button">
                <span class="price">12k</span>
                <a class="order-btn"
                   href="{{ route('order.customer', ['menu' => 'Indomie bule', 'price' => 12, 'image' => 'assets/bule.jpg']) }}">
                    Order
                </a>
            </div>
        </div>

        <!-- Makanan 2 -->
        <div class="menu-item makanan">
            <img src="{{ asset('assets/nasialuh.jpeg') }}" alt="Nasi aluh kodya">
            <h2>Nasi aluh kodya</h2>
            <p>Refreshing and soothing, perfect for relaxation.</p>
            <div class="price-and-button">
                <span class="price">12k</span>
                <a class="order-btn"
                   href="{{ route('order.customer', ['menu' => 'Nasi aluh kodya', 'price' => 12, 'image' => 'assets/nasialuh.jpeg']) }}">
                    Order
                </a>
            </div>
        </div>

        <!-- Makanan 3 -->
        <div class="menu-item makanan">
            <img src="{{ asset('assets/pecel.jpg') }}" alt="Pecel">
            <h2>Pecel</h2>
            <p>Refreshing and soothing, perfect for relaxation.</p>
            <div class="price-and-button">
                <span class="price">12k</span>
                <a class="order-btn"
                   href="{{ route('order.customer', ['menu' => 'Pecel', 'price' => 12, 'image' => 'assets/pecel.jpg']) }}">
                    Order
                </a>
            </div>
        </div>

        <!-- Makanan 4 -->
        <div class="menu-item makanan">
            <img src="{{ asset('assets/indomie.jpg') }}" alt="Indomie Goreng/kuah">
            <h2>Indomie Goreng/kuah</h2>
            <p>Refreshing and soothing, perfect for relaxation.</p>
            <div class="price-and-button">
                <span class="price">12k</span>
                <a class="order-btn"
                   href="{{ route('order.customer', ['menu' => 'Indomie Goreng/kuah', 'price' => 12, 'image' => 'assets/indomie.jpg']) }}">
                    Order
                </a>
            </div>
        </div>
        <!-- Tambahkan item lain di sini dengan pola yang sama -->
    </div>
</section>

<script src="/js/menu.js"></script>
</body>
</html>