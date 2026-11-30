<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white flex items-center">
            <i class="fa-solid fa-shield-halved text-emerald-400 mr-3"></i> Thanh Toán Đơn Hàng An Toàn
        </h2>
        <p class="text-xs text-slate-400 mt-1">Hoàn tất thông tin nhận hàng nhanh và chọn phương thức thanh toán</p>
    </div>

    <?php if (!empty($_SESSION['checkout_error'])): ?>
        <div class="p-4 rounded-2xl bg-red-950/60 border border-red-500/40 text-red-300 text-xs flex items-center">
            <i class="fa-solid fa-triangle-exclamation text-red-400 mr-2 text-sm"></i> <?= $_SESSION['checkout_error'] ?>
        </div>
        <?php unset($_SESSION['checkout_error']); ?>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>index.php?url=checkout/process" method="POST">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Delivery Form & Payment Method Selection -->
            <div class="lg:col-span-2 space-y-6">
                <!-- 1. Customer Delivery Details -->
                <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-4">
                    <div class="border-b border-slate-800 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider flex items-center">
                            <i class="fa-solid fa-location-dot text-rose-400 mr-2"></i> 1. Thông Tin Nhận Hàng
                        </h3>
                        <?php if (!empty($currentUser)): ?>
                            <span class="inline-flex items-center gap-1.5 bg-emerald-950 text-emerald-300 border border-emerald-500/40 text-[11px] px-2.5 py-1 rounded-xl font-semibold self-start sm:self-auto">
                                <i class="fa-solid fa-circle-check text-emerald-400"></i> Đã tự động điền từ tài khoản
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($currentUser)): ?>
                        <div class="bg-cyan-950/30 border border-cyan-500/30 rounded-2xl p-3.5 text-xs text-slate-300 flex items-start gap-3">
                            <i class="fa-solid fa-wand-magic-sparkles text-cyan-400 text-sm mt-0.5 shrink-0"></i>
                            <div class="flex-1 text-[11px] leading-relaxed">
                                Đã tự động điền thông tin của <strong class="text-cyan-300"><?= htmlspecialchars($currentUser['fullname'] ?? '') ?></strong>. Bạn có thể thoải mái chỉnh sửa lại Họ tên, SĐT hoặc Địa chỉ nhận hàng bên dưới nếu muốn nhận hàng tại nơi khác!
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Họ và tên người nhận <span class="text-red-400">*</span></label>
                            <input type="text" name="customer_name" value="<?= htmlspecialchars($_POST['customer_name'] ?? ($currentUser['fullname'] ?? '')) ?>" placeholder="Ví dụ: Nguyễn Văn A" required class="w-full text-xs p-3 rounded-xl border border-slate-700 bg-slate-950 text-slate-100 focus:outline-none focus:ring-1 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Số điện thoại liên hệ <span class="text-red-400">*</span></label>
                            <input type="tel" name="customer_phone" value="<?= htmlspecialchars($_POST['customer_phone'] ?? ($currentUser['phone'] ?? '')) ?>" placeholder="Ví dụ: 0988888888" required class="w-full text-xs p-3 rounded-xl border border-slate-700 bg-slate-950 text-slate-100 focus:outline-none focus:ring-1 focus:ring-primary-500">
                        </div>
                        <div class="sm:col-span-2">
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-semibold text-slate-300">Địa chỉ Email (Nhận hóa đơn điện tử & tra cứu đơn) <span class="text-red-400">*</span></label>
                                <span id="emailValidationBadge" class="text-[11px] hidden font-semibold transition-all"></span>
                            </div>
                            <div class="relative">
                                <input type="email" id="customer_email" name="customer_email" 
                                       value="<?= htmlspecialchars($_POST['customer_email'] ?? ($currentUser['email'] ?? '')) ?>" 
                                       placeholder="email@gmail.com" 
                                       required
                                       oninput="checkEmailRealtime(this)" 
                                       class="w-full text-xs p-3 pr-10 rounded-xl border border-slate-700 bg-slate-950 text-slate-100 focus:outline-none focus:ring-1 focus:ring-primary-500 transition">
                                <span id="emailStatusIcon" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs hidden"></span>
                            </div>
                            <p id="emailHelpText" class="text-[11px] text-slate-500 mt-1">Hệ thống gửi mã tra cứu tiến trình đơn hàng và biên lai điện tử tức thì qua email này.</p>
                        </div>
                        <?php
                        $curProv = $selectedProvince ?? 'Thanh Hóa';
                        $curFee = (int)($shipping ?? 20000);
                        $curCarrier = $shippingInfo['carrier'] ?? 'J&T Express Hỏa Tốc';
                        $curDelivery = $shippingInfo['delivery_time'] ?? 'Trong ngày - 24h';
                        $initialAddress = trim((string)($_POST['customer_address'] ?? ($currentUser['address'] ?? '')));
                        ?>

                        <!-- ĐỊA CHỈ NHẬN HÀNG CHI TIẾT (TỰ ĐỘNG TÍNH PHÍ VẬN CHUYỂN THEO ĐỊA CHỈ NÀY) -->
                        <div class="sm:col-span-2 space-y-2">
                            <div class="flex items-center justify-between mb-0.5">
                                <label class="block text-xs font-semibold text-slate-300">
                                    Địa chỉ nhận hàng chi tiết <span class="text-red-400">*</span>
                                </label>
                                <span class="text-[10px] text-cyan-400 font-semibold flex items-center gap-1">
                                    <i class="fa-solid fa-wand-magic-sparkles"></i> Tính cước J&amp;T theo địa chỉ
                                </span>
                            </div>
                            <div class="relative">
                                <textarea name="customer_address" 
                                          id="customerAddressInput" 
                                          rows="2" 
                                          placeholder="Nhập số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố..." 
                                          required 
                                          oninput="onAddressInputChanged(this.value)"
                                          class="w-full text-xs p-3 rounded-xl border border-slate-700 bg-slate-950 text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 focus:border-cyan-400 transition resize-y"><?= htmlspecialchars($initialAddress) ?></textarea>
                            </div>

                            <!-- Thẻ kết quả nhận diện địa chỉ giao hàng & Cước phí trực tiếp -->
                            <div id="addressDetectionBadge" class="p-2.5 rounded-xl bg-slate-900/90 border border-cyan-500/30 text-[11px] space-y-1.5 transition-all">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-lg bg-cyan-500/20 text-cyan-400 flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-location-dot text-xs"></i>
                                        </span>
                                        <div class="text-slate-300 text-xs">
                                            <span>Điểm nhận hàng:</span> 
                                            <strong id="detectedProvinceLabel" class="text-white font-bold ml-1"><?= htmlspecialchars($curProv) ?></strong>
                                            <span id="detectedProvinceHint" class="text-slate-400 text-[10px] ml-1">
                                                <?= !empty($initialAddress) ? '(Nhận diện từ địa chỉ)' : '(Mặc định)' ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 font-mono font-bold text-xs" id="shippingBadgeFee">
                                            <?= number_format($curFee, 0, ',', '.') ?>đ
                                        </span>
                                        <button type="button" 
                                                id="manualProvinceToggleBtn"
                                                onclick="toggleManualProvinceSection()" 
                                                class="text-[11px] text-cyan-400 hover:text-cyan-300 underline font-medium cursor-pointer transition">
                                            <i class="fa-solid fa-sliders mr-1 text-[10px]"></i> Đổi tỉnh/thành thủ công
                                        </button>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-2 pt-1.5 border-t border-slate-800/80 text-[10px] text-slate-400">
                                    <div class="flex items-center gap-2">
                                        <span class="px-1.5 py-0.5 rounded bg-rose-500/20 border border-rose-500/30 text-rose-400 font-extrabold text-[9px] tracking-wide">
                                            J&amp;T
                                        </span>
                                        <span>Đơn vị: <strong id="shippingCarrierName" class="text-slate-200"><?= htmlspecialchars($shippingInfo['carrier'] ?? 'J&T Express') ?></strong> (<span id="shippingDeliveryTime" class="text-cyan-300"><?= htmlspecialchars($shippingInfo['delivery_time'] ?? '1 - 2 ngày') ?></span>)</span>
                                    </div>
                                    <div class="flex items-center gap-1 text-slate-500">
                                        <i class="fa-solid fa-warehouse text-amber-400/80 text-[9px]"></i>
                                        <span>Kho: <?= htmlspecialchars(ShippingService::STORE_LOCATION) ?></span>
                                    </div>
                                </div>
                            </div>

                            <?php if (!empty($currentUser)): ?>
                                <label class="flex items-center gap-2 cursor-pointer pt-0.5 text-[11px] text-slate-400 hover:text-slate-200 select-none">
                                    <input type="checkbox" name="save_address_to_profile" value="1" class="rounded border-slate-700 bg-slate-950 text-cyan-500 focus:ring-cyan-500">
                                    <span>Lưu địa chỉ mới này vào hồ sơ tài khoản của tôi cho các lần mua sau</span>
                                </label>
                            <?php endif; ?>
                        </div>

                        <!-- KHU VỰC CHỌN TỈNH THÀNH THỦ CÔNG (MẶC ĐỊNH ẨN, BẬT KHI CẦN ĐIỀU CHỈNH HOẶC KHÔNG TỰ NHẬN DIỆN ĐƯỢC) -->
                        <div class="sm:col-span-2 space-y-1.5 hidden transition-all duration-300" id="manualProvinceSection">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold text-slate-300">
                                    Tỉnh / Thành phố nhận hàng (Chọn thủ công)
                                </label>
                                <span class="text-[10px] text-amber-400 font-semibold flex items-center gap-1">
                                    <i class="fa-solid fa-truck-fast"></i> 63 tỉnh thành Việt Nam
                                </span>
                            </div>

                            <!-- Custom Searchable Dropdown: Có ô tìm kiếm ở DÒNG ĐẦU TIÊN khi mở list (Không có dòng khu vực) -->
                            <div class="relative" id="customProvinceDropdown">
                                <!-- Nút hiển thị tỉnh đã chọn (Click để mở danh sách) -->
                                <button type="button" 
                                        id="provinceDropdownTrigger" 
                                        onclick="toggleProvinceDropdown()" 
                                        class="w-full text-xs p-3 rounded-xl border border-slate-700 bg-slate-950 text-slate-100 flex items-center justify-between hover:border-cyan-400 focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 transition cursor-pointer select-none">
                                    <span id="provinceTriggerLabel" class="truncate font-medium text-slate-100 flex items-center gap-1.5">
                                        <i class="fa-solid fa-location-dot text-cyan-400 text-xs shrink-0"></i>
                                        <strong class="text-white"><?= htmlspecialchars($curProv) ?></strong> 
                                        <span class="text-slate-400 font-normal truncate">(<?= number_format($curFee, 0, ',', '.') ?>đ - <?= htmlspecialchars($curCarrier) ?> - <?= htmlspecialchars($curDelivery) ?>)</span>
                                    </span>
                                    <i id="provinceTriggerArrow" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200 ml-2 shrink-0"></i>
                                </button>

                                <!-- Native Select ẩn để gửi dữ liệu form POST chuẩn xác và tương thích form submit -->
                                <select name="customer_province" id="customerProvinceSelect" class="hidden" required>
                                    <?php foreach ($provinces ?? [] as $pName => $pInfo): 
                                        $tier = (int)($pInfo['tier'] ?? 1);
                                        $f = match($tier) { 1 => 20000, 2 => 28000, 3 => 35000, 4 => 42000, 5 => 48000, default => 28000 };
                                        $c = $pInfo['carrier'] ?? 'J&T Express';
                                        $d = $pInfo['delivery'] ?? '1-2 ngày';
                                        $fTxt = number_format($f, 0, ',', '.') . 'đ';
                                    ?>
                                        <option value="<?= htmlspecialchars($pName) ?>" <?= ($curProv === $pName) ? 'selected' : '' ?> data-fee="<?= $f ?>" data-carrier="<?= htmlspecialchars($c) ?>" data-delivery="<?= htmlspecialchars($d) ?>">
                                            <?= htmlspecialchars($pName) ?> (<?= $fTxt ?> - <?= htmlspecialchars($c) ?> - <?= htmlspecialchars($d) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <!-- Menu danh sách tỉnh thành thả xuống (Có ô tìm kiếm ở DÒNG ĐẦU TIÊN) -->
                                <div id="provinceDropdownMenu" 
                                     class="hidden absolute z-50 left-0 right-0 top-full mt-1.5 rounded-2xl border border-cyan-500/40 bg-slate-950 shadow-2xl overflow-hidden shadow-black/80">
                                    
                                    <!-- DÒNG ĐẦU TIÊN KHI MỞ LIST: Ô NHẬP TÊN TỈNH ĐỂ TÌM KIẾM -->
                                    <div class="p-2.5 border-b border-slate-800 bg-slate-900/90">
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                                <i class="fa-solid fa-magnifying-glass text-xs text-cyan-400"></i>
                                            </div>
                                            <input type="text" 
                                                   id="innerProvinceSearchInput" 
                                                   placeholder="Nhập tên tỉnh để tìm nhanh..." 
                                                   oninput="filterInnerProvinces(this.value)" 
                                                   onclick="event.stopPropagation();"
                                                   autocomplete="off"
                                                   class="w-full text-xs pl-8 pr-8 py-2 rounded-xl border border-slate-700 bg-slate-950 text-slate-100 placeholder-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 transition">
                                            <button type="button" 
                                                    id="innerClearProvinceSearch" 
                                                    onclick="clearInnerProvinceSearch(event)" 
                                                    class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-white transition"
                                                    title="Xóa tìm kiếm">
                                                <i class="fa-solid fa-xmark text-xs"></i>
                                            </button>
                                        </div>
                                        <div class="flex items-center justify-between text-[10px] text-slate-400 mt-1.5 px-1">
                                            <span>Chọn tỉnh nhận hàng:</span>
                                            <span id="innerProvinceCountText" class="text-cyan-400 font-semibold">63 tỉnh thành</span>
                                        </div>
                                    </div>

                                    <!-- DANH SÁCH 63 TỈNH THÀNH (ĐÃ BỎ CÁC DÒNG KHU VỰC, CHỈ ĐỂ TÊN CÁC TỈNH) -->
                                    <div id="provinceOptionsList" class="max-h-64 overflow-y-auto p-1.5 space-y-0.5 divide-y divide-slate-800/40">
                                        <?php foreach ($provinces ?? [] as $pName => $pInfo): 
                                            $isSelected = ($curProv === $pName);
                                            $tier = (int)($pInfo['tier'] ?? 1);
                                            $f = match($tier) { 1 => 20000, 2 => 28000, 3 => 35000, 4 => 42000, 5 => 48000, default => 28000 };
                                            $c = $pInfo['carrier'] ?? 'J&T Express';
                                            $d = $pInfo['delivery'] ?? '1-2 ngày';
                                            $fTxt = number_format($f, 0, ',', '.') . 'đ';
                                        ?>
                                            <div class="province-item px-3 py-2.5 rounded-xl cursor-pointer text-xs flex items-center justify-between transition hover:bg-cyan-950/60 hover:text-cyan-200 <?= $isSelected ? 'bg-cyan-500/20 text-cyan-300 font-semibold border border-cyan-500/30' : 'text-slate-300' ?>"
                                                 data-province="<?= htmlspecialchars($pName) ?>"
                                                 data-fee="<?= $f ?>"
                                                 data-fee-text="<?= $fTxt ?>"
                                                 data-carrier="<?= htmlspecialchars($c) ?>"
                                                 data-delivery="<?= htmlspecialchars($d) ?>"
                                                 onclick="selectProvinceItem('<?= htmlspecialchars($pName, ENT_QUOTES) ?>')">
                                                <div class="flex items-center gap-2 truncate">
                                                    <i class="fa-solid fa-location-dot <?= $isSelected ? 'text-cyan-400' : 'text-slate-500' ?> text-[11px] shrink-0"></i>
                                                    <span class="province-name font-semibold text-slate-100"><?= htmlspecialchars($pName) ?></span>
                                                    <span class="text-[11px] text-slate-400 font-normal truncate">(<?= $fTxt ?> - <?= htmlspecialchars($c) ?> - <?= htmlspecialchars($d) ?>)</span>
                                                </div>
                                                <i class="fa-solid fa-check text-cyan-400 text-xs check-icon <?= $isSelected ? '' : 'hidden' ?> shrink-0 ml-2"></i>
                                            </div>
                                        <?php endforeach; ?>
                                        <div id="provinceNoResult" class="hidden p-4 text-center text-xs text-amber-400">
                                            <i class="fa-solid fa-circle-exclamation mr-1"></i> Không tìm thấy tỉnh thành nào phù hợp
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Ghi chú giao hàng</label>
                            <input type="text" name="notes" value="<?= htmlspecialchars($_POST['notes'] ?? '') ?>" placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi giao 15 phút..." class="w-full text-xs p-3 rounded-xl border border-slate-700 bg-slate-950 text-slate-100 focus:outline-none focus:ring-1 focus:ring-primary-500">
                        </div>
                    </div>
                </div>

                <!-- 2. Payment Method Selector -->
                <div class="glass-card rounded-3xl p-6 sm:p-8 space-y-4">
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3 flex items-center">
                        <i class="fa-solid fa-credit-card text-cyan-400 mr-2"></i> 2. Phương Thức Thanh Toán
                    </h3>

                    <div class="space-y-3">
                        <!-- Cổng SePay Trực Tuyến -->
                        <label class="block relative p-4 rounded-2xl border border-slate-700 bg-slate-950/60 cursor-pointer hover:border-cyan-400 transition has-[:checked]:border-cyan-400 has-[:checked]:bg-cyan-950/20">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="sepay" checked class="text-cyan-400 focus:ring-cyan-400 bg-slate-900 border-slate-700">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <div class="font-bold text-xs text-white flex items-center">
                                            <i class="fa-solid fa-bolt text-amber-400 mr-2 text-sm"></i> Cổng SePay Trực Tuyến (VietQR Tự Động, Thẻ &amp; Napas 24/7)
                                        </div>
                                        <span class="text-[10px] bg-gradient-to-r from-cyan-500 to-primary-600 text-white px-2.5 py-0.5 rounded-full font-bold shadow-sm">Xác nhận tự động</span>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-1">Quét mã QR qua cổng SePay, hệ thống tự động xác nhận đơn hàng thành công ngay trong 3 giây.</p>
                                </div>
                            </div>
                            <input type="hidden" name="sepay_method" value="BANK_TRANSFER">
                        </label>

                        <!-- Thanh toán khi nhận hàng (Ship COD) -->
                        <label class="block relative p-4 rounded-2xl border border-slate-700 bg-slate-950/60 cursor-pointer hover:border-emerald-400 transition has-[:checked]:border-emerald-400 has-[:checked]:bg-emerald-950/20">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="cod" class="text-emerald-400 focus:ring-emerald-400 bg-slate-900 border-slate-700">
                                <div class="flex-1">
                                    <div class="font-bold text-xs text-white flex items-center">
                                        <i class="fa-solid fa-money-bill-wave text-emerald-400 mr-2 text-sm"></i> Thanh Toán Khi Nhận Hàng (Ship COD)
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-1">Được mở hộp cắm sạc thử / nghe thử tai nghe trước khi thanh toán cho shipper.</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right: Order Items & Submit -->
            <div class="space-y-4">
                <div class="glass-card rounded-3xl p-6 space-y-4 sticky top-28">
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3 flex items-center justify-between">
                        <span>Đơn Hàng</span>
                        <div class="flex items-center gap-2">
                            <?php if (!empty($_SESSION['is_buy_now'])): ?>
                                <span class="text-[10px] bg-amber-500/20 text-amber-300 border border-amber-500/30 px-2 py-0.5 rounded-full font-bold flex items-center gap-1">
                                    <i class="fa-solid fa-bolt text-[9px]"></i> Mua Ngay
                                </span>
                            <?php endif; ?>
                            <span class="text-xs text-slate-400"><?= count($cart) ?> món</span>
                        </div>
                    </h3>

                    <div class="space-y-3 max-h-64 overflow-y-auto pr-1">
                        <?php foreach ($cart as $item): ?>
                            <div class="flex items-center justify-between text-xs py-2 border-b border-slate-800/80">
                                <div class="flex items-center space-x-2.5">
                                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="" class="w-10 h-10 object-contain rounded-lg bg-slate-950 p-1 border border-slate-800">
                                    <div>
                                        <div class="font-bold text-slate-200 line-clamp-1 w-36"><?= htmlspecialchars($item['name']) ?></div>
                                        <div class="text-[10px] text-slate-400">
                                            <?php if (!empty($item['color'])): ?>
                                                <span class="text-cyan-300 font-medium mr-1">[<?= htmlspecialchars($item['color']) ?>]</span>
                                            <?php endif; ?>
                                            SL: <?= $item['quantity'] ?> x <?= number_format($item['price'], 0, ',', '.') ?>đ
                                        </div>
                                    </div>
                                </div>
                                <span class="font-bold text-cyan-400"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- MÃ KHUYẾN MẠI / VOUCHER (CHỌN TỪ DANH SÁCH DATABASE HOẶC NHẬP TAY) -->
                    <div class="pt-3 border-t border-slate-800 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-300 flex items-center gap-1.5">
                                <i class="fa-solid fa-ticket text-amber-400"></i> Mã Khuyến Mại
                            </span>
                            <button type="button" onclick="openCouponModal()" class="text-[11px] text-cyan-400 hover:text-cyan-300 font-semibold flex items-center gap-1 transition">
                                <i class="fa-solid fa-gift"></i> Xem tất cả (<?= count($availableCoupons ?? []) ?>)
                            </button>
                        </div>

                        <!-- 1. Dropdown chọn nhanh mã ưu đãi: TỰ ĐỘNG ÁP DỤNG NGAY KHI CHỌN -->
                        <div class="space-y-1">
                            <label class="block text-[10px] text-slate-400 font-medium">Chọn mã để tự động áp dụng ngay:</label>
                            <div class="relative">
                                <select id="quickCouponSelect" onchange="if(this.value) autoApplyCoupon(this.value);" class="w-full text-xs py-2.5 px-3 rounded-xl border border-amber-500/40 bg-slate-950 text-slate-100 font-medium focus:outline-none focus:border-amber-400 cursor-pointer">
                                    <option value="">🎁 -- Chọn mã khuyến mại (Có <?= count($availableCoupons ?? []) ?> mã) --</option>
                                    <?php if (!empty($availableCoupons)): ?>
                                        <?php foreach ($availableCoupons as $ac): 
                                            $isSelected = (!empty($appliedCoupon) && $appliedCoupon['code'] === $ac['code']);
                                            $isEligible = !empty($ac['is_eligible']);
                                            $discountTxt = ($ac['discount_type'] === 'percent') ? '-' . (int)$ac['discount_value'] . '%' : '-' . number_format($ac['discount_value'], 0, ',', '.') . 'đ';
                                        ?>
                                            <option value="<?= htmlspecialchars($ac['code']) ?>" <?= $isSelected ? 'selected' : '' ?> <?= !$isEligible ? 'disabled' : '' ?>>
                                                <?= htmlspecialchars($ac['code']) ?>: <?= $discountTxt ?> (Đơn từ <?= number_format($ac['min_order_amount'], 0, ',', '.') ?>đ) <?= !$isEligible ? ' [Chưa đủ điều kiện]' : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <!-- 2. Thẻ hiển thị mã đang áp dụng -->
                        <div id="appliedCouponBox" class="<?= empty($appliedCoupon) ? 'hidden' : '' ?> bg-gradient-to-r from-emerald-950/70 to-slate-900 border border-emerald-500/50 rounded-2xl p-2.5 flex items-center justify-between shadow-sm animate-in fade-in duration-200">
                            <div class="flex items-center space-x-2">
                                <div class="w-7 h-7 rounded-lg bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-emerald-400 shrink-0 text-xs">
                                    <i class="fa-solid fa-tags"></i>
                                </div>
                                <div>
                                    <div class="font-extrabold text-xs text-white tracking-wider font-mono flex items-center gap-1.5">
                                        <span id="appliedCouponCode"><?= htmlspecialchars($appliedCoupon['code'] ?? '') ?></span>
                                        <span class="text-[9px] text-emerald-400 bg-emerald-500/20 px-1.5 py-0.5 rounded font-bold">Đã áp dụng</span>
                                    </div>
                                    <div id="appliedCouponDiscount" class="text-[10px] text-emerald-300 font-medium">
                                        -<?= number_format($discount, 0, ',', '.') ?>đ
                                    </div>
                                </div>
                            </div>
                            <button type="button" onclick="removeCouponDirectly()" class="text-[11px] text-rose-400 hover:text-rose-300 font-bold px-2.5 py-1 rounded-lg hover:bg-rose-500/10 transition flex items-center gap-1" title="Hủy mã này">
                                <i class="fa-solid fa-xmark"></i> Hủy
                            </button>
                        </div>

                        <!-- 3. Ô nhập mã thủ công nếu khách có mã riêng -->
                        <div id="manualCouponBox" class="<?= !empty($appliedCoupon) ? 'hidden' : '' ?> flex gap-2">
                            <input type="text" id="couponCodeInput" placeholder="Hoặc nhập mã riêng..." class="flex-1 text-xs px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-slate-100 uppercase font-mono tracking-wider placeholder:normal-case placeholder:font-sans focus:outline-none focus:ring-1 focus:ring-amber-400">
                            <button type="button" onclick="autoApplyCoupon(document.getElementById('couponCodeInput').value)" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs px-3 py-2 rounded-xl transition shadow-md shadow-amber-500/20 shrink-0 flex items-center gap-1">
                                <span>Áp dụng</span>
                            </button>
                        </div>

                        <!-- Thông báo / Toast trạng thái áp dụng mã -->
                        <div id="couponStatusMessage" class="hidden text-[11px] px-3 py-2 rounded-xl flex items-center gap-2 animate-in fade-in duration-200"></div>

                        <?php if (!empty($_SESSION['coupon_message'])): ?>
                            <div class="text-[11px] text-emerald-300 bg-emerald-950/60 border border-emerald-500/40 px-3 py-1.5 rounded-xl flex items-center gap-1.5">
                                <i class="fa-solid fa-circle-check text-emerald-400"></i> <?= htmlspecialchars($_SESSION['coupon_message']) ?>
                            </div>
                            <?php unset($_SESSION['coupon_message']); ?>
                        <?php endif; ?>

                        <!-- Nút mở modal danh sách chi tiết -->
                        <button type="button" onclick="openCouponModal()" class="w-full py-2 px-3 rounded-xl border border-dashed border-amber-500/40 bg-amber-950/20 hover:bg-amber-950/40 text-amber-300 text-xs font-semibold flex items-center justify-between transition">
                            <span class="flex items-center gap-1.5">
                                <i class="fa-solid fa-ticket-simple text-amber-400"></i> Xem danh sách mã giảm giá
                            </span>
                            <span class="text-[10px] bg-amber-500/20 text-amber-300 px-1.5 py-0.5 rounded font-mono font-bold">
                                <?= count($availableCoupons ?? []) ?> mã
                            </span>
                        </button>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-slate-800 text-xs">
                        <div class="flex justify-between text-slate-400">
                            <span>Tạm tính:</span>
                            <span id="summarySubtotal" class="text-slate-200 font-bold"><?= number_format($subtotal, 0, ',', '.') ?>đ</span>
                        </div>
                        <div id="summaryDiscountRow" class="flex justify-between text-emerald-400 font-bold <?= ($discount > 0) ? '' : 'hidden' ?>">
                            <span>Giảm giá (Voucher):</span>
                            <span id="summaryDiscountValue">-<?= number_format($discount, 0, ',', '.') ?>đ</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Phí vận chuyển (<span id="summaryShippingRegion" class="text-cyan-400 font-medium"><?= htmlspecialchars($shippingInfo['region_name'] ?? 'Khu vực') ?></span>):</span>
                            <span id="summaryShippingFee" class="text-slate-200 font-bold"><?= number_format($shipping, 0, ',', '.') . 'đ' ?></span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-800 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-white">Tổng cộng:</span>
                        <span id="summaryFinalTotal" class="text-2xl font-black text-cyan-400"><?= number_format($finalTotal, 0, ',', '.') ?>đ</span>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-primary-600 via-indigo-600 to-cyan-500 hover:from-primary-500 hover:to-cyan-400 text-white font-extrabold text-xs py-4 px-6 rounded-2xl shadow-xl shadow-primary-600/30 transition transform hover:-translate-y-0.5 flex items-center justify-center">
                        <i class="fa-solid fa-lock mr-2 text-sm"></i> Xác Nhận Đặt Hàng
                    </button>
                    <p class="text-[10px] text-slate-500 text-center">Bằng cách đặt hàng, bạn đồng ý với các điều khoản mua sắm của NEXVORA.</p>

                    <div class="pt-2 text-center">
                        <?php if (!empty($_SESSION['is_buy_now'])): ?>
                            <a href="<?= BASE_URL ?>index.php?url=products" class="text-xs text-slate-400 hover:text-cyan-400 transition inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-arrow-left text-[10px]"></i> Quay lại chọn sản phẩm khác
                            </a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>index.php?url=cart" class="text-xs text-slate-400 hover:text-cyan-400 transition inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-cart-shopping text-[10px]"></i> Chỉnh sửa giỏ hàng
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- FORM DỰ PHÒNG ÁP DỤNG & HỦY MÃ (ĐỘC LẬP HOÀN TOÀN KHỎI FORM ĐẶT HÀNG) -->
<form id="standaloneCouponForm" action="<?= BASE_URL ?>index.php?url=checkout/apply-coupon" method="POST" class="hidden">
    <?= csrf_field() ?>
    <input type="hidden" name="coupon_code" id="standaloneCouponInput" value="">
</form>
<form id="standaloneRemoveCouponForm" action="<?= BASE_URL ?>index.php?url=checkout/remove-coupon" method="POST" class="hidden">
    <?= csrf_field() ?>
</form>

<!-- MODAL CHỌN MÃ KHUYẾN MẠI (DANH SÁCH TỰ ĐỘNG CẬP NHẬT TỪ DATABASE) -->
<div id="couponModal" class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-slate-900 border border-slate-800 rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl animate-in fade-in zoom-in duration-200">
        <div class="p-5 border-b border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400">
                    <i class="fa-solid fa-gift"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">Chọn Mã Khuyến Mại</h3>
                    <p class="text-[11px] text-slate-400">Nhấp chọn mã để tự động áp dụng ngay vào đơn hàng</p>
                </div>
            </div>
            <button type="button" onclick="closeCouponModal()" class="w-8 h-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <div class="p-5 max-h-[60vh] overflow-y-auto space-y-3">
            <?php if (empty($availableCoupons)): ?>
                <div class="py-8 text-center text-slate-500">
                    <i class="fa-solid fa-ticket-simple text-3xl mb-2 text-slate-600 block"></i>
                    Hiện chưa có mã khuyến mại nào khả dụng. Vui lòng quay lại sau!
                </div>
            <?php else: ?>
                <?php foreach ($availableCoupons as $c): 
                    $isApplied = (!empty($appliedCoupon) && $appliedCoupon['code'] === $c['code']);
                    $isEligible = !empty($c['is_eligible']);
                ?>
                    <div data-coupon-code="<?= htmlspecialchars($c['code']) ?>" 
                         data-eligible="<?= $isEligible ? '1' : '0' ?>"
                         onclick="<?= ($isEligible && !$isApplied) ? "autoApplyCoupon('" . htmlspecialchars($c['code']) . "')" : '' ?>"
                         class="rounded-2xl border p-4 transition relative flex flex-col sm:flex-row sm:items-center justify-between gap-3 <?= $isApplied ? 'border-emerald-500 bg-emerald-950/20' : ($isEligible ? 'border-slate-700 bg-slate-950/60 hover:border-amber-400/60 cursor-pointer' : 'border-slate-800 bg-slate-950/30 opacity-60') ?>">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/30 flex flex-col items-center justify-center text-amber-400 shrink-0 font-bold">
                                <?php if ($c['discount_type'] === 'percent'): ?>
                                    <span class="text-sm leading-none"><?= (int)$c['discount_value'] ?>%</span>
                                    <span class="text-[9px] uppercase tracking-tighter">GIẢM</span>
                                <?php else: ?>
                                    <span class="text-xs leading-none"><?= (int)($c['discount_value'] / 1000) ?>K</span>
                                    <span class="text-[9px] uppercase tracking-tighter">GIẢM</span>
                                <?php endif; ?>
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-black text-xs text-white bg-slate-800 px-2 py-0.5 rounded border border-slate-700 tracking-wider">
                                        <?= htmlspecialchars($c['code']) ?>
                                    </span>
                                    <?php if ($isApplied): ?>
                                        <span class="text-[10px] text-emerald-400 font-bold"><i class="fa-solid fa-circle-check"></i> Đang dùng</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-xs font-bold text-slate-200">
                                    <?= htmlspecialchars($c['title']) ?>
                                </div>
                                <div class="text-[11px] text-slate-400 flex flex-wrap items-center gap-x-3 gap-y-0.5">
                                    <span><i class="fa-solid fa-basket-shopping text-[10px] text-slate-500 mr-1"></i> Đơn tối thiểu: <strong class="text-slate-300"><?= number_format($c['min_order_amount'], 0, ',', '.') ?>đ</strong></span>
                                    <?php if (!empty($c['end_date'])): ?>
                                        <span><i class="fa-solid fa-clock text-[10px] text-slate-500 mr-1"></i> HSD: <?= date('d/m/Y', strtotime($c['end_date'])) ?></span>
                                    <?php endif; ?>
                                    <span><i class="fa-solid fa-fire text-[10px] text-amber-400 mr-1"></i> Còn <?= (int)$c['quantity'] ?> lượt</span>
                                </div>
                                <div class="pt-1">
                                    <span class="inline-flex items-center gap-1 text-[10px] bg-slate-900 border border-slate-700/80 text-cyan-300 px-2 py-0.5 rounded">
                                        <i class="fa-solid fa-crosshairs text-[9px]"></i> <?= htmlspecialchars($c['scope_text'] ?? 'Tất cả sản phẩm') ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="sm:shrink-0 flex items-center justify-end coupon-action-box" onclick="event.stopPropagation()">
                            <?php if ($isApplied): ?>
                                <button type="button" class="text-xs font-bold px-3 py-1.5 rounded-xl bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 cursor-default flex items-center gap-1">
                                    <i class="fa-solid fa-check"></i> Đang Áp Dụng
                                </button>
                            <?php elseif (!empty($c['already_used'])): ?>
                                <span class="text-[10px] font-bold text-rose-400 bg-rose-950/60 border border-rose-800/80 px-2.5 py-1.5 rounded-xl text-center">
                                    <i class="fa-solid fa-ban mr-1"></i> Đã Dùng (1 lần/TK)
                                </span>
                            <?php elseif ($isEligible): ?>
                                <button type="button" onclick="autoApplyCoupon('<?= htmlspecialchars($c['code']) ?>')" class="text-xs font-bold px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 transition shadow-md shadow-amber-500/20 flex items-center gap-1">
                                    <i class="fa-solid fa-check"></i> Áp Dụng
                                </button>
                            <?php else: ?>
                                <span class="text-[10px] text-slate-400 bg-slate-900 border border-slate-800 px-2.5 py-1.5 rounded-xl text-center" title="<?= htmlspecialchars($c['eligibility_message'] ?? '') ?>">
                                    Chưa đủ điều kiện
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="p-4 bg-slate-950/60 border-t border-slate-800 text-center">
            <button type="button" onclick="closeCouponModal()" class="text-xs text-slate-400 hover:text-white font-semibold">
                Đóng danh sách
            </button>
        </div>
    </div>
</div>

<script>
function openCouponModal() {
    const modal = document.getElementById('couponModal');
    if (modal) modal.classList.remove('hidden');
}
function closeCouponModal() {
    const modal = document.getElementById('couponModal');
    if (modal) modal.classList.add('hidden');
}
window.addEventListener('click', function(e) {
    const modal = document.getElementById('couponModal');
    if (e.target === modal) {
        closeCouponModal();
    }
});

function getCheckoutCsrfToken() {
    return (typeof window.getCsrfToken === 'function')
        ? window.getCsrfToken()
        : (document.querySelector('meta[name="csrf-token"]')?.content 
           || document.querySelector('input[name="_csrf_token"]')?.value 
           || '<?= csrf_token() ?>');
}

function autoApplyCoupon(code) {
    code = (code || '').trim();
    if (!code) {
        alert('Vui lòng chọn hoặc nhập mã khuyến mại!');
        return;
    }

    const msgEl = document.getElementById('couponStatusMessage');
    if (msgEl) {
        msgEl.className = 'text-[11px] px-3 py-2 rounded-xl flex items-center gap-2 bg-amber-500/10 border border-amber-500/30 text-amber-300';
        msgEl.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Đang áp dụng mã ' + escapeHtml(code) + '...</span>';
        msgEl.classList.remove('hidden');
    }

    const csrfToken = getCheckoutCsrfToken();
    const formData = new FormData();
    formData.append('coupon_code', code);
    formData.append('_csrf_token', csrfToken);

    fetch('index.php?url=checkout/apply-coupon&ajax=1', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCouponUI(data);
            if (msgEl) {
                msgEl.className = 'text-[11px] px-3 py-2 rounded-xl flex items-center gap-2 bg-emerald-950/70 border border-emerald-500/40 text-emerald-300';
                msgEl.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-400"></i> <span>' + escapeHtml(data.message) + '</span>';
                msgEl.classList.remove('hidden');
            }
            closeCouponModal();
        } else {
            if (msgEl) {
                msgEl.className = 'text-[11px] px-3 py-2 rounded-xl flex items-center gap-2 bg-rose-950/70 border border-rose-500/40 text-rose-300';
                msgEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-rose-400"></i> <span>' + escapeHtml(data.message) + '</span>';
                msgEl.classList.remove('hidden');
            }
        }
    })
    .catch(err => {
        // Fallback sang form submit độc lập (không kích hoạt validate form nhận hàng)
        const f = document.getElementById('standaloneCouponForm');
        document.getElementById('standaloneCouponInput').value = code;
        f.submit();
    });
}

