<?php
// Bao gồm các tệp cần thiết
include '../../Controllers/Header.php';
require_once '../../Controllers/Connections.php';
require_once '../../Controllers/Configs.php';
?>

<div class="card shadow-sm mt-4">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <!-- Hình ảnh minh họa -->
            <div class="post-image d-none d-sm-block me-3">
                <img src="../../Assets/Images/32075.png" alt="Game Image" class="img-fluid rounded">
            </div>

            <!-- Nội dung chi tiết -->
            <div class="post-detail flex-fill">
                <h5 class="fw-bold text-primary mb-3">
                    🎁 <span class="text-uppercase">Giftcode đặc biệt:</span> <span class="text-success">live50tv, denbu</span>, 
                    <span class="text-success">nro9denbu</span>, <span class="text-warning">10thanhvien</span>, 
                    <span class="text-danger">20kruby</span>, venhs
                </h5>
                <div class="post-content">
                    <ul class="list-group">
                        <?php
                        // Danh sách giftcode
                        $giftcodes = [
                            "Khi tạo acc đã nhận trong hành trang:",
                            "- 🎖️ 50 Thỏi vàng",
                            "- 💎 x99 đá ngũ sắc",
                            "- 🛹 1 rương ván bay",
                            "- 🎁 10 hộp quà sự kiện",
                            "- ✨ 1 Capsule đặc biệt",
                            "- 🎉 1 hộp quà tân thủ:",
                            "  + 🤖 Cải trang Android 21 Thân Thiện",
                            "  + 🤖 Cải trang Android 21 Evil",
                            "  + 📦 x10 SQL mỗi loại",
                            "  + 📦 x10 Viên Capsule Kỳ Bí",
                            "  + 🧵 1 Set Vải Thô 3 Sao",
                            "- 🎭 Hộp cải trang",
                            "- 🐾 x10 Hộp Pet",
                            "- 🐉 x3 Hộp Linh Thú",
                            "- 🔮 x3 Bùa x5",
                            "- 🍚 x1 Nồi cơm tân thủ:",
                            "  + ⚔️ 1 Set NRO9 x5 TN-SM cùng hành tinh",
                            "  + 📦 x40 Item cấp 1 các loại",
                            "  + 🖤 Cải trang Hắc Mị Nương (25% SD, HP, KI) - Vĩnh viễn"
                        ];

                        // Hiển thị danh sách giftcode
                        foreach ($giftcodes as $index => $code) {
                            // Phân biệt dòng tiêu đề
                            if ($index === 0 || strpos($code, ":") !== false) {
                                echo "<li class='list-group-item bg-light fw-bold'>" . htmlspecialchars($code) . "</li>";
                            } else {
                                echo "<li class='list-group-item'>" . htmlspecialchars($code) . "</li>";
                            }
                        }
                        ?>
                    </ul>
                    <p class="mt-4 text-muted">
                        📢 <strong>Chú ý:</strong> Chúng tôi sẽ tiếp tục cập nhật thêm nhiều giftcode mới. 
                        <span class="text-primary">Chúc các bạn chơi game vui vẻ!</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Bao gồm Footer
include '../../Controllers/Footer.php';
?>
