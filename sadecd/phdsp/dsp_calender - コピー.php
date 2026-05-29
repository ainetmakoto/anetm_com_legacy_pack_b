<?php

$daycnt = 0;
$week = array("日", "月", "火", "水", "木", "金", "土");
$daystrweek= date("w", strtotime("+".$daycnt." day"  ));
$daycnt=$daycnt-$daystrweek;
    echo "<table BORDER\"1\" style=\"font-size: 10pt; line-height: 120%; \">";
    echo "  <tr>";
    echo "    <td>";
    echo "      日";
    echo "    </td>";
    echo "    <td>";
    echo "      月";
    echo "    </td>";
    echo "    <td>";
    echo "      火";
    echo "    </td>";
    echo "    <td>";
    echo "      水";
    echo "    </td>";
    echo "    <td>";
    echo "      木";
    echo "    </td>";
    echo "    <td>";
    echo "      金";
    echo "    </td>";
    echo "    <td>";
    echo "      土";
    echo "    </td>";
    echo "  </tr>";

while ($daycnt < 60) {
    $daystrfull= date("Y/m/d", strtotime("+".$daycnt." day"  ));
    $daystrmd= date("m/d", strtotime("+".$daycnt." day"  ));
    $daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
    $daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
    $daystrweek= date("w", strtotime("+".$daycnt." day"  ));
    if ($daystrweek == 0){
        echo "  <tr>";
    }
    if ($daycnt>=0){
        echo "    <td>";
        echo "      <a href=\"m.php?t=1&$calref&yymd=".$daystrparam."&hki=".$hki."\">$daystrmd</a>".$heya["$daystrparam"];
        echo "    </td>";
    }else{
        echo "    <td>";
        echo "      $daystrmd";
        echo "    </td>";
    }
    if ($daystrweek == 6){
        echo "  </tr>";
    }
    //echo $daystr."<br>";
    $daycnt++;
}
$r=0;
while ($daystrweek != 6) {
    $r++;
    if ($r>7) break;
    if ($daystrweek == 0){
        echo "  <tr>";
    }
    $daystrfull= date("Y/m/d", strtotime("+".$daycnt." day"  ));
    $daystrmd= date("m/d", strtotime("+".$daycnt." day"  ));
    $daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
    $daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
    $daystrweek= date("w", strtotime("+".$daycnt." day"  ));
    echo "    <td>";
    echo "      $daystrmd";
    echo "    </td>";
    if ($daystrweek == 6){
        echo "  </tr>";
    }
    $daycnt++;
}

    echo "</table>";
?>