function removeCouponDirectly() {
    const msgEl = document.getElementById('couponStatusMessage');
    const csrfToken = getCheckoutCsrfToken();
    const formData = new FormData();
    formData.append('_csrf_token', csrfToken);

    fetch('index.php?url=checkout/remove-coupon&ajax=1', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            resetCouponUI(data);
            if (msgEl) {
                msgEl.className = 'text-[11px] px-3 py-2 rounded-xl flex items-center gap-2 bg-slate-800 text-slate-300 border border-slate-700';
                msgEl.innerHTML = '<i class="fa-solid fa-circle-info text-cyan-400"></i> <span>' + escapeHtml(data.message) + '</span>';
                msgEl.classList.remove('hidden');
            }
        } else {
            const f = document.getElementById('standaloneRemoveCouponForm');
            f.submit();
        }
    })
    .catch(err => {
        const f = document.getElementById('standaloneRemoveCouponForm');
        f.submit();
    });
}

// Chuẩn hóa và bỏ dấu tiếng Việt để tìm kiếm không dấu hoặc có dấu
function removeVietnameseTones(str) {
    if (!str) return '';
    str = str.toLowerCase();
    str = str.replace(/à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ/g, "a");
    str = str.replace(/è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ/g, "e");
    str = str.replace(/ì|í|ị|ỉ|ĩ/g, "i");
    str = str.replace(/ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ/g, "o");
    str = str.replace(/ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ/g, "u");
    str = str.replace(/ỳ|ý|ỵ|ỷ|ỹ/g, "y");
    str = str.replace(/đ/g, "d");
    str = str.replace(/\u0300|\u0301|\u0303|\u0309|\u0323/g, "");
    str = str.replace(/\u02C6|\u0306|\u031B/g, "");
    return str.trim();
}

