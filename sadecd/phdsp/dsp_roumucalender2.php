<?php

$daycnt = 0;
$week = array("日", "月", "火", "水", "木", "金", "土");
$daystrweek= date("w", strtotime("+".$daycnt." day"  ));
$daycnt=$daycnt-$daystrweek;
if ($daystrweek == 0){
//日曜日は前週土曜日も表示する
	$daycnt=$daycnt-7;
}
    echo "<table BORDER=\"1\" style=\"font-size: 16pt; line-height: 120%; border: solid 10px #0000ff;\">";
    echo "  <tr>";
    echo "    <td style=\"padding: 10px\" >";
    echo "      日";
    echo "    </td>";
    echo "    <td style=\"padding: 10px\" >";
    echo "      月";
    echo "    </td>";
    echo "    <td style=\"padding: 10px\" >";
    echo "      火";
    echo "    </td>";
    echo "    <td style=\"padding: 10px\" >";
    echo "      水";
    echo "    </td>";
    echo "    <td style=\"padding: 10px\" >";
    echo "      木";
    echo "    </td>";
    echo "    <td style=\"padding: 10px\" >";
    echo "      金";
    echo "    </td>";
    echo "    <td style=\"padding: 10px\" >";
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
        echo "    <td style=\"padding: 10px\" >";
        echo "      <b>$daystrmd</b><br>";
//        echo "      <a href=\"mm.php?SC=dsp_roumusyuttaikinlist&yymd=".$daystrparam."&hki=".$hki."&$linkdelimiter\"><b>$daystrmd</b></a><br>";
//        echo "      <a href=\"mm.php?SC=dsp_roumusyuttaikinlist&yymd=".$daystrparam."&hki=".$hki."&$linkdelimiter\"><b>$daystrmd</b></a><br>";
        //echo "      <a href=\"mm.php?SC=dsp_roumureservlist&yymd=".$daystrparam."&hki=".$hki."&$linkdelimiter\">予定</a>/";
        //echo "      <a href=\"mm.php?SC=dsp_roumusumreservlist&yymd=".$daystrparam."&hki=".$hki."&$linkdelimiter\">管理</a>";
        echo "    </td>";
    }else{
        echo "    <td style=\"padding: 10px\" >";
        echo "      $daystrmd";
        //echo "      <b>$daystrmd</b><br>";
//        echo "      <a href=\"mm.php?SC=dsp_roumusyuttaikinlist&yymd=".$daystrparam."&hki=".$hki."&$linkdelimiter\"><b>$daystrmd</b></a><br>";
        //echo "      <a href=\"mm.php?SC=dsp_roumureservlist&yymd=".$daystrparam."&hki=".$hki."&$linkdelimiter\">予定</a>/";
        //echo "      <a href=\"mm.php?SC=dsp_roumusumreservlist&yymd=".$daystrparam."&hki=".$hki."&$linkdelimiter\">管理</a>";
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
    echo "    <td style=\"padding: 10px\" >";
    echo "      $daystrmd";
//        echo "      <b>$daystrmd</b><br>";
//        echo "      <a href=\"mm.php?SC=dsp_roumusyuttaikinlist&yymd=".$daystrparam."&hki=".$hki."&$linkdelimiter\"><b>$daystrmd</b></a><br>";
       // echo "      <a href=\"mm.php?SC=dsp_roumureservlist&yymd=".$daystrparam."&hki=".$hki."&$linkdelimiter\">予約</a>/";
       // echo "      <a href=\"mm.php?SC=dsp_roumusumreservlist&yymd=".$daystrparam."&hki=".$hki."&$linkdelimiter\">管理</a>";
    echo "    </td>";
    if ($daystrweek == 6){
        echo "  </tr>";
    }
    $daycnt++;
}

    echo "</table>";
?>
