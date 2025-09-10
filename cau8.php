<?php
function giaipt2($a, $b, $c) {
    $delta = $b * $b - 4 * $a * $c;
    if ($a == 0) {
        echo "Không phải phương trình bậc 2.";
        return;
    }

    if ($delta < 0) {
        echo "Phương trình {$a}x² + {$b}x + {$c} = 0 vô nghiệm.";
    } elseif ($delta == 0) {
        $x = -$b / (2 * $a);
        echo "Phương trình {$a}x² + {$b}x + {$c} = 0 có nghiệm kép: x = $x";
    } else {
        $x1 = (-$b + sqrt($delta)) / (2 * $a);
        $x2 = (-$b - sqrt($delta)) / (2 * $a);
        echo "Phương trình {$a}x² + {$b}x + {$c} = 0 có 2 nghiệm phân biệt: x1 = $x1, x2 = $x2";
    }
}
//Ví dụ
giaipt2(1, -3, 2);  
?>