// Bật / tắt mở menu danh sách tỉnh thành
function toggleProvinceDropdown() {
    const menu = document.getElementById('provinceDropdownMenu');
    const arrow = document.getElementById('provinceTriggerArrow');
    const searchInput = document.getElementById('innerProvinceSearchInput');
    if (!menu) return;

    const isClosed = menu.classList.contains('hidden');
    if (isClosed) {
        menu.classList.remove('hidden');
        if (arrow) arrow.classList.add('rotate-180');
        if (searchInput) {
            setTimeout(() => {
                searchInput.focus();
                searchInput.select();
            }, 60);
        }
    } else {
        closeProvinceDropdown();
    }
}

// Đóng menu danh sách tỉnh thành
function closeProvinceDropdown() {
    const menu = document.getElementById('provinceDropdownMenu');
    const arrow = document.getElementById('provinceTriggerArrow');
    if (menu) menu.classList.add('hidden');
    if (arrow) arrow.classList.remove('rotate-180');
}

// Lọc tỉnh thành ngay trong dòng đầu tiên khi mở menu
function filterInnerProvinces(keyword) {
    const rawKw = (keyword || '').trim();
    const cleanKw = removeVietnameseTones(rawKw);
    const clearBtn = document.getElementById('innerClearProvinceSearch');
    const countEl = document.getElementById('innerProvinceCountText');
    const noResultEl = document.getElementById('provinceNoResult');
    const items = document.querySelectorAll('#provinceOptionsList .province-item');

    if (clearBtn) {
        if (rawKw.length > 0) {
            clearBtn.classList.remove('hidden');
        } else {
            clearBtn.classList.add('hidden');
        }
    }

    let matchCount = 0;
    items.forEach(item => {
        const provName = item.getAttribute('data-province') || '';
        const fullText = item.textContent || '';
        const cleanProv = removeVietnameseTones(provName);
        const cleanFull = removeVietnameseTones(fullText);

        if (cleanKw === '' || cleanProv.includes(cleanKw) || cleanFull.includes(cleanKw)) {
            item.classList.remove('hidden');
            matchCount++;
        } else {
            item.classList.add('hidden');
        }
    });

    if (countEl) {
        if (cleanKw === '') {
            countEl.textContent = '63 tỉnh thành';
        } else {
            countEl.textContent = `Tìm thấy ${matchCount} tỉnh`;
        }
    }

    if (noResultEl) {
        if (matchCount === 0) {
            noResultEl.classList.remove('hidden');
        } else {
            noResultEl.classList.add('hidden');
        }
    }
}

