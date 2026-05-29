<?php

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//$Yoyakuymd = $yymd;

//$Roumu_khn_ID = $hki;


if (strlen($yymd)>0 ){
}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
}

$daystrparam=$yymd;
$daystrnowfull= date("Y/m/d", strtotime("$yymd"  ));



$keyword_ar = explode( ' ', $keyword );
//$keywordtitle = $searcherea_ar[0];
//$keyword  = $searcherea_ar[1];
//$keyword  = $searcherea_ar[2];
$roumukensak = "";
foreach ($keyword_ar as $keyw) {

    if (strlen(trim($keyw))>0){
        if (strlen($roumukensak)>0){
            $roumukensak .= " or ";
        }else{
            $roumukensak .= "(";
        }
    
    
        $roumukensak .= "(";
        $roumukensak .= " roumuarea like '%".$keyw."%'";
        $roumukensak .= " or roumuadr1 like '%".$keyw."%'";
        $roumukensak .= " or roumuadr2 like '%".$keyw."%'";
        $roumukensak .= " or roumuadr3 like '%".$keyw."%'";
        $roumukensak .= " or roumuname like '%".$keyw."%'";
        $roumukensak .= " or roumunamekana like '%".$keyw."%'";
        $roumukensak .= " or roumujtelno like '%".$keyw."%'";
        $roumukensak .= ")";
    }
}
if (strlen($roumukensak)>0){
    $roumukensak .= ")";
}


if (strlen($roumukensak)>0){
	$roumukensak .= " and htl_roumu_khn.center_khn_id='$center_khn_id'";
}else{
	$roumukensak .= "  htl_roumu_khn.center_khn_id='$center_khn_id'";
}



$groputype = "";


require("$PCMOJPATH/phdsp/chk_roumulist.php");
require("$PCMOJPATH/phdsp/chk_roumudtl.php");

$calref = 'sc=dsp_user_keywordsearch&keyword='.urlencode($keyword);

require("$PCMOJPATH/phdsp/dsp_head.php");

	//ここで、勤怠  のサービス IDをチェックする
	//$PistrSVSTIME_KHN_ID=$Svstime_khn_ID;
	//SQL_CHK_ROM1030_SVSTIME_KHN_ID($PiobjRDB_Database);
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$hki."'";
	SQL_CHK_ROM1030_ALLKENSAK($PiobjRDB_Database);
	$sthtime = $sth;
        $svstime_option ='';
        while( $row = mysql_fetch_array( $sthtime) ){
            $svstime_option .= '<option value="' . $row[svstime_khn_id] . '">' . $row[svstimename] . '</option>';
        }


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


   
    <!-- ROUMU-LIST -->
    <section>
    	<article>

            <div id="container">
                <div id="keyword_box"><p class="cntr" style="color:#333; margin-top:20px;">キーワード検索</p></div>
                <div id="keyword_box"><p class="cntr" style="color:#333">[ <?php echo ">>".$keyword; ?> ]</p></div>
                <div id="keyword_box"><p class="cntr">該当した勤怠を表示しています</p></div>





</div>
        </article>
    </section>
    
    <!-- ROUMU-LIST -->
    <?php
    while( $row = mysql_fetch_array( $sth_roumulist) ){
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
        </article>
    </section>'
    ;
    }
    ?>
    <!-- ROUMU-LIST -->


            
    					
</div><!--container_end-->
    <script src="js/scripts-futta.js"></script>

<?php


require("$PCMOJPATH/phdsp/dsp_futta.php");
?>