<?php
#Nguyen Duc Kien - NgocRong9

$_Logo = '147faf9298bd35d72ab56d18d0a63534.png'; // Thay tên + đuôi của Logo vào đây
$_Domain = 'Nrorun.online';
$_Title = 'NRO - Trang Chủ';
// $_ServerName = 'NgọcRồng';
$_Description = 'Web đăng kí tải game';
$_Keyword = 'Nro, Nro, Nro Lậu, Ngọc Rồng, Ngọc Rồng Online, Chú Bé Rồng, Free vàng - ngọc';
$_ForgotEmail = 'Email'; // Gmail Chạy Quên Mật Khẩu
$_ForgotPass = 'Password'; // Mật Khẩu Gmail Chạy Quên Mật Khẩu

#Tăng Giá Trị Đổi
$_GiaTri = '1.5'; // Nạp x1 -> x2 -> x3 (Thẻ Cào)
$_GiaTriAtm = '1.5'; // Chuyển Khoản x1 -> x2 -> x3
$_ThoiVang = '1';

$_TrangThai = '0'; // Hoạt Động = 1, Bảo Trì = 0 (Trạng Thái Nạp Tiền)
$_FixWeb = '0'; // Bảo Trì = 1, Không Bảo Trì = 0
$_AuthLog = '0'; // Bảo Trì = 1, Không Bảo Trì = 0

#Hỗ Trợ
$_Fanpage = 'Nhập link FB';
$_Zalo = 'Nhập link zalo ';
$_ZaloX1 = 'Box 1';
$_ZaloX2 = 'Box 2';
$_ZaloX3 = 'Box 3';
$_ZaloX4 = 'Box 4';


#---------------#
#Downloads
// $_Android = 'Nhập link tải Android';
$_Android = '/download/NRO.apk';
// $_Iphone = 'Nhâp link tải iphone';
$_Iphone = '/download/NRO.ipa';
// $_IphoneTF = 'Nhập link tải ';
// $_Windows = 'Nhập link tải window';
$_Windows = '/download/NRO.rar';
#-----------------------------------------#
$_Java = 'Nhập link tải jar';
$_Java2 = '/download/Nro.jar';


#Card
$Partner_Key = 'c523fb692598e4611059df0cd1d13578';
$Partner_Id = '74807781872';
$_ApiCard = 'https://thesieure.com/'; // Link Đại Lý Thẻ

#Atm - Mbbank
$userloginmbbank_config = 'Tài khoản'; // Tài khoản đăng nhập Mbbank của bạn tại https://online.mbbank.com.vn
$passmbbank_config = 'matkhau'; // Mật khẩu đăng nhập Mbbank của bạn tại https://online.mbbank.com.vn
$deviceIdCommon_goc_config = 'v76lfd4u-mbib-0000-0000-2024102913265406'; // Thay cái thông số mà bạn lấy được từ F12 vào đây
$stkmbbank_config = '123456789'; // Số tài khoản Mbbank
$mbbank_name = 'Nhập tên'; // Tên Tài khoản Mbbank
$_mbbank = 'Ngân Hàng MBBANK'; // Ngân hàng quân đội Mbbank
$_Token = ($conn->query("SELECT token FROM cpanel")->fetchColumn()) ?? '';
function CreateToken()
{
    return md5(uniqid(rand(), true));
}

#Chặn truy cập vào xem Json, Dữ Liệu ở Api
function isLocalhost()
{
    $whitelist = array(
        '127.0.0.1',
        '::1'
    );
    return in_array($_SERVER['REMOTE_ADDR'], $whitelist);
}


