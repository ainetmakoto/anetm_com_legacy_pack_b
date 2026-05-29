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


$searcherea_ar = explode( ',', $AC );
$searchereatitle = $searcherea_ar[0];
$searchereaname  = $searcherea_ar[1];
$searchereaerea  = $searcherea_ar[2];
$roumukensak = " roumuarea = '".$searchereaerea."'";
$groputype = "";


require("$PCMOJPATH/phdsp/chk_roumulist.php");
require("$PCMOJPATH/phdsp/chk_roumudtl.php");

$calref = 'sc=dsp_user_ereaok&AC='.urlencode($AC);

require("$PCMOJPATH/phdsp/dsp_head.php");

?>


    <!-- ROUMU-LIST -->
    <section>
    	<article>

            <div id="container">
                
                <div id="keyword_box"><p class="cntr" style="color:#333; margin-top:10px; font-size:1.5rem">エリア検索</p></div>
                <div id="keyword_box"><p class="cntr"><?php echo $searchereatitle; ?>　<span class="cntr" style="color:#333">[ <?php echo ">>".$searchereaerea; ?> ]</span></p></div>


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