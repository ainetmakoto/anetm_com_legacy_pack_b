<?php

require_once("$PCMOJPATH/phdsp/func_string.php"); //ストリング関数
require_once("$PCMOJPATH/phdsp/func_roumuaki.php"); //関数

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLGGL1300.php"); //HTL_CALENDER_KHN(Google)

//$Yoyakuymd = $yymd;

//$Roumu_khn_ID = $hki;


if (strlen($yymd)>0 ){
}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
}

$daystrparam=$yymd;
$daystrnowfull= date("Y/m/d", strtotime("$yymd"  ));

$daystrnoww= date("w", strtotime("$yymd"  ));  //曜日 20180202

require("$PCMOJPATH/phdsp/chk_roumulist.php");
require("$PCMOJPATH/phdsp/chk_roumudtl.php");

$calref = 'sc=dsp_user_roumudtl';

require("$PCMOJPATH/phdsp/dsp_head.php");

	//ここで、勤怠  のサービス IDをチェックする
	//$PistrSVSTIME_KHN_ID=$Svstime_khn_ID;
	//SQL_CHK_ROM1030_SVSTIME_KHN_ID($PiobjRDB_Database);
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$hki."'";
	$PistrORDERBY = "svstimekbn";
	$PistrORDERBY .= ",chkintime";
	$PistrORDERBY .= ",chkouttime";
	SQL_CHK_ROM1030_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY = "";
	$sthtime_list = $sth;
        //$svstime_option ='';
        //while( $row = mysql_fetch_array( $sthtime) ){
        //    $svstime_option .= '<option value="' . $row[svstime_khn_id] . '">' . $row[svstimename] . '</option>';
        //}
	//SQL_CHK_ROM1030_SVSTIME_KHN_ID($PiobjRDB_Database);
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$hki."'";
	$PistrKENSAK .= "and svstimekbn = '10'";
	$PistrORDERBY = "svstimekbn";
	$PistrORDERBY .= ",chkintime";
	$PistrORDERBY .= ",chkouttime";
	SQL_CHK_ROM1030_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY = "";
	$sthtime_kyukeilist = $sth;

	//SQL_CHK_ROM1030_SVSTIME_KHN_ID($PiobjRDB_Database);
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$hki."'";
	$PistrKENSAK .= "and svstimekbn = '20'";
	$PistrORDERBY = "svstimekbn";
	$PistrORDERBY .= ",chkintime";
	$PistrORDERBY .= ",chkouttime";
	SQL_CHK_ROM1030_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY = "";
	$sthtime_syukuhakulist = $sth;

	//ここで、勤怠  のサービス IDをチェックする
	//$PistrSVSTIME_KHN_ID=$Svstime_khn_ID;
	//SQL_CHK_ROM1030_SVSTIME_KHN_ID($PiobjRDB_Database);
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$hki."'";
	SQL_CHK_ROM1040_ALLKENSAK($PiobjRDB_Database);
	$sthtype = $sth;



//メールアドレスがない場合は、新規に追加へ誘導します 


//ユーザーIDを記憶取得します
//セッションに記憶します



?>


    <!-- ROUMU-MAIN -->
    <?php
    while( $row = mysql_fetch_array( $sth_roumulist) ){
$roumupict = $row[roumupict];
$roumuimg01 = $row[roumuimg01];
$roumuimg02 = $row[roumuimg02];
$roumuimg03 = $row[roumuimg03];
$roumuimg04 = $row[roumuimg04];
$roumuimg05 = $row[roumuimg05];
$center_khn_id = $row[center_khn_id];
        print'
    
	<section>
    	<article>
        	<div id="container_full">
				
				<div id="roumu_imgbox_full" style="background-image:url(upimg/' . $row[center_khn_id] .'/'. $row[roumu_khn_id] .'/'. $row[roumupict] . '); background-size:cover; background-position:center">
				<a href="m.php?sc=dsp_user_roumudtl&hki=' . $row[roumu_khn_id]  . '&yymd=' . $yymd . '" >
					<div id="blanc_box"></div>
					<div id="on_name">
					<p><strong>' . $row[roumuname] . '[' . $row[roumuarea] . ']</strong></p>
					<p align="right">空室状況：'.$htl_akim["$row[roumu_khn_id]"].'</p>
					</div>
				</a>
				</div>
				
            </div>
			
			<div id="container">
				<div id="h_add">〒' . $row[roumuzip] . ' ' . $row[roumuadr2] . '' . $row[roumuadr3] . '<a href="https://www.google.co.jp/maps/place/' . $row[roumuzip] . '+' . $row[roumuadr2] . '' . $row[roumuadr3] . '" target="_blank"><img src="img/common/icon_map.png" width="50" height="30" alt=""/></a></div>
                <div id="h_tel">TEL : ' . $row[roumujtelno] . '<a href="tel:' . $row[roumujtelno] . '"><img src="img/common/icon_tel.png" width="50" height="30" alt=""/></a></div>
			<hr>
			</div>
			
        </article>
    </section>
	
	'
    ;
    }
				//<div id="h_status">空室状況<font color=#FF0000><b>' . $htl_reserv["$Vhki"] . '</b></font> / ' . $htl_suryo["$Vhki"] . '</div>
    ?>
    <!-- ROUMU-MAIN -->






