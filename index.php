<?php

require_once 'config/data.php';

require_once 'cart-handler.php';

include_once 'includes/header.php';
$current_category = isset($_GET['cat']) ? $_GET['cat'] : 'all';
?>

<?php if (!empty($message)): ?>
<div id="alert-toast" class="fixed top-24 right-4 z-50 max-w-md p-4 rounded-xl shadow-2xl border flex items-start gap-3 transition-transform duration-300 translate-x-0 <?= $messageType === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-red-50 border-red-200 text-red-800' ?>">
    <div class="flex-1">
        <p class="text-sm font-medium leading-relaxed"><?= $message ?></p>
    </div>
    <button onclick="document.getElementById('alert-toast').remove()" class="text-gray-400 hover:text-gray-600">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>
<script>
    setTimeout(() => {
        const toast = document.getElementById('alert-toast');
        if (toast) {
            toast.style.transform = 'translateX(120%)';
            setTimeout(() => toast.remove(), 300);
        }
    }, 4000);
</script>
<?php endif; ?>

<main class="flex-grow">
    <!-- HERO SECTION -->
    <section id="home" class="relative bg-coffee-950 overflow-hidden py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <h1 class="text-4xl sm:text-6xl font-serif font-black text-white">Khơi Nguồn Cảm Hứng Từ <span class="text-coffee-400">Tách Cà Phê</span></h1>
                    <p class="text-lg text-coffee-200">Chào mừng bạn đến với thiên đường cà phê mộc thượng hạng.</p>
                    <a href="#menu" class="inline-block px-8 py-4 rounded-full bg-coffee-500 hover:bg-coffee-600 text-white font-bold transition">Khám phá Menu</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="menu" class="py-20 bg-coffee-50/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-serif font-black text-coffee-950">Thực Đơn Của Quán</h2>
</div>

            <div class="flex flex-wrap justify-center gap-2 mb-12">
                <a href="?cat=all#menu" class="px-5 py-2.5 rounded-full text-sm font-semibold <?= $current_category === 'all' ? 'bg-coffee-800 text-white' : 'bg-white text-coffee-900 border' ?>">Tất Cả Món</a>
                <a href="?cat=traditional#menu" class="px-5 py-2.5 rounded-full text-sm font-semibold <?= $current_category === 'traditional' ? 'bg-coffee-800 text-white' : 'bg-white text-coffee-900 border' ?>">Cà Phê Truyền Thống</a>
                <a href="?cat=machine#menu" class="px-5 py-2.5 rounded-full text-sm font-semibold <?= $current_category === 'machine' ? 'bg-coffee-800 text-white' : 'bg-white text-coffee-900 border' ?>">Cà Phê Pha Máy</a>
                <a href="?cat=tea#menu" class="px-5 py-2.5 rounded-full text-sm font-semibold <?= $current_category === 'tea' ? 'bg-coffee-800 text-white' : 'bg-white text-coffee-900 border' ?>">Trà / Trà Sữa</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php 
                $filtered_products = [];
                foreach ($products as $p) {
                    if ($current_category === 'all' || $p['category'] === $current_category) {
                        $filtered_products[] = $p;
                    }
                }
                
                foreach ($filtered_products as $product): 
                ?>
                    <div class="product-card bg-white rounded-3xl overflow-hidden border shadow-sm flex flex-col justify-between">
                        <img src="<?= $product['image'] ?>" class="w-full h-52 object-cover">
                        <div class="p-6 space-y-4">
                            <h3 class="text-xl font-bold text-coffee-950"><?= $product['name'] ?></h3>
                            <p class="text-sm text-gray-500"><?= number_format($product['price'], 0, ',', '.') ?> đ</p>
                            <form method="POST" action="#menu">
                                <input type="hidden" name="action" value="add_to_cart">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <button type="submit" class="w-full py-3 rounded-2xl bg-coffee-50 hover:bg-coffee-800 text-coffee-900 hover:text-white font-semibold text-sm transition-all">
                                    Thêm Vào Giỏ Hàng
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php

include_once 'includes/cart-modal.php';
include_once 'includes/footer.php';
?>