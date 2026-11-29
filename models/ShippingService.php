<?php
/**
 * ShippingService - Tính toán cước phí vận chuyển từ Tổng kho Thanh Hóa theo khoảng cách địa lý 63 tỉnh thành Việt Nam
 * Đơn vị vận chuyển đối tác chính: J&T Express
 */
class ShippingService {
    // Thông tin kho hàng xuất phát
    public const STORE_LOCATION = 'Tổng kho NEXVORA - TP. Thanh Hóa';
    public const CARRIER_NAME = 'J&T Express';

    // 5 Mức cước phí theo khoảng cách địa lý từ Thanh Hóa
    public const FEE_TIER_1 = 20000; // Khu vực 1: Nội tỉnh Thanh Hóa & Tỉnh giáp ranh (Ninh Bình, Nghệ An, Nam Định, Hà Nam, Hòa Bình)
    public const FEE_TIER_2 = 28000; // Khu vực 2: Hà Nội & Đồng bằng Bắc Bộ / Bắc Trung Bộ lân cận
    public const FEE_TIER_3 = 35000; // Khu vực 3: Trung Bộ & Miền núi phía Bắc
    public const FEE_TIER_4 = 42000; // Khu vực 4: Nam Trung Bộ, Tây Nguyên, TP. Hồ Chí Minh & Đông Nam Bộ
    public const FEE_TIER_5 = 48000; // Khu vực 5: Đồng bằng Sông Cửu Long (Tây Nam Bộ - Xa nhất từ Thanh Hóa)

