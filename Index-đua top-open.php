<?php
include 'Controllers/Header.php';
?>
<style>
    .text-container {
        margin-left: 40px; /* Số lượng pixel bạn muốn dịch chữ sang phải */
    }
</style>
<div class="card">
    <div class="card-body">
        
            <div class="card-title h5">Trang chủ</div>
              <div class="post-item d-flex align-items-center my-2 justify-content-between">
                <div class="post-image">
                    <img src="/Assets/Images/32075.png" alt="hd">
                </div>
                <div class="ant-list-item-meta">
                <div class="text-container">
                        <a href="\Gioithieu.php" style="color: #0d6efd; font-weight: 700 !important;">Sự kiện giới thiệu nhận quà</a>

                    </div>
                </div>
                <div>
                    <img width="30px" src="/Assets/Images/tick.png" alt="tick">
                </div>
            </div>
            <div class="mt-4">
			
			    <div class="post-item d-flex align-items-center my-2 justify-content-between">
                <div class="post-image">
                    <img src="/Assets/Images/32075.png" alt="hd">
                </div>
                <div class="ant-list-item-meta">
                <div class="text-container">
                        <a href="/Pages/Others/Sukien1.php" style="color: #0d6efd; font-weight: 700 !important;">Sự kiện đua top sức mạnh</a>

                    </div>
                </div>
                <div>
                    <img width="30px" src="/Assets/Images/tick.png" alt="tick">
                </div>
            </div>
            <div class="mt-4">

            <div class="post-item d-flex align-items-center my-2 justify-content-between">
                <div class="post-image">
                    <img src="/Assets/Images/32075.png" alt="hd">
                </div>
                <div class="ant-list-item-meta">
                <div class="text-container">
                        <a href="/Pages/Others/Sukien2.php" style="color: #0d6efd; font-weight: 700 !important;">Sự kiện đua top nạp</a>

                    </div>
                </div>
                <div>
                    <img width="30px" src="/Assets/Images/tick.png" alt="tick">
                </div>
            </div>
            <div class="mt-4">  
            <div class="post-item d-flex align-items-center my-2 justify-content-between">
                <div class="post-image">
                    <img src="/Assets/Images/32075.png" alt="hd">
                </div>
                <div class="ant-list-item-meta">
                <div class="text-container">
                        <a href="/Pages/Others/Sukien3.php" style="color: #0d6efd; font-weight: 700 !important;">Sự kiện đua top nhiệm vụ</a>

                    </div>
                </div>
                <div>
                    <img width="30px" src="/Assets/Images/tick.png" alt="tick">
                </div>
            </div>
            <div class="mt-4">       
            <div class="post-item d-flex align-items-center my-2 justify-content-between">
                <div class="post-image">
                    <img src="/Assets/Images/32075.png" alt="hd">
                </div>
                <div class="ant-list-item-meta">
                <div class="text-container">
                        <a href="\Pages\Others\Sukien.php" style="color: #0d6efd; font-weight: 700 !important;">Hướng dẫn cơ bản</a>

                    </div>
                </div>
                <div>
                    <img width="30px" src="/Assets/Images/tick.png" alt="tick">
                </div>
            </div>
            <div class="mt-4">
			  
            <div class="post-item d-flex align-items-center my-2 justify-content-between">
                <div class="post-image">
                    <img src="/Assets/Images/32075.png" alt="hd">
                </div>
                <div class="ant-list-item-meta">
                <div class="text-container">
                        <a href="/Others/Top" style="color: #0d6efd; font-weight: 700 !important;">Bảng Xếp Hạng</a>

                    </div>
                </div>
                <div>
                    <img width="30px" src="/Assets/Images/tick.png" alt="tick">
                </div>
            </div>
            <div class="mt-4">
            <div class="mt-4">
    <div class="table-responsive">
        <hr>
        <br>
        <?php
        $currentMonth = date('m');
        $currentYear = date('Y');

        $vietnameseMonths = array(
            1 => 'Tháng 1',
            2 => 'Tháng 2',
            3 => 'Tháng 3',
            4 => 'Tháng 4',
            5 => 'Tháng 5',
            6 => 'Tháng 6',
            7 => 'Tháng 7',
            8 => 'Tháng 8',
            9 => 'Tháng 9',
            10 => 'Tháng 10',
            11 => 'Tháng 11',
            12 => 'Tháng 12'
        );

        $query = "SELECT name, event_point
                  FROM player
                  ORDER BY event_point DESC
                  LIMIT 10";

        $stmt = $conn->prepare($query);
        $stmt->execute();

        $stt = 1;
        $monthName = $vietnameseMonths[intval($currentMonth)];

        echo '
        <div class="card-title h5" style="text-align: center;">
            <img src="/Assets/Images/Top.png" alt="iconTop" style="display: inline-block; height: 2rem;">
            <h1 style="display: inline-block; font-size: 1.25rem; line-height: 1.75rem;">BẢNG XẾP HẠNG SỰ KIỆN</h1>
            <img src="/Assets/Images/Top.png" alt="iconTop" style="display: inline-block; height: 2rem;">
        </div>
        <div class="manage-body">
            <div class="alert" style="display: flex;">
            </div>';

        if ($stmt->rowCount() > 0) {
            echo '
            <table class="table table-bordered table-hover" style="margin-top: 5px">
                <thead class="text-center">
                    <tr class="border-solid border-2">
                        <th>TOP</th>
                        <th>Nhân vật</th>
                        <th>Điểm</th>
                    </tr>
                </thead>
                <tbody class="text-center">';

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '
                <tr class="border-solid border-2 bg-orange-200">
                    <th class="border-solid border-2">' . $stt . '</th>
                    <th class="border-solid border-2">' . $row['name'] . '</th>
                    <th class="border-solid border-2">' . number_format($row['event_point'], 0, ',') . '</th>
                </tr>';
                $stt++;
            }

            echo '</tbody></table>';
        } else {
            echo '<center><h6>Chưa có thống kê bảng xếp hạng top nạp tháng này!</h6></center>';
        }
        ?>
    </div>
</div>
</div>
</div>
</div>
</div>
<?php
include 'Controllers/Footer.php';
?>