// Xóa ô tìm kiếm tỉnh thành
function clearInnerProvinceSearch(e) {
    if (e) e.stopPropagation();
    const input = document.getElementById('innerProvinceSearchInput');
    if (input) {
        input.value = '';
        filterInnerProvinces('');
        input.focus();
    }
}

// Chọn một tỉnh thành từ danh sách
function selectProvinceItem(provinceName) {
    const select = document.getElementById('customerProvinceSelect');
    const triggerLabel = document.getElementById('provinceTriggerLabel');
    if (select) {
        select.value = provinceName;
    }

    // Cập nhật giao diện nút trigger
    const targetItem = document.querySelector(`#provinceOptionsList .province-item[data-province="${CSS.escape(provinceName)}"]`);
    if (targetItem && triggerLabel) {
        const feeText = targetItem.getAttribute('data-fee-text') || '';
        const carrier = targetItem.getAttribute('data-carrier') || 'J&T Express';
        const delivery = targetItem.getAttribute('data-delivery') || '';

        triggerLabel.innerHTML = `
            <i class="fa-solid fa-location-dot text-cyan-400 text-xs shrink-0"></i>
            <strong class="text-white">${escapeHtml(provinceName)}</strong>
            <span class="text-slate-400 font-normal truncate">(${escapeHtml(feeText)} - ${escapeHtml(carrier)} - ${escapeHtml(delivery)})</span>
        `;
    }

    // Cập nhật trạng thái active & check icon trong list
    const allItems = document.querySelectorAll('#provinceOptionsList .province-item');
    allItems.forEach(it => {
        const p = it.getAttribute('data-province');
        const checkIcon = it.querySelector('.check-icon');
        const dotIcon = it.querySelector('.fa-location-dot');

        if (p === provinceName) {
            it.className = 'province-item px-3 py-2.5 rounded-xl cursor-pointer text-xs flex items-center justify-between transition bg-cyan-500/20 text-cyan-300 font-semibold border border-cyan-500/30';
            if (checkIcon) checkIcon.classList.remove('hidden');
            if (dotIcon) dotIcon.className = 'fa-solid fa-location-dot text-cyan-400 text-[11px] shrink-0';
        } else {
            it.className = 'province-item px-3 py-2.5 rounded-xl cursor-pointer text-xs flex items-center justify-between transition hover:bg-cyan-950/60 hover:text-cyan-200 text-slate-300';
            if (checkIcon) checkIcon.classList.add('hidden');
            if (dotIcon) dotIcon.className = 'fa-solid fa-location-dot text-slate-500 text-[11px] shrink-0';
        }
    });

    closeProvinceDropdown();

    // Gọi hàm tính lại phí ship và voucher qua AJAX
    onProvinceChanged(provinceName);
}

