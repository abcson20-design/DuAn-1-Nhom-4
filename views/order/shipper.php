<?php
$pageTitle = $pageTitle ?? 'Cổng thông tin Giao vận & Shipper - NEXVORA';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-screen bg-slate-950 py-10 px-4 sm:px-6 lg:px-8 text-slate-100">
    <div class="max-w-5xl mx-auto space-y-8">
        
        <!-- Header Banner Shipper -->
        <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-blue-900/60 via-indigo-900/40 to-slate-900 border border-indigo-500/30 backdrop-blur-xl relative overflow-hidden shadow-2xl">
            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-500/20 text-cyan-300 text-xs font-bold border border-cyan-500/30 mb-2">
                        <i class="fa-solid fa-truck-fast"></i> Hệ Thống Giao Vận & Người Giao Hàng
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Cổng Quản Lý Giao Hàng (Shipper Portal)</h1>
                    <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl leading-relaxed">
                        Từ đơn vị vận chuyển, Shipper tiếp nhận đơn hàng, tiến hành đi giao. Khi khách nhận, Shipper bấm xác nhận hoàn tất hoặc chọn lý do trả hàng về kho nếu khách không nhận.
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="<?= BASE_URL ?>index.php?url=auth/orders" class="px-4 py-2.5 rounded-xl bg-slate-900/80 hover:bg-slate-800 border border-slate-700 text-slate-200 text-xs font-bold transition flex items-center gap-2">
                        <i class="fa-solid fa-box-open text-cyan-400"></i> Xem Đơn Khách Hàng
                    </a>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php if (!empty($_SESSION['flash_shipper_msg'])): ?>
            <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 text-xs flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-base text-emerald-400"></i>
                    <span><?= htmlspecialchars($_SESSION['flash_shipper_msg']) ?></span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white">&times;</button>
            </div>
            <?php unset($_SESSION['flash_shipper_msg']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_shipper_err'])): ?>
            <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-triangle-exclamation text-base text-rose-400"></i>
                    <span><?= htmlspecialchars($_SESSION['flash_shipper_err']) ?></span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-white">&times;</button>
            </div>
            <?php unset($_SESSION['flash_shipper_err']); ?>
        <?php endif; ?>

        <!-- Form Tra cứu / Nhận đơn Shipper -->
        <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-6 shadow-xl space-y-4">
            <h2 class="text-sm font-bold text-cyan-400 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass"></i> Tra Cứu Đơn Giao Hàng Bằng Mã Đơn
            </h2>
            <form action="<?= BASE_URL ?>index.php" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="hidden" name="url" value="order/shipper">
                <div class="flex-1 relative">
                    <i class="fa-solid fa-barcode absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                    <input type="text" name="code" value="<?= htmlspecialchars($_GET['code'] ?? '') ?>" placeholder="Nhập mã đơn hàng (VD: TS26...)" class="w-full bg-slate-950 border border-slate-700 rounded-2xl pl-10 pr-4 py-3 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 transition font-mono">
                </div>
                <button type="submit" class="px-6 py-3 rounded-2xl bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-bold text-xs shadow-lg shadow-cyan-500/20 transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-truck"></i> Tìm & Xử Lý Đơn
                </button>
            </form>
        </div>

        <?php if (!empty($order)): ?>
            <!-- Chi Tiết Đơn Hàng Cần Xử Lý -->
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-800 gap-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="text-lg font-black text-white font-mono">#<?= htmlspecialchars($order['order_code']) ?></span>
                            <?php
                            $stMap = [
                                'pending' => ['bg' => 'bg-amber-500/20 text-amber-300 border-amber-500/40', 'label' => 'Chờ duyệt'],
                                'confirmed' => ['bg' => 'bg-cyan-500/20 text-cyan-300 border-cyan-500/40', 'label' => 'Đã duyệt kho'],
                                'shipping' => ['bg' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/40', 'label' => 'Đang giao hàng'],
                                'completed' => ['bg' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40', 'label' => 'Đã giao thành công'],
                                'returned' => ['bg' => 'bg-purple-500/20 text-purple-300 border-purple-500/40', 'label' => 'Đã hoàn/trả về kho'],
                                'cancelled' => ['bg' => 'bg-rose-500/20 text-rose-300 border-rose-500/40', 'label' => 'Đã hủy']
                            ];
                            $st = $stMap[$order['order_status']] ?? ['bg' => 'bg-slate-800 text-slate-300', 'label' => $order['order_status']];
                            ?>
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold border <?= $st['bg'] ?>"><?= $st['label'] ?></span>
                        </div>
                        <p class="text-slate-400 text-xs mt-1">Ngày đặt: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                    </div>

                    <div class="text-right">
                        <span class="text-xs text-slate-400 block">Số tiền cần thu (COD):</span>
                        <span class="text-xl font-black text-emerald-400">
                            <?= ($order['payment_status'] === 'paid') ? '0đ (ĐÃ THANH TOÁN ONLINE)' : number_format($order['final_amount'], 0, ',', '.') . 'đ' ?>
                        </span>
                    </div>
                </div>

                <!-- Thông Tin Người Nhận & Vận Chuyển -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-950/60 p-5 rounded-2xl border border-slate-800/80">
                    <div class="space-y-2 text-xs">
                        <h3 class="font-bold text-white flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-rose-400"></i> Địa chỉ giao hàng:
                        </h3>
                        <p class="text-slate-200 font-semibold"><?= htmlspecialchars($order['customer_name']) ?> - <span class="text-cyan-400"><?= htmlspecialchars($order['customer_phone']) ?></span></p>
                        <p class="text-slate-300"><?= htmlspecialchars($order['customer_address']) ?></p>
                        <?php if (!empty($order['notes'])): ?>
                            <p class="text-amber-300/90 bg-amber-950/30 p-2 rounded-lg border border-amber-800/30 text-[11px]">
                                <i class="fa-solid fa-note-sticky mr-1"></i> Ghi chú đơn: <?= nl2br(htmlspecialchars($order['notes'])) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="space-y-2 text-xs border-t md:border-t-0 md:border-l border-slate-800 md:pl-6 pt-4 md:pt-0">
                        <h3 class="font-bold text-white flex items-center gap-2">
                            <i class="fa-solid fa-truck text-indigo-400"></i> Thông tin bên vận chuyển:
                        </h3>
                        <p class="text-slate-300">Đơn vị: <strong class="text-white"><?= htmlspecialchars($order['shipping_carrier'] ?: 'NEXVORA Express') ?></strong></p>
                        <p class="text-slate-300">Mã vận đơn: <strong class="text-cyan-300 font-mono"><?= htmlspecialchars($order['tracking_code'] ?: ('NEX-' . $order['order_code'])) ?></strong></p>
                        <p class="text-slate-300">Shipper phụ trách: <strong class="text-white"><?= htmlspecialchars($order['shipper_name'] ?: 'Chưa chỉ định') ?></strong> - <?= htmlspecialchars($order['shipper_phone'] ?: '') ?></p>
                    </div>
                </div>

                <!-- Danh sách sản phẩm -->
                <div>
                    <h3 class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-3">Kiện hàng bao gồm:</h3>
                    <div class="divide-y divide-slate-800/60">
                        <?php foreach ($order['items'] ?? [] as $it): ?>
                            <div class="py-2.5 flex items-center justify-between text-xs">
                                <div class="flex items-center gap-3">
                                    <img src="<?= htmlspecialchars($it['product_image'] ?: BASE_URL . 'public/images/logo.png') ?>" alt="" class="w-10 h-10 object-contain rounded-lg bg-slate-950 border border-slate-800 p-0.5">
                                    <div>
                                        <p class="text-white font-semibold"><?= htmlspecialchars($it['product_name']) ?></p>
                                        <p class="text-slate-400 text-[11px]">Số lượng: x<?= $it['quantity'] ?></p>
                                    </div>
                                </div>
                                <span class="font-bold text-slate-200"><?= number_format($it['price'] * $it['quantity'], 0, ',', '.') ?>đ</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Khung Thao Tác Của Người Giao Hàng (Shipper Action Box) -->
                <?php if ($order['order_status'] === 'shipping'): ?>
                    <div class="pt-6 border-t border-slate-800">
                        <h3 class="text-sm font-bold text-amber-400 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-hand-holding-box"></i> Thao Tác Của Người Giao Hàng:
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Hành động 1: Giao hàng thành công -->
                            <form action="<?= BASE_URL ?>index.php?url=order/shipper-action" method="POST" class="p-5 rounded-2xl bg-emerald-950/30 border border-emerald-500/30 space-y-3">
                                <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                <input type="hidden" name="order_code" value="<?= htmlspecialchars($order['order_code']) ?>">
                                <input type="hidden" name="shipper_action" value="delivered">
                                
                                <div class="flex items-center gap-2 text-emerald-300 font-bold text-sm">
                                    <i class="fa-solid fa-circle-check text-base"></i> Khách Đã Nhận Hàng & Thanh Toán
                                </div>
                                <p class="text-[11px] text-slate-300">
                                    Xác nhận kiện hàng đã giao tận tay khách. Nếu là đơn COD, hệ thống sẽ tự động cập nhật đã thu tiền.
                                </p>
                                <input type="text" name="shipper_note" placeholder="Ghi chú (VD: Đã giao cho bảo vệ/khách nhận trực tiếp)" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-emerald-400">
                                <button type="submit" onclick="return confirm('Xác nhận đã giao hàng thành công cho đơn này?')" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition shadow-lg shadow-emerald-600/30 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-check"></i> Xác Nhận Giao Thành Công
                                </button>
                            </form>

                            <!-- Hành động 2: Người giao không nhận / Khách không nhận hàng -> Trả hàng về kho -->
                            <form action="<?= BASE_URL ?>index.php?url=order/shipper-action" method="POST" class="p-5 rounded-2xl bg-rose-950/30 border border-rose-500/30 space-y-3">
                                <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                                <input type="hidden" name="order_code" value="<?= htmlspecialchars($order['order_code']) ?>">
                                <input type="hidden" name="shipper_action" value="returned">
                                
                                <div class="flex items-center gap-2 text-rose-300 font-bold text-sm">
                                    <i class="fa-solid fa-box-archive text-base"></i> Người Giao / Khách Không Nhận (Trả Về Kho)
                                </div>
                                <p class="text-[11px] text-slate-300">
                                    Khách không nghe máy, từ chối nhận hàng, hoặc người giao hoàn về. Hệ thống sẽ tự động hoàn tồn kho cho cửa hàng.
                                </p>
                                <select name="shipper_note" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-rose-400">
                                    <option value="Khách từ chối nhận hàng khi shipper gọi">Khách từ chối nhận hàng khi shipper gọi</option>
                                    <option value="Không liên lạc được khách hàng sau 3 lần gọi">Không liên lạc được khách hàng sau 3 lần gọi</option>
                                    <option value="Sai địa chỉ giao hàng / không tìm thấy địa chỉ">Sai địa chỉ giao hàng / không tìm thấy địa chỉ</option>
                                    <option value="Khách đổi ý muốn hủy đơn khi xem hàng">Khách đổi ý muốn hủy đơn khi xem hàng</option>
                                    <option value="Người giao hàng trả hàng về kho">Người giao hàng trả hàng về kho</option>
                                </select>
                                <button type="submit" onclick="return confirm('Xác nhận trả đơn hàng này về kho? Hàng sẽ được tự động hoàn lại vào kho.')" class="w-full py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs transition shadow-lg shadow-rose-600/30 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-rotate-left"></i> Trả Đơn Về Kho
                                </button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="p-4 rounded-2xl bg-slate-950/60 border border-slate-800 text-center text-xs text-slate-400">
                        <i class="fa-solid fa-lock text-cyan-400 mr-1.5"></i>
                        Đơn hàng hiện ở trạng thái <strong><?= htmlspecialchars($order['order_status']) ?></strong>. Chỉ đơn đang ở trạng thái <strong>Đang giao hàng (shipping)</strong> mới có các nút xử lý của Shipper.
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Danh Sách Các Đơn Đang Giao Cần Shipper Tiếp Nhận -->
        <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-cyan-400"></i> Danh Sách Đơn Hàng Đang Giao (Cần Shipper Xử Lý)
                </h2>
                <span class="px-2.5 py-1 rounded-full bg-indigo-950 text-indigo-300 text-xs font-bold border border-indigo-800/60">
                    <?= count($shippingOrders ?? []) ?> đơn đang giao
                </span>
            </div>

            <?php if (empty($shippingOrders)): ?>
                <div class="py-12 text-center text-slate-500 text-xs">
                    <i class="fa-solid fa-box-open text-3xl mb-2 text-slate-600 block"></i>
                    Hiện không có đơn hàng nào đang trong quá trình giao vận.
                </div>
            <?php else: ?>
                <div class="divide-y divide-slate-800/80 overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-300">
                        <thead>
                            <tr class="text-slate-400 border-b border-slate-800">
                                <th class="py-3 px-3">Mã Đơn</th>
                                <th class="py-3 px-3">Khách Hàng</th>
                                <th class="py-3 px-3">Địa Chỉ Giao</th>
                                <th class="py-3 px-3">Đơn Vị VC</th>
                                <th class="py-3 px-3">Tiền Thu</th>
                                <th class="py-3 px-3 text-right">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/50">
                            <?php foreach ($shippingOrders as $so): ?>
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="py-3 px-3 font-mono font-bold text-cyan-400">
                                        #<?= htmlspecialchars($so['order_code']) ?>
                                    </td>
                                    <td class="py-3 px-3">
                                        <p class="font-semibold text-white"><?= htmlspecialchars($so['customer_name']) ?></p>
                                        <p class="text-[11px] text-slate-400"><?= htmlspecialchars($so['customer_phone']) ?></p>
                                    </td>
                                    <td class="py-3 px-3 max-w-xs truncate text-[11px] text-slate-300" title="<?= htmlspecialchars($so['customer_address']) ?>">
                                        <?= htmlspecialchars($so['customer_address']) ?>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] bg-indigo-950 text-indigo-300 border border-indigo-800/50">
                                            <?= htmlspecialchars($so['shipping_carrier'] ?: 'NEXVORA Express') ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 font-bold text-emerald-400">
                                        <?= ($so['payment_status'] === 'paid') ? '0đ (Đã TT)' : number_format($so['final_amount'], 0, ',', '.') . 'đ' ?>
                                    </td>
                                    <td class="py-3 px-3 text-right whitespace-nowrap">
                                        <a href="<?= BASE_URL ?>index.php?url=order/shipper&code=<?= urlencode($so['order_code']) ?>" class="px-3 py-1.5 rounded-xl bg-cyan-600/30 hover:bg-cyan-600 text-cyan-300 hover:text-white border border-cyan-500/40 text-xs font-bold transition">
                                            Xử lý giao <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
