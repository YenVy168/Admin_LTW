<div id="cart-modal" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleCartModal()" class="fixed inset-0 bg-gray-950/60 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="relative inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full">
            <div class="bg-coffee-950 px-6 py-5 flex items-center justify-between text-white">
                <h3 class="text-xl font-serif font-bold flex items-center gap-2">
                    <i class="fa-solid fa-shopping-cart text-amber-500"></i> Giỏ Hàng Của Bạn
                </h3>
                <button onclick="toggleCartModal()" class="text-gray-400 hover:text-white transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="p-6">
                <?php if (empty($_SESSION['cart'])): ?>
                    <div class="text-center py-12 space-y-4">
                        <div class="w-20 h-20 rounded-full bg-coffee-50 flex items-center justify-center mx-auto text-coffee-300 text-3xl">
                            <i class="fa-solid fa-basket-shopping"></i>
                        </div>
                        <div>+
                            <h4 class="font-bold text-gray-700">Giỏ hàng rỗng!</h4>
                            <p class="text-sm text-gray-500 mt-1">Quay lại menu và thêm món nhé.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="max-h-64 overflow-y-auto divide-y divide-gray-100 pr-2">
                        <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                            <div class="flex items-center gap-4 py-4">
                                <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>" class="w-16 h-16 rounded-xl object-cover flex-shrink-0">
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-gray-900 truncate"><?= $item['name'] ?></h4>
                                    <p class="text-xs text-gray-500 mt-1"><?= number_format($item['price'], 0, ',', '.') ?> đ</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-semibold text-gray-700">x <?= $item['quantity'] ?></span>
                                    <span class="text-sm font-bold text-coffee-900"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> đ</span>
                                    <form method="POST" action="">
                                        <input type="hidden" name="action" value="remove_item">
                                        <input type="hidden" name="product_id" value="<?= $id ?>">
                                        <button type="submit" class="p-1 text-red-400 hover:text-red-600 transition">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="border-t border-gray-100 pt-4 mt-4 space-y-2">
                        <div class="flex justify-between items-center text-sm text-gray-600">
                            <span>Tạm tính:</span>
                            <span><?= number_format($cart_total, 0, ',', '.') ?> đ</span>
                        </div>
                        <div class="flex justify-between items-center text-lg font-bold text-coffee-950 pt-2 border-t border-dashed border-gray-200">
                            <span>Tổng cộng:</span>
                            <span><?= number_format($cart_total, 0, ',', '.') ?> đ</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6 mt-6">
                        <h4 class="text-md font-bold text-coffee-950 mb-3">Thông Tin Giao Hàng</h4>
                        <form method="POST" action="" class="space-y-3">
                            <input type="hidden" name="action" value="checkout">
                            <div class="grid grid-cols-2 gap-3">
                                <input type="text" name="customer_name" placeholder="Họ tên *" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs">
                                <input type="tel" name="customer_phone" placeholder="Số điện thoại *" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs">
                            </div>
                            <input type="text" name="customer_address" placeholder="Địa chỉ giao nhận *" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs">
                            <input type="text" name="customer_note" placeholder="Ghi chú thêm..." class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs">
                            
                            <div class="flex items-center gap-2 pt-2">
                                <button type="submit" name="action" value="clear_cart" class="px-4 py-3 rounded-xl border border-red-200 text-red-600 font-semibold text-xs">Xóa Giỏ</button>
                                <button type="submit" class="flex-1 py-3 rounded-xl bg-coffee-800 text-white font-bold text-xs">Xác Nhận Đặt Hàng</button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>