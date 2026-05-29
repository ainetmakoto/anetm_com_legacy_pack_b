<?php
//$month = date('M');
//選択中日付スタイル
$LC_Clender_sel_style=' style="background-color:rgba(145,10,130,0.3);" ';
//日曜日日付スタイル
$LC_Clender_sun_style=' style="background-color:rgba(255,153,143,0.3);"  ';
//土曜日日付スタイル
$LC_Clender_sat_style=' style="background-color:rgba(153,204,255,0.3);"  ';
//それ以外日付スタイル
$LC_Clender_oth_style=' style="background-color:#f0f0f0;"  ';

$clender_style='';
$clender_nb_style='';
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



    //echo "<p style='margin:0px; color:#920783'>".$month.$yymdday."</p>";
    echo "<p style='margin:0px; color:#920783; font-size:12px !important; margin-top:10px;'>".$month."</p>";
	//echo "<table class'tol' align='center' cellpadding='5'>";
	echo "<table class='tol' align='center' cellpadding='5'>";

    echo "  <tr>";
    echo "    <th>";
    echo "      SUN";
    echo "    </th>";
    echo "    <th>";
    echo "      MON";
    echo "    </th>";
    echo "    <th>";
    echo "      TUE";
    echo "    </th>";
    echo "    <th>";
    echo "      WED";
    echo "    </th>";
    echo "    <th>";
    echo "      THU";
    echo "    </th>";
    echo "    <th>";
    echo "      FRI";
    echo "    </th>";
    echo "    <th>";
    echo "      SAT";
    echo "    </th>";
    echo "  </tr>";

