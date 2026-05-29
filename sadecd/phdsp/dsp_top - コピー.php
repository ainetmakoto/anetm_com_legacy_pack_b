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
$selectfromtype  = "htl_roumu_khn.roumu_khn_id,roumuname,roumunamekana,roumujtelno,roumuhtelno,roumuemail,roumuzip,roumuadr1,roumuadr2,roumuadr3,roumugrp,roumuarea,roumupict,roumucmnt,roumulat,roumulon,eighteensts,center_khn_id,count(*) as dspno";
$selectfromgroup = "htl_roumu_khn.roumu_khn_id,roumuname,roumunamekana,roumujtelno,roumuhtelno,roumuemail,roumuzip,roumuadr1,roumuadr2,roumuadr3,roumugrp,roumuarea,roumupict,roumucmnt,roumulat,roumulon,eighteensts,center_khn_id";
//$selectfromjoin  = "htl_roumu_khn left outer join htl_reserv_khn on htl_roumu_khn.roumu_khn_id=htl_reserv_khn.roumu_khn_id and htl_reserv_khn.strymd >= '$targetstrymd'";
$selectfromjoin  = "htl_roumu_khn left outer join htl_reserv_khn on htl_roumu_khn.roumu_khn_id=htl_reserv_khn.roumu_khn_id and htl_reserv_khn.strymd = '$targetstrymd'";
$selectfromorder = "dspno desc";
$selectfromkensak = "htl_roumu_khn.sts='10'";
$selectfromkensak .= " and htl_roumu_khn.center_khn_id='$center_khn_id'";


require("$PCMOJPATH/phdsp/chk_roumulist.php");
require("$PCMOJPATH/phdsp/chk_roumudtl.php");

$calref = 'sc=dsp_top';

require("$PCMOJPATH/phdsp/dsp_head.php");

?>






<!--global_menu-->    
<div id="container">
    <section>
        <article>
            <h2 class="cntr">&nbsp;</h2>
            <p class="cntr"><a href="#tooltip" style="text-decoration:none; color:#601986; text-align:center"><span style="font-size:0.7em">◀︎　</span> <?PHP echo $yymdday ?>-<?PHP echo $yymdmon ?> <span style="font-size:0.7em">　▶</span></a></p>
            <hr>  
            <div id="search_box" class="clearfix">
            	<div id="keyword_box"><p class="cntr">勤怠名・住所を入力ください</p>
                <form role="form" action="m.php" method=POST name=Form>
                <input type="hidden" name=AC value="" >
                <input type="hidden" name=SC value="dsp_user_keywordsearch" >
                <input type="hidden" name=hki value="<?PHP echo $hki ?>" >
                <input type="hidden" name=yymd value="<?PHP echo $yymd ?>" >
                <input type="hidden" name=svstype value="<?PHP echo $svstype ?>" >
                <input type="hidden" name=svstime value="<?PHP echo $svstime ?>" >
                <input type="text" name="keyword" id="name" value="" placeholder="キーワード検索" />
                <input class="submit" type="submit" name="submit" value="">
                </form><br clear="all">
                </div>
            </div>
            <hr class="ot">
            <div id="search_box" class="clearfix">
                <div id="new_area">
                <a href="m.php?sc=dsp_user_ereasearch&yymd=<?php echo $yymd; ?>" ><img src="img/common/new_area.png" width="100%" alt=""/></a>
                </div>
                <div id="new_gps">
                <a href="m.php?sc=dsp_gps&yymd=<?php echo $yymd; ?>" ><img src="img/common/new_gps.png" width="100%" alt=""/></a>
                </div>
            </div>
            <hr>
        </article>
    </section>
</div><!--container_end-->
    
    <!-- ROUMU-LIST -->
    <?php
    while( $row = mysql_fetch_array( $sth_roumulist) ){
	$eighteenstsname='';
	if ($row[eighteensts] == 1){
		$eighteenstsname='<span style="color:#ff0000">（１８禁指定）</span>';

	        print'
	    <section>
	    	<article>
	        	<div id="container_full">
					
					<div id="roumu_imgbox_full" style="background-image:url(upimg/' . $row[center_khn_id] .'/'. $row[roumu_khn_id] .'/'. $row[roumupict] . '); background-size:cover; background-position:center">
					<a href="javascript:void(0)" onclick="ShowJQueryConfirmDialog('.'\'年齢制限勤怠です。確認お願いします。\''.','.'\'１８歳以上ですか？\''.','.'\''.$row[roumu_khn_id].'\''.','.'\''.$yymd.'\');" >
						<div id="blanc_box"></div>
						<div id="on_name">
						<p><strong>' . $row[roumuname] . '[' . $row[roumuarea] . ']</strong></p>
						<p align="right">'.$eighteenstsname.'空室状況：'.$htl_akim["$row[roumu_khn_id]"].'</p>
						</div>
					</a>
					</div>
					
	            </div>
	        </article>
	    </section>'
	    ;


	}else{


	        print'
	    <section>
	    	<article>
	        	<div id="container_full">
					
					<div id="roumu_imgbox_full" style="background-image:url(upimg/' . $row[center_khn_id] .'/'. $row[roumu_khn_id] .'/'. $row[roumupict] . '); background-size:cover; background-position:center">
					<a href="m.php?sc=dsp_user_roumudtl&hki=' . $row[roumu_khn_id]  . '&yymd=' . $yymd . '" >
						<div id="blanc_box"></div>
						<div id="on_name">
						<p><strong>' . $row[roumuname] . '[' . $row[roumuarea] . ']</strong></p>
						<p align="right">'.$eighteenstsname.'空室状況：'.$htl_akim["$row[roumu_khn_id]"].'</p>
						</div>
					</a>
					</div>
					
	            </div>
	        </article>
	    </section>'
	    ;


	}

    }
    ?>
    <!-- ROUMU-LIST -->
    
<div id="show_dialog"></div>
					
</div><!--container_end-->
    <script src="js/scripts-futta.js"></script>


<link type="text/css" href="css/jquery-ui.css" rel="stylesheet">
<script type="text/javascript" src="js/jquery-ui.js"></script>

<script type="text/javascript">

    // 確認ダイアログの表示(JQuery)
    function ShowJQueryConfirmDialog(strTitle, strComment  , hki , yymd) {
    	
	var jumpurl = 'm.php?sc=dsp_user_roumudtl&hki=' + hki + '&yymd=' + yymd ;
	strPosiurl=jumpurl;

    	// ダイアログのメッセージを設定
    	$( "#show_dialog" ).html( strComment );
    	
    	// ダイアログを作成
    	$( "#show_dialog" ).dialog({
    		modal: true,
    		title: strTitle,
    		buttons: {
    			"はい": function() {
    				$( this ).dialog( "close" );
				location.href = strPosiurl;
    			},
    			"いいえ": function() {
    				$( this ).dialog( "close" );
    			}
    		}
    	});
    }
    
    
    // メッセージダイアログの表示(JQuery)
    function ShowJQueryMessageDialog(strTitle, strComment ) {
    	
    	// ダイアログのメッセージとタイトルを設定
    	$( "#show_dialog" ).html( strComment );
    
    	// ダイアログを作成
    	$( "#show_dialog" ).dialog({
    		modal: true,
    		title: strTitle,
    		buttons: {
    		}
    	});
    }

</script>




<?php


require("$PCMOJPATH/phdsp/dsp_futta.php");
?>