// Bật / tắt hiển thị phần chọn tỉnh thành thủ công
function toggleManualProvinceSection() {
    const sec = document.getElementById('manualProvinceSection');
    const btn = document.getElementById('manualProvinceToggleBtn');
    if (!sec) return;
    const isHidden = sec.classList.contains('hidden');
    if (isHidden) {
        sec.classList.remove('hidden');
        if (btn) btn.innerHTML = '<i class="fa-solid fa-chevron-up mr-1 text-[10px]"></i> Thu gọn chọn tỉnh';
    } else {
        sec.classList.add('hidden');
        if (btn) btn.innerHTML = '<i class="fa-solid fa-sliders mr-1 text-[10px]"></i> Đổi tỉnh/thành thủ công';
    }
}

// Lắng nghe sự kiện khách hàng gõ hoặc dán địa chỉ nhận hàng (Debounce 400ms)
let addressDebounceTimer = null;
function onAddressInputChanged(rawAddress) {
    clearTimeout(addressDebounceTimer);
    const badgeHint = document.getElementById('detectedProvinceHint');
    if (badgeHint) {
        badgeHint.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-cyan-400 text-[10px]"></i> <span class="text-cyan-300">Đang nhận diện...</span>';
    }

    addressDebounceTimer = setTimeout(() => {
        syncShippingUpdate(null, rawAddress);
    }, 400);
}