    // Danh sách đầy đủ 63 tỉnh thành mới nhất Việt Nam phân theo khoảng cách địa lý tính từ Thanh Hóa
    private static array $provinces = [
        // =========================================================================
        // KHU VỰC 1: NỘI TỈNH THANH HÓA & CÁC TỈNH GIÁP RANH TRỰC TIẾP (GẦN NHẤT)
        // =========================================================================
        'Thanh Hóa' => ['tier' => 1, 'region' => 'Nội tỉnh Thanh Hóa (Kho xuất phát)', 'delivery' => 'Trong ngày - 24h', 'carrier' => 'J&T Express Hỏa Tốc'],
        'Ninh Bình' => ['tier' => 1, 'region' => 'Giáp ranh Thanh Hóa', 'delivery' => '1 ngày (24h)', 'carrier' => 'J&T Express Hỏa Tốc'],
        'Nghệ An' => ['tier' => 1, 'region' => 'Giáp ranh Thanh Hóa', 'delivery' => '1 ngày (24h)', 'carrier' => 'J&T Express Hỏa Tốc'],
        'Nam Định' => ['tier' => 1, 'region' => 'Giáp ranh Thanh Hóa', 'delivery' => '1 ngày (24h)', 'carrier' => 'J&T Express Hỏa Tốc'],
        'Hà Nam' => ['tier' => 1, 'region' => 'Lân cận Thanh Hóa', 'delivery' => '1 ngày (24h)', 'carrier' => 'J&T Express Hỏa Tốc'],
        'Hòa Bình' => ['tier' => 1, 'region' => 'Giáp ranh Thanh Hóa', 'delivery' => '1 ngày (24h)', 'carrier' => 'J&T Express Hỏa Tốc'],

        // =========================================================================
        // KHU VỰC 2: HÀ NỘI & ĐỒNG BẰNG BẮC BỘ / BẮC TRUNG BỘ LÂN CẬN (~150 - 300km)
        // =========================================================================
        'Hà Nội' => ['tier' => 2, 'region' => 'Thủ đô Hà Nội & Vùng lân cận', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],
        'Hải Phòng' => ['tier' => 2, 'region' => 'Đồng bằng Bắc Bộ', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],
        'Hà Tĩnh' => ['tier' => 2, 'region' => 'Bắc Trung Bộ lân cận', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],
        'Hưng Yên' => ['tier' => 2, 'region' => 'Đồng bằng Bắc Bộ', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],
        'Hải Dương' => ['tier' => 2, 'region' => 'Đồng bằng Bắc Bộ', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],
        'Thái Bình' => ['tier' => 2, 'region' => 'Đồng bằng Bắc Bộ', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],
        'Bắc Ninh' => ['tier' => 2, 'region' => 'Đồng bằng Bắc Bộ', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],
        'Bắc Giang' => ['tier' => 2, 'region' => 'Đồng bằng Bắc Bộ', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],
        'Vĩnh Phúc' => ['tier' => 2, 'region' => 'Đồng bằng Bắc Bộ', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],
        'Phú Thọ' => ['tier' => 2, 'region' => 'Trung du Bắc Bộ', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],
        'Thái Nguyên' => ['tier' => 2, 'region' => 'Trung du Bắc Bộ', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],
        'Quảng Bình' => ['tier' => 2, 'region' => 'Bắc Trung Bộ', 'delivery' => '1 - 2 ngày', 'carrier' => 'J&T Express Fast'],

        // =========================================================================
        // KHU VỰC 3: TRUNG BỘ & VÙNG NÚI PHÍA BẮC (~300 - 650km)
        // =========================================================================
        'Quảng Trị' => ['tier' => 3, 'region' => 'Miền Trung', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Thừa Thiên Huế' => ['tier' => 3, 'region' => 'Miền Trung', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Đà Nẵng' => ['tier' => 3, 'region' => 'Miền Trung trọng điểm', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Quảng Nam' => ['tier' => 3, 'region' => 'Miền Trung', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Quảng Ngãi' => ['tier' => 3, 'region' => 'Miền Trung', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Bình Định' => ['tier' => 3, 'region' => 'Nam Trung Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Phú Yên' => ['tier' => 3, 'region' => 'Nam Trung Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Quảng Ninh' => ['tier' => 3, 'region' => 'Đông Bắc Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Lạng Sơn' => ['tier' => 3, 'region' => 'Đông Bắc Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Tuyên Quang' => ['tier' => 3, 'region' => 'Miền núi phía Bắc', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Yên Bái' => ['tier' => 3, 'region' => 'Miền núi phía Bắc', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Lào Cai' => ['tier' => 3, 'region' => 'Tây Bắc Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Sơn La' => ['tier' => 3, 'region' => 'Tây Bắc Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Điện Biên' => ['tier' => 3, 'region' => 'Tây Bắc Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Lai Châu' => ['tier' => 3, 'region' => 'Tây Bắc Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Hà Giang' => ['tier' => 3, 'region' => 'Cực Bắc', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Cao Bằng' => ['tier' => 3, 'region' => 'Đông Bắc Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],
        'Bắc Kạn' => ['tier' => 3, 'region' => 'Đông Bắc Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Standard'],

        // =========================================================================
        // KHU VỰC 4: NAM TRUNG BỘ, TÂY NGUYÊN & TP. HỒ CHÍ MINH / ĐÔNG NAM BỘ (~650 - 1.200km)
        // =========================================================================
        'TP. Hồ Chí Minh' => ['tier' => 4, 'region' => 'Đông Nam Bộ trọng điểm', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Bình Dương' => ['tier' => 4, 'region' => 'Đông Nam Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Đồng Nai' => ['tier' => 4, 'region' => 'Đông Nam Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Bà Rịa - Vũng Tàu' => ['tier' => 4, 'region' => 'Đông Nam Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Tây Ninh' => ['tier' => 4, 'region' => 'Đông Nam Bộ', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Bình Phước' => ['tier' => 4, 'region' => 'Đông Nam Bộ', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Khánh Hòa' => ['tier' => 4, 'region' => 'Nam Trung Bộ', 'delivery' => '2 - 3 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Ninh Thuận' => ['tier' => 4, 'region' => 'Nam Trung Bộ', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Bình Thuận' => ['tier' => 4, 'region' => 'Nam Trung Bộ', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Kon Tum' => ['tier' => 4, 'region' => 'Tây Nguyên', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Gia Lai' => ['tier' => 4, 'region' => 'Tây Nguyên', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Đắk Lắk' => ['tier' => 4, 'region' => 'Tây Nguyên', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Đắk Nông' => ['tier' => 4, 'region' => 'Tây Nguyên', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Liên Miền'],
        'Lâm Đồng' => ['tier' => 4, 'region' => 'Tây Nguyên', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Liên Miền'],

        // =========================================================================
        // KHU VỰC 5: TÂY NAM BỘ / ĐỒNG BẰNG SÔNG CỬU LONG (XA NHẤT TÍNH TỪ THANH HÓA > 1.200km)
        // =========================================================================
        'Long An' => ['tier' => 5, 'region' => 'Tây Nam Bộ', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'Tiền Giang' => ['tier' => 5, 'region' => 'Tây Nam Bộ', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'Bến Tre' => ['tier' => 5, 'region' => 'Tây Nam Bộ', 'delivery' => '3 - 5 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'Trà Vinh' => ['tier' => 5, 'region' => 'Tây Nam Bộ', 'delivery' => '3 - 5 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'Vĩnh Long' => ['tier' => 5, 'region' => 'Tây Nam Bộ', 'delivery' => '3 - 5 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'Đồng Tháp' => ['tier' => 5, 'region' => 'Tây Nam Bộ', 'delivery' => '3 - 5 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'Cần Thơ' => ['tier' => 5, 'region' => 'Tây Nam Bộ trọng điểm', 'delivery' => '3 - 4 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'Hậu Giang' => ['tier' => 5, 'region' => 'Tây Nam Bộ', 'delivery' => '3 - 5 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'Sóc Trăng' => ['tier' => 5, 'region' => 'Tây Nam Bộ', 'delivery' => '3 - 5 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'Bạc Liêu' => ['tier' => 5, 'region' => 'Tây Nam Bộ', 'delivery' => '3 - 5 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'Cà Mau' => ['tier' => 5, 'region' => 'Cực Nam Tổ Quốc (Xa nhất)', 'delivery' => '4 - 5 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'An Giang' => ['tier' => 5, 'region' => 'Tây Nam Bộ', 'delivery' => '3 - 5 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
        'Kiên Giang' => ['tier' => 5, 'region' => 'Tây Nam Bộ / Hải đảo', 'delivery' => '4 - 5 ngày', 'carrier' => 'J&T Express Tiết Kiệm'],
    ];

    /**
     * Lấy toàn bộ danh sách 63 tỉnh thành và phân vùng khoảng cách
     */
    public static function getProvinces(): array {
        return self::$provinces;
    }

    /**
     * Tính cước phí vận chuyển từ kho Thanh Hóa theo Tỉnh / Thành phố
     */
    public static function calculateFee(?string $province, float $subtotal = 0): array {
        $cleanProvince = trim((string)$province);
        
        // Mặc định nếu chưa chọn tỉnh thành: mặc định Thanh Hóa (nội tỉnh)
        if (empty($cleanProvince) || !isset(self::$provinces[$cleanProvince])) {
            $cleanProvince = 'Thanh Hóa';
        }

        $info = self::$provinces[$cleanProvince];
        $tier = (int)$info['tier'];

        $fee = match ($tier) {
            1 => self::FEE_TIER_1, // 20.000đ - Nội tỉnh & Giáp ranh
            2 => self::FEE_TIER_2, // 28.000đ - Hà Nội & Đồng bằng Bắc Bộ
            3 => self::FEE_TIER_3, // 35.000đ - Trung Bộ & Miền núi phía Bắc
            4 => self::FEE_TIER_4, // 42.000đ - Nam Trung Bộ, Tây Nguyên, TP.HCM
            5 => self::FEE_TIER_5, // 48.000đ - ĐBSCL / Cực Nam
            default => self::FEE_TIER_2
        };

        return [
            'store_location' => self::STORE_LOCATION,
            'province' => $cleanProvince,
            'tier' => $tier,
            'fee' => $fee,
            'fee_formatted' => number_format($fee, 0, ',', '.') . 'đ',
            'carrier' => $info['carrier'] ?? 'J&T Express Fast',
            'delivery_time' => $info['delivery'] ?? '1 - 2 ngày',
            'region_name' => $info['region'] ?? 'Toàn quốc'
        ];
    }
}
