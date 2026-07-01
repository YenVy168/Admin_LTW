<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Coffee House - Hương Vị Đậm Đà Việt Nam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        coffee: {
                            50: '#fdf8f5', 100: '#f9ece5', 200: '#f1d2c2', 300: '#e3ad92',
                            400: '#cf7e59', 500: '#be5d36', 600: '#a3482a', 700: '#873922',
                            800: '#6c2e1f', 900: '#481f16', 950: '#2b100b',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 20px -5px rgba(108, 46, 31, 0.15);
        }
    </style>
</head>
<body class="bg-coffee-50 font-sans text-gray-800 flex flex-col min-h-screen">

    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-coffee-100 shadow-sm transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-coffee-800 flex items-center justify-center text-white text-2xl shadow-md">
                        <i class="fa-solid fa-mug-hot"></i>
                    </div>
                    <div>
                        <span class="text-2xl font-serif font-bold text-coffee-900 tracking-wide">COFFEE <span class="text-coffee-600">ERA</span></span>
                        <p class="text-xs text-coffee-500 font-semibold tracking-widest uppercase">Pure & Fresh</p>
                    </div>
                </div>

                <nav class="hidden md:flex space-x-8">
                    <a href="#home" class="text-coffee-900 hover:text-coffee-600 font-semibold transition">Trang Chủ</a>
                    <a href="#about" class="text-gray-600 hover:text-coffee-600 font-semibold transition">Về Chúng Tôi</a>
                    <a href="#menu" class="text-gray-600 hover:text-coffee-600 font-semibold transition">Thực Đơn</a>
                    <a href="#contact" class="text-gray-600 hover:text-coffee-600 font-semibold transition">Liên Hệ</a>
                </nav>

                <div class="flex items-center gap-4">
                    <button onclick="toggleCartModal()" class="relative p-3 rounded-full bg-coffee-100 hover:bg-coffee-200 text-coffee-900 transition">
                        <i class="fa-solid fa-shopping-basket text-lg"></i>
                        <?php if ($cart_count > 0): ?>
                            <span class="absolute -top-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-amber-500 text-[11px] font-bold text-white ring-2 ring-white">
                                <?= $cart_count ?>
                            </span>
                        <?php endif; ?>
                    </button>
                    <a href="#menu" class="hidden sm:inline-block px-5 py-2.5 rounded-full bg-coffee-800 hover:bg-coffee-900 text-white font-medium text-sm transition">
                        Đặt Món Ngay
                    </a>
                </div>
            </div>
        </div>
    </header>