// Bắt sự kiện phím Enter trên ô tìm kiếm, Escape & khởi tạo tự động khi trang tải xong
document.addEventListener('DOMContentLoaded', () => {
    const innerSearch = document.getElementById('innerProvinceSearchInput');
    if (innerSearch) {
        innerSearch.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const firstVisible = document.querySelector('#provinceOptionsList .province-item:not(.hidden)');
                if (firstVisible) {
                    const prov = firstVisible.getAttribute('data-province');
                    if (prov) selectProvinceItem(prov);
                }
            } else if (e.key === 'Escape') {
                closeProvinceDropdown();
            }
        });
    }

    // Đóng dropdown khi click ra bên ngoài
    document.addEventListener('click', (e) => {
        const container = document.getElementById('customProvinceDropdown');
        if (container && !container.contains(e.target)) {
            closeProvinceDropdown();
        }
    });

    // Nếu đã có sẵn địa chỉ từ trước (ví dụ tài khoản đã lưu địa chỉ), tự động đồng bộ và tính phí
    const addrInput = document.getElementById('customerAddressInput');
    if (addrInput && addrInput.value.trim().length > 0) {
        syncShippingUpdate(null, addrInput.value.trim());
    }
});

// Cập nhật phí vận chuyển theo Địa chỉ nhận hàng hoặc Tỉnh / Thành phố
async function syncShippingUpdate(province, address) {
    try {
        const formData = new FormData();
        if (province) formData.append('province', province);
        if (address !== null && address !== undefined) formData.append('address', address);

        const res = await fetch('index.php?url=checkout/update-shipping', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        });

        const data = await res.json();
        if (data.success) {
            const detectedProv = data.province;

            // 1. Cập nhật thẻ kết quả nhận diện địa chỉ trực tiếp
            const detectedLabel = document.getElementById('detectedProvinceLabel');
            const detectedHint = document.getElementById('detectedProvinceHint');
            const badgeFeeEl = document.getElementById('shippingBadgeFee');

            if (detectedLabel) detectedLabel.textContent = detectedProv;
            if (badgeFeeEl) badgeFeeEl.textContent = data.shipping_formatted;
            if (detectedHint) {
                if (address && address.trim().length > 0) {
                    detectedHint.textContent = '(Nhận diện từ địa chỉ)';
                } else {
                    detectedHint.textContent = '(Mặc định)';
                }
            }

            // 2. Đồng bộ dropdown tỉnh thành ẩn và nút trigger hiển thị
            const select = document.getElementById('customerProvinceSelect');
            if (select) select.value = detectedProv;

            const triggerLabel = document.getElementById('provinceTriggerLabel');
            if (triggerLabel) {
                triggerLabel.innerHTML = `
                    <i class="fa-solid fa-location-dot text-cyan-400 text-xs shrink-0"></i>
                    <strong class="text-white">${escapeHtml(detectedProv)}</strong> 
                    <span class="text-slate-400 font-normal truncate">(${escapeHtml(data.shipping_formatted)} - ${escapeHtml(data.carrier)} - ${escapeHtml(data.delivery_time)})</span>
                `;
            }

            // Đồng bộ check icon trong danh sách tỉnh thành
            const allItems = document.querySelectorAll('#provinceOptionsList .province-item');
            allItems.forEach(it => {
                const p = it.getAttribute('data-province');
                const checkIcon = it.querySelector('.check-icon');
                const dotIcon = it.querySelector('.fa-location-dot');

                if (p === detectedProv) {
                    it.className = 'province-item px-3 py-2.5 rounded-xl cursor-pointer text-xs flex items-center justify-between transition bg-cyan-500/20 text-cyan-300 font-semibold border border-cyan-500/30';
                    if (checkIcon) checkIcon.classList.remove('hidden');
                    if (dotIcon) dotIcon.className = 'fa-solid fa-location-dot text-cyan-400 text-[11px] shrink-0';
                } else {
                    it.className = 'province-item px-3 py-2.5 rounded-xl cursor-pointer text-xs flex items-center justify-between transition hover:bg-cyan-950/60 hover:text-cyan-200 text-slate-300';
                    if (checkIcon) checkIcon.classList.add('hidden');
                    if (dotIcon) dotIcon.className = 'fa-solid fa-location-dot text-slate-500 text-[11px] shrink-0';
                }
            });

            // 3. Cập nhật thẻ thông tin giao hàng J&T Express
            const carrierEl = document.getElementById('shippingCarrierName');
            const deliveryEl = document.getElementById('shippingDeliveryTime');

            if (carrierEl) carrierEl.textContent = data.carrier;
            if (deliveryEl) deliveryEl.textContent = data.delivery_time;

            // 4. Cập nhật dòng tóm tắt cước phí & tổng thanh toán đơn hàng
            const feeEl = document.getElementById('summaryShippingFee');
            const regionEl = document.getElementById('summaryShippingRegion');
            const finalTotalEl = document.getElementById('summaryFinalTotal');

            if (feeEl) feeEl.textContent = data.shipping_formatted;
            if (regionEl) regionEl.textContent = data.region_name;
            if (finalTotalEl) finalTotalEl.textContent = data.final_total_formatted;

            // 5. Cập nhật lại dòng giảm giá nếu có thay đổi (freeship voucher)
            const discRow = document.getElementById('summaryDiscountRow');
            const discVal = document.getElementById('summaryDiscountValue');
            if (data.discount > 0) {
                if (discRow) discRow.classList.remove('hidden');
                if (discVal) discVal.textContent = '-' + data.discount_formatted;
            } else {
                if (discRow) discRow.classList.add('hidden');
            }

            // 6. Cập nhật lại dropdown và modal voucher
            if (data.available_coupons) {
                updateCheckoutCouponsList(data.available_coupons, data.applied_coupon);
            }
        }
    } catch (e) {
        console.error('Lỗi tính cước phí vận chuyển theo địa chỉ:', e);
    }
}