<ul class="nav nav-tabs">
  <li class="active"><a data-toggle="tab" href="#home">宿泊プラン</a></li>
  <li><a data-toggle="tab" href="#menu1">休憩プラン</a></li>
  <li><a data-toggle="tab" href="#menu2">お部屋写真</a></li>
</ul>

<!-- TAB1 Start -->
<div class="tab-content">
  <div id="home" class="tab-pane fade in active">
    <p>
<!-- Start-->
<div id="cont_out">    


<?php
$recset=$sthtime_syukuhakulist;
require("$PCMOJPATH/phdsp/sub_dsp_user_roumudtl.php");
?>
    
</div><!-- cont_out_end -->
<!-- End-->
    </p>
  </div>

<!-- TAB1 End -->
<!-- TAB2 Start -->

  <div id="menu1" class="tab-pane fade">
    <p>
<!-- Start-->
<div id="cont_out">    
    
<?php
$recset=$sthtime_kyukeilist;
require("$PCMOJPATH/phdsp/sub_dsp_user_roumudtl.php");
?>
    
</div><!-- cont_out_end -->
<!-- End-->
    </p>
  </div>

<!-- TAB2 End -->
<!-- TAB3 Start -->

  <div id="menu2" class="tab-pane fade">
    <h3>お部屋写真</h3>
    <p>
<!-- Start-->
<div id="cont_out">    


    <!-- PLAN-LIST -->
    <hr>
    <section>
    	<article>
            <div id="container">
                <div class="clearfix">

    <?php
	if (strlen(trim($roumuimg01))>0){
		print'
                <div id="mh_pict"><img src="upimg/' . $center_khn_id .'/' .$hki .'/' .trim($roumuimg01). '" width="100%" alt=""/></div>
		    ';
	}
	if (strlen(trim($roumuimg02))>0){
		print'
                <div id="mh_pict"><img src="upimg/' . $center_khn_id .'/' .$hki .'/'. trim($roumuimg02) . '" width="100%" alt=""/></div>
		    ';
	}
	if (strlen(trim($roumuimg03))>0){
		print'
                <div id="mh_pict"><img src="upimg/' . $center_khn_id .'/' .$hki .'/'. trim($roumuimg03) . '" width="100%" alt=""/></div>
		    ';
	}
	if (strlen(trim($roumuimg04))>0){
		print'
                <div id="mh_pict"><img src="upimg/' . $center_khn_id .'/' .$hki .'/'. trim($roumuimg04) . '" width="100%" alt=""/></div>
		    ';
	}
	if (strlen(trim($roumuimg05))>0){
		print'
                <div id="mh_pict"><img src="upimg/' . $center_khn_id .'/' .$hki .'/'. trim($roumuimg05) . '" width="100%" alt=""/></div>
		    ';
	}
    ?>

				</div>
            </div>
        </article>
    </section>
    <!-- PLAN-LIST -->

</div><!-- cont_out_end -->
<!-- End-->
    </p>
  </div>
<!-- TAB3 End -->


</div>








<!-- </p> -->



</div><!--container_end-->
<?PHP require_once "phdsp/dsp_forml.php";?>

    <script src="js/scripts-futta.js"></script>

<?php

require("$PCMOJPATH/phdsp/dsp_futta.php");
?>


