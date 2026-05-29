<?php

$daycnt = 0;
$week = array("日", "月", "火", "水", "木", "金", "土");
$daystrweek= date("w", strtotime("+".$daycnt." day"  ));
$month = date('M', strtotime("+".$daycnt." day"  ));
$oldmonth=$month;
$daycnt=$daycnt-$daystrweek;
if ($daystrweek == 0){
//日曜日は前週土曜日も表示する
	$daycnt=$daycnt-7;
}


echo $month."<br>";

    echo "<table>";
    echo "  <tr>";
    echo "    <th>";
    echo "      日";
    echo "    </th>";
    echo "    <th>";
    echo "      月";
    echo "    </th>";
    echo "    <th>";
    echo "      火";
    echo "    </th>";
    echo "    <th>";
    echo "      水";
    echo "    </th>";
    echo "    <th>";
    echo "      木";
    echo "    </th>";
    echo "    <th>";
    echo "      金";
    echo "    </th>";
    echo "    <th>";
    echo "      土";
    echo "    </th>";
    echo "  </tr>";

while ($daycnt < 60) {
    $daystrfull= date("Y/m/d", strtotime("+".$daycnt." day"  ));
    $daystrmd= date("m/d", strtotime("+".$daycnt." day"  ));
    $daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
    $daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
    $daystrweek= date("w", strtotime("+".$daycnt." day"  ));

    //月で分ける
    if ($daystrweek == 0){
        $oldblanktd='';
    }
    $month = date('M', strtotime("+".$daycnt." day"  ));
    if ($oldmonth==$month){
       $oldblanktd .="<td>";
       //$oldblanktd .="$daystrmd";
       $oldblanktd .="&nbsp;";
       $oldblanktd .="</td>";
    }else{
        $daycntbak=$daycnt;
        //$blanktd='';
        $r=0;
        while ($daystrweek != 6) {
            $r++;
            if ($r>7) break;
            $daystrfull= date("Y/m/d", strtotime("+".$daycnt." day"  ));
            $daystrmd= date("m/d", strtotime("+".$daycnt." day"  ));
            $daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
            $daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
            $daystrweek= date("w", strtotime("+".$daycnt." day"  ));
            if ($daystrweek == 0){
                break;
                echo "  <tr>";
            }
            echo "    <td>";
            //echo "      $daystrmd";
            echo "      &nbsp;";
            echo "    </td>";
            //$blanktd .="<td>";
            //$blanktd .="$daystrmd";
            //$blanktd .="</td>";

            if ($daystrweek == 6){
                echo "  </tr>";
            }
            $daycnt++;
        }
        
        echo "</table>";
        $daycnt=$daycntbak;
        $daystrfull= date("Y/m/d", strtotime("+".$daycnt." day"  ));
        $daystrmd= date("m/d", strtotime("+".$daycnt." day"  ));
        $daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
        $daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
        $daystrweek= date("w", strtotime("+".$daycnt." day"  ));
        $month = date('M', strtotime("+".$daycnt." day"  ));
	echo $month."<br>";

        echo "<table>";
        echo "  <tr>";
        echo "    <th>";
        echo "      日";
        echo "    </th>";
        echo "    <th>";
        echo "      月";
        echo "    </th>";
        echo "    <th>";
        echo "      火";
        echo "    </th>";
        echo "    <th>";
        echo "      水";
        echo "    </th>";
        echo "    <th>";
        echo "      木";
        echo "    </th>";
        echo "    <th>";
        echo "      金";
        echo "    </th>";
        echo "    <th>";
        echo "      土";
        echo "    </th>";
        echo "  </tr>";
        echo "  <tr>";
        echo $oldblanktd;
    }
    $oldmonth=$month;
    //月で分ける


    if ($daystrweek == 0){
        echo "  <tr>";
    }
    if ($daycnt>=-1){
        echo "    <td>";
        echo "      <a href=\"m.php?t=1&$calref&yymd=".$daystrparam."&hki=".$hki."\">$daystrmd</a>";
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
    $daystrfull= date("Y/m/d", strtotime("+".$daycnt." day"  ));
    $daystrmd= date("m/d", strtotime("+".$daycnt." day"  ));
    $daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
    $daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
    $daystrweek= date("w", strtotime("+".$daycnt." day"  ));
    if ($daystrweek == 0){
        echo "  <tr>";
    }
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
