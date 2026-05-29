<?php

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

if (strlen($yymd)>0 ){
    
}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
}

$daystrparam=$yymd;
$daystrnowfull= date("Y/m/d", strtotime("$yymd"  ));


//勤怠の表示順
//適用は、勤怠のトップページの一覧のみ
//GPS位置情報は、距離が近い順、キーワード検索は絞り込みなので対象外
//$targetstrymd= date("Ymd", strtotime("-3 day"  )); //３日前からの予約件数
//$targetstrymd= date("Ymd", strtotime("+2 day"  )); //２日先からの予約件数
$targetstrymd= date("Ymd", strtotime("+0 day"  )); //本日からの予約件数
$targetstrymd= $yymd; //選択日付での予約件数
$sorttype=4;  //予約アクセスが多い順
$selectfromtype  = "htl_roumu_khn.roumu_khn_id,roumuname,roumunamekana,roumujtelno,roumuhtelno,roumuemail,roumuzip,roumuadr1,roumuadr2,roumuadr3,roumugrp,roumuarea,roumupict,roumucmnt,roumulat,roumulon,count(*) as dspno";
$selectfromgroup = "htl_roumu_khn.roumu_khn_id,roumuname,roumunamekana,roumujtelno,roumuhtelno,roumuemail,roumuzip,roumuadr1,roumuadr2,roumuadr3,roumugrp,roumuarea,roumupict,roumucmnt,roumulat,roumulon";
//$selectfromjoin  = "htl_roumu_khn left outer join htl_reserv_khn on htl_roumu_khn.roumu_khn_id=htl_reserv_khn.roumu_khn_id and htl_reserv_khn.strymd >= '$targetstrymd'";
$selectfromjoin  = "htl_roumu_khn left outer join htl_reserv_khn on htl_roumu_khn.roumu_khn_id=htl_reserv_khn.roumu_khn_id and htl_reserv_khn.strymd = '$targetstrymd'";
$selectfromorder = "dspno desc";
$selectfromkensak = "htl_roumu_khn.sts='10'";


require("$PCMOJPATH/phdsp/chk_roumulist.php");
require("$PCMOJPATH/phdsp/chk_roumudtl.php");

$calref = 'sc=dsp_top';

require("$PCMOJPATH/phdsp/dsp_head.php");

?>






<!--global_menu-->    
<div id="container">
    <section>
        <article>
            <h2 class="cntr">ABOUTUS</h2>
            
            <hr>  
            <div id="sub_page_title">
            会社名
            </div>
            <div id="sub_page_word">
            株式会社 スリーアンダーパー
            </div>
            <div id="sub_page_title">
            所在地
            </div>
            <div id="sub_page_word">
            〒812-0017<br>
福岡市博多区美野島2-7-7-802
            </div>
            <hr>
        </article>
    </section>
</div><!--container_end-->
    

    					
</div><!--container_end-->
    <script src="js/scripts-futta.js"></script>

<?php


require("$PCMOJPATH/phdsp/dsp_futta.php");
?>