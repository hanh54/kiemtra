<?php
function tinhtrungbinh(array $mang): float {
    $tong = array_sum($mang);
    $soluong = count($mang);
    return $soluong > 0 ? $tong / $soluong : 0;
}
//Ví dụ
$mang = [1.2, 1.5, 1.3, 1.4];
echo "Trung bình: " . tinhtrungbinh($mang);
?>