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
     * Chuẩn hóa và chuyển tiếng Việt có dấu thành không dấu để nhận diện địa chỉ
     */
    public static function removeVietnameseTones(string $str): string {
        $str = mb_strtolower($str, 'UTF-8');
        $unicode = [
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ',
        ];
        foreach ($unicode as $nonAccent => $accent) {
            $str = preg_replace("/($accent)/u", $nonAccent, $str);
        }
        return trim((string)$str);
    }

    /**
     * Tự động nhận diện Tỉnh / Thành phố từ chuỗi địa chỉ giao hàng khách hàng nhập
     */
    public static function detectProvinceFromAddress(?string $address, ?string $fallback = 'Thanh Hóa'): string {
        $cleanAddress = trim((string)$address);
        if ($cleanAddress === '') {
            return $fallback ?? 'Thanh Hóa';
        }

        // Nếu chuỗi truyền vào chính là tên một tỉnh trong danh sách
        if (isset(self::$provinces[$cleanAddress])) {
            return $cleanAddress;
        }

        $rawLower = mb_strtolower($cleanAddress, 'UTF-8');
        $cleanLower = self::removeVietnameseTones($rawLower);

        // Từ điển nhận diện địa danh: Tên tỉnh viết tắt, tên quận/huyện, thị xã, thành phố trực thuộc
        $aliases = [
            'TP. Hồ Chí Minh' => [
                'hồ chí minh', 'ho chi minh', 'hcmc', 'tphcm', 'tp.hcm', 'tp hcm', 'tp. hồ chí minh', 'tp ho chi minh',
                'sài gòn', 'sai gon', 'thủ đức', 'thu duc',
                'quận 1', 'quận 2', 'quận 3', 'quận 4', 'quận 5', 'quận 6', 'quận 7', 'quận 8', 'quận 9', 'quận 10', 'quận 11', 'quận 12',
                'q.1', 'q.2', 'q.3', 'q.4', 'q.5', 'q.6', 'q.7', 'q.8', 'q.9', 'q.10', 'q.11', 'q.12',
                'q1', 'q2', 'q3', 'q4', 'q5', 'q6', 'q7', 'q8', 'q9', 'q10', 'q11', 'q12',
                'bình thạnh', 'binh thanh', 'gò vấp', 'go vap', 'tân bình', 'tan binh', 'tân phú', 'tan phu',
                'phú nhuận', 'phu nhuan', 'bình tân', 'binh tan', 'củ chi', 'cu chi', 'hóc môn', 'hoc mon',
                'bình chánh', 'binh chanh', 'nhà bè', 'nha be', 'cần giờ', 'can gio'
            ],
            'Hà Nội' => [
                'hà nội', 'ha noi', 'hanoi', 'thủ đô hà nội', 'thu do ha noi', 'hoàn kiếm', 'hoan kiem',
                'ba đình', 'ba dinh', 'tây hồ', 'tay ho', 'long biên', 'long bien', 'cầu giấy', 'cau giay',
                'đống đa', 'dong da', 'hai bà trưng', 'hai ba trung', 'hoàng mai', 'hoang mai', 'thanh xuân', 'thanh xuan',
                'sóc sơn', 'soc son', 'đông anh', 'dong anh', 'gia lâm', 'gia lam', 'nam từ liêm', 'nam tu liem',
                'bắc từ liêm', 'bac tu liem', 'thanh trì', 'thanh tri', 'mê linh', 'me linh', 'hà đông', 'ha dong',
                'sơn tây', 'son tay', 'ba vì', 'ba vi', 'phúc thọ', 'phuc tho', 'đan phượng', 'dan phuong',
                'hoài đức', 'hoai duc', 'quốc oai', 'quoc oai', 'thạch thất', 'thach that',
                'chương mỹ', 'chuong my', 'thanh oai', 'thường tín', 'thuong tin', 'phú xuyên', 'phu xuyen',
                'ứng hòa', 'ung hoa', 'mỹ đức', 'my duc'
            ],
            'Thanh Hóa' => [
                'thanh hóa', 'thanh hoa', 'tp thanh hóa', 'tp thanh hoa', 'sầm sơn', 'sam son', 'bỉm sơn', 'bim son',
                'nghi sơn', 'nghi son', 'hoằng hóa', 'hoang hoa', 'quảng xương', 'quang xuong', 'tĩnh gia', 'tinh gia',
                'hà trung', 'ha trung', 'hậu lộc', 'hau loc', 'nga sơn', 'nga son', 'nông cống', 'nong cong',
                'triệu sơn', 'trieu son', 'thiệu hóa', 'thieu hoa', 'yên định', 'yen dinh', 'vĩnh lộc', 'vinh loc',
                'thọ xuân', 'tho xuan', 'thường xuân', 'thuong xuan', 'như xuân', 'nhu xuan', 'như thanh', 'nhu thanh',
                'ngọc lặc', 'ngoc lac', 'cẩm thủy', 'cam thuy', 'thạch thành', 'thach thanh', 'bá thước', 'ba thuoc',
                'lang chánh', 'lang chanh', 'quan hóa', 'quan hoa', 'quan sơn', 'quan son', 'mường lát', 'muong lat'
            ],
            'Đà Nẵng' => [
                'đà nẵng', 'da nang', 'danang', 'hải châu', 'hai chau', 'thanh khê', 'thanh khe', 'sơn trà', 'son tra',
                'ngũ hành sơn', 'ngu hanh son', 'liên chiểu', 'lien chieu', 'cẩm lệ', 'cam le', 'hòa vang', 'hoa vang', 'hoàng sa'
            ],
            'Hải Phòng' => [
                'hải phòng', 'hai phong', 'hồng bàng', 'ngô quyền', 'lê chân', 'hải an', 'kiến an', 'đồ sơn', 'dương kinh', 'thủy nguyên', 'an dương', 'an lão'
            ],
            'Cần Thơ' => [
                'cần thơ', 'can tho', 'ninh kiều', 'ninh kieu', 'bình thủy', 'binh thuy', 'cái răng', 'cai rang', 'ô môn', 'o mon', 'thốt nốt'
            ],
            'Thừa Thiên Huế' => [
                'thừa thiên huế', 'thua thien hue', 'tt-huế', 'tt huế', 'tt hue', 'tth', 'tp huế', 'tp hue', 'tp. huế', 'xứ huế', 'thành phố huế', 'hương thủy', 'hương trà'
            ],
            'Bà Rịa - Vũng Tàu' => [
                'bà rịa - vũng tàu', 'ba ria - vung tau', 'bà rịa vũng tàu', 'ba ria vung tau', 'vũng tàu', 'vung tau', 'bà rịa', 'ba ria', 'brvt', 'br-vt', 'côn đảo', 'con dao', 'phú mỹ', 'phu my'
            ],
            'Lâm Đồng' => [
                'lâm đồng', 'lam dong', 'đà lạt', 'da lat', 'bảo lộc', 'bao loc', 'đức trọng', 'duc trong'
            ],
            'Khánh Hòa' => [
                'khánh hòa', 'khanh hoa', 'nha trang', 'cam ranh', 'ninh hòa', 'vạn ninh'
            ],
            'Quảng Ninh' => [
                'quảng ninh', 'quang ninh', 'hạ long', 'ha long', 'cẩm phả', 'cam pha', 'móng cái', 'mong cai', 'uông bí', 'uong bi'
            ],
            'Kiên Giang' => [
                'kiên giang', 'kien giang', 'phú quốc', 'phu quoc', 'rạch giá', 'rach gia', 'hà tiên', 'ha tien'
            ],
            'Đồng Nai' => [
                'đồng nai', 'dong nai', 'biên hòa', 'bien hoa', 'long thành', 'long thanh', 'nhơn trạch', 'trảng bom'
            ],
            'Bình Dương' => [
                'bình dương', 'binh duong', 'thủ dầu một', 'thu dau mot', 'dĩ an', 'di an', 'thuận an', 'thuan an', 'bến cát', 'tân uyên'
            ],
            'Đắk Lắk' => [
                'đắk lắk', 'dak lak', 'daklak', 'đắc lắc', 'dac lac', 'đắc lắk', 'buôn ma thuột', 'buon ma thuot', 'bmt', 'buôn đôn'
            ],
            'Đắk Nông' => [
                'đắk nông', 'dak nong', 'daknong', 'đắc nông', 'dac nong', 'gia nghĩa'
            ],
            'Nghệ An' => [
                'nghệ an', 'nghe an', 'tp vinh', 'tp. vinh', 'cửa lò', 'cua lo', 'hoàng mai', 'thái hòa', 'diễn châu', 'quỳnh lưu'
            ],
            'Bình Định' => [
                'bình định', 'binh dinh', 'quy nhơn', 'quy nhon', 'an nhơn', 'hoài nhơn'
            ],
            'Bình Thuận' => [
                'bình thuận', 'binh thuan', 'phan thiết', 'phan thiet', 'la gi'
            ],
            'Ninh Thuận' => [
                'ninh thuận', 'ninh thuan', 'phan rang', 'tháp chàm'
            ],
            'Phú Yên' => [
                'phú yên', 'phu yen', 'tuy hòa', 'tuy hoa', 'sông cầu'
            ],
            'Quảng Nam' => [
                'quảng nam', 'quang nam', 'hội an', 'hoi an', 'tam kỳ', 'tam ky', 'điện bàn'
            ],
            'Quảng Bình' => [
                'quảng bình', 'quang binh', 'đồng hới', 'dong hoi', 'ba đồn'
            ],
            'Quảng Trị' => [
                'quảng trị', 'quang tri', 'đông hà', 'dong ha'
            ],
            'Hà Tĩnh' => [
                'hà tĩnh', 'ha tinh', 'hồng lĩnh', 'kỳ anh'
            ],
            'Ninh Bình' => [
                'ninh bình', 'ninh binh', 'tam điệp', 'tam diep', 'hoa lư', 'gia viễn', 'nho quan', 'yên khánh'
            ],
            'Nam Định' => [
                'nam định', 'nam dinh', 'giao thủy', 'hải hậu', 'nghĩa hưng', 'ý yên'
            ],
            'Hà Nam' => [
                'hà nam', 'ha nam', 'phủ lý', 'phu ly', 'duy tiên', 'kim bảng'
            ],
            'Hòa Bình' => [
                'hòa bình', 'hoa binh', 'lương sơn', 'mai châu'
            ],
            'Phú Thọ' => [
                'phú thọ', 'phu tho', 'việt trì', 'viet tri'
            ],
            'Vĩnh Phúc' => [
                'vĩnh phúc', 'vinh phuc', 'vĩnh yên', 'vinh yen', 'phúc yên'
            ],
            'Bắc Ninh' => [
                'bắc ninh', 'bac ninh', 'từ sơn', 'tu son', 'thuận thành', 'quế võ', 'yên phong'
            ],
            'Bắc Giang' => [
                'bắc giang', 'bac giang', 'việt yên', 'hiệp hòa', 'lục ngạn'
            ],
            'Hải Dương' => [
                'hải dương', 'hai duong', 'chí linh', 'kinh môn'
            ],
            'Hưng Yên' => [
                'hưng yên', 'hung yen', 'mỹ hào', 'văn giang', 'ecopark', 'khoái châu'
            ],
            'Thái Bình' => [
                'thái bình', 'thai binh', 'tiền hải', 'vũ thư', 'quỳnh phụ'
            ],
            'Thái Nguyên' => [
                'thái nguyên', 'thai nguyen', 'sông công', 'phổ yên'
            ],
            'Lào Cai' => [
                'lào cai', 'lao cai', 'sa pa', 'sapa', 'bắc hà'
            ],
            'Sơn La' => [
                'sơn la', 'son la', 'mộc châu', 'moc chau'
            ],
            'Lạng Sơn' => [
                'lạng sơn', 'lang son', 'đồng đăng'
            ],
            'Gia Lai' => [
                'gia lai', 'pleiku', 'an khê', 'ayun pa'
            ],
            'Kon Tum' => [
                'kon tum', 'măng đen', 'mang den'
            ],
            'Tiền Giang' => [
                'tiền giang', 'tien giang', 'mỹ tho', 'my tho', 'gò công'
            ],
            'Long An' => [
                'long an', 'tân an', 'bến lức', 'đức hòa', 'cần giuộc'
            ],
            'Bến Tre' => [
                'bến tre', 'ben tre', 'ba tri', 'châu thành'
            ],
            'Cà Mau' => [
                'cà mau', 'ca mau', 'năm căn', 'nam can', 'đầm dơi'
            ],
            'An Giang' => [
                'an giang', 'long xuyên', 'châu đốc', 'tân châu'
            ],
            'Sóc Trăng' => [
                'sóc trăng', 'soc trang', 'ngã năm', 'vĩnh châu'
            ],
            'Bạc Liêu' => [
                'bạc liêu', 'bac lieu', 'giá rai'
            ],
            'Trà Vinh' => [
                'trà vinh', 'tra vinh', 'duyên hải'
            ],
            'Vĩnh Long' => [
                'vĩnh long', 'vinh long', 'bình minh'
            ],
            'Hậu Giang' => [
                'hậu giang', 'hau giang', 'vị thanh', 'ngã bảy'
            ],
            'Đồng Tháp' => [
                'đồng tháp', 'dong thap', 'cao lãnh', 'sa đéc', 'hồng ngự'
            ],
            'Tây Ninh' => [
                'tây ninh', 'tay ninh', 'trảng bàng', 'hòa thành'
            ],
            'Bình Phước' => [
                'bình phước', 'binh phuoc', 'đồng xoài', 'chơn thành', 'phước long', 'bình long'
            ],
            'Tuyên Quang' => ['tuyên quang', 'tuyen quang'],
            'Yên Bái' => ['yên bái', 'yen bai', 'nghĩa lộ'],
            'Điện Biên' => ['điện biên', 'dien bien', 'điện biên phủ', 'dien bien phu'],
            'Lai Châu' => ['lai châu', 'lai chau'],
            'Hà Giang' => ['hà giang', 'ha giang', 'đồng văn', 'mèo vạc'],
            'Cao Bằng' => ['cao bằng', 'cao bang', 'trùng khánh'],
            'Bắc Kạn' => ['bắc kạn', 'bac kan', 'bắc cạn', 'bac can'],
        ];

        $scoredMatches = [];

        foreach ($aliases as $provinceName => $keywords) {
            foreach ($keywords as $kw) {
                $cleanKw = self::removeVietnameseTones($kw);
                $len = mb_strlen($cleanKw, 'UTF-8');
                
                $pattern = '/(?:\b|[,\s\.\-\/]|^)' . preg_quote($cleanKw, '/') . '(?:\b|[,\s\.\-\/]|$)/u';
                if (preg_match($pattern, $cleanLower)) {
                    $scoredMatches[$provinceName] = max($scoredMatches[$provinceName] ?? 0, $len * 2);
                } elseif (str_contains($cleanLower, $cleanKw)) {
                    $scoredMatches[$provinceName] = max($scoredMatches[$provinceName] ?? 0, $len);
                }
            }
        }

        if (!empty($scoredMatches)) {
            arsort($scoredMatches);
            return (string)array_key_first($scoredMatches);
        }

        // Quét trực tiếp 63 tỉnh thành chuẩn
        foreach (self::$provinces as $prov => $info) {
            $cleanProv = self::removeVietnameseTones($prov);
            if (str_contains($cleanLower, $cleanProv)) {
                return $prov;
            }
        }

        return $fallback ?? 'Thanh Hóa';
    }

    /**
     * Tính cước phí vận chuyển từ kho Thanh Hóa theo Tỉnh / Thành phố hoặc Chuỗi địa chỉ nhận hàng
     */
    public static function calculateFee(?string $province, float $subtotal = 0): array {
        $cleanProvince = trim((string)$province);
        
        // Nếu chuỗi truyền vào không phải tên tỉnh chính xác, thử nhận diện từ địa chỉ
        if (empty($cleanProvince) || !isset(self::$provinces[$cleanProvince])) {
            $detected = self::detectProvinceFromAddress($cleanProvince, 'Thanh Hóa');
            $cleanProvince = $detected;
        }

        $info = self::$provinces[$cleanProvince] ?? self::$provinces['Thanh Hóa'];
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