function onProvinceChanged(province) {
    syncShippingUpdate(province, null);
}

function updateCheckoutCouponsList(coupons, appliedCoupon) {
    const quickSelect = document.getElementById('quickCouponSelect');
    if (quickSelect && Array.isArray(coupons)) {
        const currentCode = appliedCoupon ? appliedCoupon.code : quickSelect.value;
        let html = `<option value="">🎁 -- Chọn mã khuyến mại (Có ${coupons.length} mã) --</option>`;
        coupons.forEach(c => {
            const isSelected = (currentCode === c.code);
            const isEligible = !!c.is_eligible;
            const discTxt = (c.discount_type === 'percent') ? '-' + parseInt(c.discount_value) + '%' : '-' + new Intl.NumberFormat('vi-VN').format(c.discount_value) + 'đ';
            const minOrderTxt = new Intl.NumberFormat('vi-VN').format(c.min_order_amount) + 'đ';
            const disabledAttr = !isEligible ? 'disabled' : '';
            const statusTxt = !isEligible ? ' [Chưa đủ điều kiện]' : '';
            html += `<option value="${escapeHtml(c.code)}" ${isSelected ? 'selected' : ''} ${disabledAttr}>${escapeHtml(c.code)}: ${discTxt} (Đơn từ ${minOrderTxt})${statusTxt}</option>`;
        });
        quickSelect.innerHTML = html;
    }
}