while ($daycnt < 60) {
    $daystrfull= date("Y/m/d", strtotime("+".$daycnt." day"  ));
    $daystrmd= date("m/d", strtotime("+".$daycnt." day"  ));
    $daystrd= date("j", strtotime("+".$daycnt." day"  ));
    $daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
    $daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
    $daystrweek= date("w", strtotime("+".$daycnt." day"  ));

    //日付と曜日でスタイル分ける
    $clender_style='';
    $clender_nb_style='';
    if ($daystrparam == $yymd){
        $clender_style=$LC_Clender_sel_style;
    }else if ($daystrweek == 6){
        $clender_style=$LC_Clender_sat_style;
    }else if ($daystrweek == 0){
        $clender_style=$LC_Clender_sun_style;
    }else{
        $clender_style=$LC_Clender_oth_style;
    }
    if ($daystrweek == 6){
        $clender_nb_style=$LC_Clender_sat_style;
    }else if ($daystrweek == 0){
        $clender_nb_style=$LC_Clender_sun_style;
    }else{
        $clender_nb_style=$LC_Clender_oth_style;
    }
    //日付と曜日でスタイル分ける


    //月で分ける
    if ($daystrweek == 0){
        $oldblanktd='';
    }
    $month = date('M', strtotime("+".$daycnt." day"  ));
    if ($oldmonth==$month){
       $oldblanktd .="<td $clender_nb_style>";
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
            $daystrd= date("j", strtotime("+".$daycnt." day"  ));
            $daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
            $daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
            $daystrweek= date("w", strtotime("+".$daycnt." day"  ));

            //日付と曜日でスタイル分ける
            $clender_style='';
            $clender_nb_style='';
            if ($daystrparam == $yymd){
                $clender_style=$LC_Clender_sel_style;
            }else if ($daystrweek == 6){
                $clender_style=$LC_Clender_sat_style;
            }else if ($daystrweek == 0){
                $clender_style=$LC_Clender_sun_style;
            }else{
                $clender_style=$LC_Clender_oth_style;
            }
            if ($daystrweek == 6){
                $clender_nb_style=$LC_Clender_sat_style;
            }else if ($daystrweek == 0){
                $clender_nb_style=$LC_Clender_sun_style;
            }else{
                $clender_nb_style=$LC_Clender_oth_style;
            }
            //日付と曜日でスタイル分ける

            if ($daystrweek == 0){
                break;
                echo "  <tr>";
            }
            echo "    <td $clender_nb_style>";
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
        $daystrd= date("j", strtotime("+".$daycnt." day"  ));
        $daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
        $daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
        $daystrweek= date("w", strtotime("+".$daycnt." day"  ));
        $month = date('M', strtotime("+".$daycnt." day"  ));

        //日付と曜日でスタイル分ける
        $clender_style='';
        $clender_nb_style='';
        if ($daystrparam == $yymd){
            $clender_style=$LC_Clender_sel_style;
        }else if ($daystrweek == 6){
            $clender_style=$LC_Clender_sat_style;
        }else if ($daystrweek == 0){
            $clender_style=$LC_Clender_sun_style;
        }else{
            $clender_style=$LC_Clender_oth_style;
        }
        if ($daystrweek == 6){
            $clender_nb_style=$LC_Clender_sat_style;
        }else if ($daystrweek == 0){
            $clender_nb_style=$LC_Clender_sun_style;
        }else{
            $clender_nb_style=$LC_Clender_oth_style;
        }
        //日付と曜日でスタイル分ける

        //echo "<p style='margin:0px; color:#920783'>".$month.$yymdday."</p>";
        echo "<p style='margin:0px; color:#920783; font-size:12px !important; margin-top:10px;'>".$month."</p>";
	//echo "<table class'tol' align='center' cellpadding='5'>";
	echo "<table class='tol' align='center' cellpadding='5'>";

        echo "<table>";
        echo "  <tr>";
        echo "    <th>";
        echo "      SUN";
        echo "    </th>";
        echo "    <th>";
        echo "      MON";
        echo "    </th>";
        echo "    <th>";
        echo "      TUE";
        echo "    </th>";
        echo "    <th>";
        echo "      WED";
        echo "    </th>";
        echo "    <th>";
        echo "      THU";
        echo "    </th>";
        echo "    <th>";
        echo "      FRI";
        echo "    </th>";
        echo "    <th>";
        echo "      SAT";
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
        echo "    <td $clender_style>";
        //echo "      <a href=\"m.php?t=1&$calref&yymd=".$daystrparam."&hki=".$hki."\">$daystrmd</a>";
        echo "      <a href=\"m.php?t=1&$calref&yymd=".$daystrparam."&hki=".$hki."\">$daystrd</a>";
        echo "    </td>";
    }else{
        echo "    <td $clender_style>";
        //echo "      $daystrmd";
        echo "      $daystrd";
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
    $daystrd= date("j", strtotime("+".$daycnt." day"  ));
    $daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
    $daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
    $daystrweek= date("w", strtotime("+".$daycnt." day"  ));


    //日付と曜日でスタイル分ける
    $clender_style='';
    $clender_nb_style='';
    if ($daystrparam == $yymd){
        $clender_style=$LC_Clender_sel_style;
    }else if ($daystrweek == 6){
        $clender_style=$LC_Clender_sat_style;
    }else if ($daystrweek == 0){
        $clender_style=$LC_Clender_sun_style;
    }else{
        $clender_style=$LC_Clender_oth_style;
    }
    if ($daystrweek == 6){
        $clender_nb_style=$LC_Clender_sat_style;
    }else if ($daystrweek == 0){
        $clender_nb_style=$LC_Clender_sun_style;
    }else{
        $clender_nb_style=$LC_Clender_oth_style;
    }
    //日付と曜日でスタイル分ける

    if ($daystrweek == 0){
        echo "  <tr>";
    }
    echo "    <td $clender_style>";
    //echo "      $daystrmd";
    echo "      $daystrd";
    echo "    </td>";
    if ($daystrweek == 6){
        echo "  </tr>";
    }
    $daycnt++;
}

    echo "</table>";
?>