function updateCouponUI(data) {
    // 1. Cập nhật thẻ hiển thị mã đang áp dụng
    const box = document.getElementById('appliedCouponBox');
    const manualBox = document.getElementById('manualCouponBox');
    const codeSpan = document.getElementById('appliedCouponCode');
    const discSpan = document.getElementById('appliedCouponDiscount');
    const selectEl = document.getElementById('quickCouponSelect');

    if (box) box.classList.remove('hidden');
    if (manualBox) manualBox.classList.add('hidden');
    if (codeSpan) codeSpan.textContent = data.code;
    if (discSpan) discSpan.textContent = '-' + data.discount_formatted;
    if (selectEl) selectEl.value = data.code;

    // 2. Cập nhật dòng Giảm giá (Voucher) và Tổng thanh toán
    const discRow = document.getElementById('summaryDiscountRow');
    const discVal = document.getElementById('summaryDiscountValue');
    const finalVal = document.getElementById('summaryFinalTotal');
    const subtotalEl = document.getElementById('summarySubtotal');

    if (discRow) discRow.classList.remove('hidden');
    if (discVal) discVal.textContent = '-' + data.discount_formatted;
    if (finalVal) finalVal.textContent = data.final_total_formatted;
    if (subtotalEl && data.subtotal_formatted) subtotalEl.textContent = data.subtotal_formatted;

    // 3. Cập nhật nút trạng thái trong modal
    const modalItems = document.querySelectorAll('[data-coupon-code]');
    modalItems.forEach(item => {
        const cCode = item.getAttribute('data-coupon-code');
        const btnBox = item.querySelector('.coupon-action-box');
        if (cCode === data.code) {
            item.className = 'rounded-2xl border p-4 transition relative flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-emerald-500 bg-emerald-950/20';
            if (btnBox) {
                btnBox.innerHTML = '<button type="button" class="text-xs font-bold px-3 py-1.5 rounded-xl bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 cursor-default flex items-center gap-1"><i class="fa-solid fa-check"></i> Đang Áp Dụng</button>';
            }
        } else if (item.getAttribute('data-eligible') === '1') {
            item.className = 'rounded-2xl border p-4 transition relative flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-slate-700 bg-slate-950/60 hover:border-amber-400/60 cursor-pointer';
            if (btnBox) {
                btnBox.innerHTML = '<button type="button" onclick="autoApplyCoupon(\'' + cCode + '\')" class="text-xs font-bold px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 transition shadow-md shadow-amber-500/20 flex items-center gap-1"><i class="fa-solid fa-check"></i> Áp Dụng</button>';
            }
        }
    });
}

function resetCouponUI(data) {
    const box = document.getElementById('appliedCouponBox');
    const manualBox = document.getElementById('manualCouponBox');
    const selectEl = document.getElementById('quickCouponSelect');
    const discRow = document.getElementById('summaryDiscountRow');
    const finalVal = document.getElementById('summaryFinalTotal');

    if (box) box.classList.add('hidden');
    if (manualBox) manualBox.classList.remove('hidden');
    if (selectEl) selectEl.value = '';
    if (discRow) discRow.classList.add('hidden');
    if (finalVal) finalVal.textContent = data.final_total_formatted;
    const subtotalEl = document.getElementById('summarySubtotal');
    if (subtotalEl && data.subtotal_formatted) subtotalEl.textContent = data.subtotal_formatted;

    // Reset các nút trong modal
    const modalItems = document.querySelectorAll('[data-coupon-code]');
    modalItems.forEach(item => {
        const cCode = item.getAttribute('data-coupon-code');
        const isEligible = item.getAttribute('data-eligible') === '1';
        const btnBox = item.querySelector('.coupon-action-box');
        if (isEligible) {
            item.className = 'rounded-2xl border p-4 transition relative flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-slate-700 bg-slate-950/60 hover:border-amber-400/60 cursor-pointer';
            if (btnBox) {
                btnBox.innerHTML = '<button type="button" onclick="autoApplyCoupon(\'' + cCode + '\')" class="text-xs font-bold px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 transition shadow-md shadow-amber-500/20 flex items-center gap-1"><i class="fa-solid fa-check"></i> Áp Dụng</button>';
            }
        }
    });
}

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text ? String(text).replace(/[&<>"']/g, function(m) { return map[m]; }) : '';
}

// KIỂM TRA EMAIL REALTIME TỨC THÌ (Theo yêu cầu)
function checkEmailRealtime(input) {
    if (!input) return;
    const val = input.value.trim();
    const badge = document.getElementById('emailValidationBadge');
    const icon = document.getElementById('emailStatusIcon');
    const help = document.getElementById('emailHelpText');
    
    if (!val) {
        if (badge) badge.classList.add('hidden');
        if (icon) icon.classList.add('hidden');
        input.classList.remove('border-emerald-500', 'border-rose-500');
        input.classList.add('border-slate-700');
        if (help) help.textContent = 'Hệ thống gửi mã tra cứu tiến trình đơn hàng và biên lai điện tử tức thì qua email này.';
        return;
    }
    
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (re.test(val)) {
        if (badge) {
            badge.className = 'text-[11px] text-emerald-400 font-semibold';
            badge.innerHTML = '<i class="fa-solid fa-circle-check"></i> Email hợp lệ';
            badge.classList.remove('hidden');
        }
        if (icon) {
            icon.className = 'absolute right-3.5 top-1/2 -translate-y-1/2 text-emerald-400 text-sm';
            icon.innerHTML = '<i class="fa-solid fa-circle-check"></i>';
            icon.classList.remove('hidden');
        }
        input.classList.remove('border-slate-700', 'border-rose-500');
        input.classList.add('border-emerald-500');
        if (help) help.innerHTML = '<span class="text-emerald-400">✓ Đã xác nhận định dạng email hợp lệ. Thông tin đơn hàng sẽ gửi về hòm thư này.</span>';
    } else {
        if (badge) {
            badge.className = 'text-[11px] text-rose-400 font-semibold';
            badge.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> Email chưa đúng định dạng';
            badge.classList.remove('hidden');
        }
        if (icon) {
            icon.className = 'absolute right-3.5 top-1/2 -translate-y-1/2 text-rose-400 text-sm';
            icon.innerHTML = '<i class="fa-solid fa-circle-xmark"></i>';
            icon.classList.remove('hidden');
        }
        input.classList.remove('border-slate-700', 'border-emerald-500');
        input.classList.add('border-rose-500');
        if (help) help.innerHTML = '<span class="text-rose-400">Vui lòng nhập đúng cấu trúc email, ví dụ: tenban@gmail.com</span>';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const emInput = document.getElementById('customer_email');
    if (emInput && emInput.value) checkEmailRealtime(emInput);
});
</script>
