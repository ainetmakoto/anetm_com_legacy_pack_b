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


$searcherea_ar = explode( ',', $AC );
$searchereatitle = $searcherea_ar[0];
$searchereaname  = $searcherea_ar[1];

//$roumukensak = " roumuadr1 like '".$searchereaname."%'";
$roumukensak = " roumuadr1 like '".$searchereaname."%'";
$roumukensak .= " and htl_roumu_khn.center_khn_id='$center_khn_id'";

$groputype = "roumuarea";

require("$PCMOJPATH/phdsp/chk_roumulist.php");
require("$PCMOJPATH/phdsp/chk_roumudtl.php");

$calref = 'sc=dsp_user_roumudtl';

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

        <form role="form" action="m.php" method=POST name=Form>
        <input type="hidden" name=AC value="" >
        <input type="hidden" name=SC value="dsp_user_ereaokt" >

        <input type="hidden" name=hki value="<?PHP echo $hki ?>" >
        <input type="hidden" name=yymd value="<?PHP echo $yymd ?>" >
        <input type="hidden" name=svstype value="<?PHP echo $svstype ?>" >
        <input type="hidden" name=svstime value="<?PHP echo $svstime ?>" >

    <!-- ROUMU-LIST -->
    <section>
    	<article>

            <div id="container">
                
                <div id="h_add"><font color=#FF0000><h1><b>エリア検索</b></h1></div>
                <div id="h_add"><?php echo $searchereatitle; ?></div>
                <div id="h_tel"></div>


                <!--/nav-->
                <div class="ereamenu">
                <ul>


                   <li>
                    <a class="list"><?php echo $searchereatitle; ?></a>
                       <ul class="submenu">

    <!-- ROUMU-LIST -->
    <?php
    while( $row = mysql_fetch_array( $sth_roumulist) ){
        print'

                        <li><a class="sublist" ="#"  onclick="doIt('."'".'dsp_user_ereaok'."','".$searchereatitle.','.$searchereaname.','.$row[roumuarea]."'".');" >' . $row[roumuarea] . '(' . $row[c1] .')' . ' </a></li>
'
    ;
    }
    ?>
    <!-- TYPE-LIST -->

                        </ul>
                    </li>

                </ul>
                </div>
                <!--/nav-->


            </div>
        </article>
    </section>


        </form>


</p>


    <script>
// ACCORDION
$(function() {
    function accordion() {
        $(this).toggleClass("active").next().slideToggle(500);
    }
    $(".ereamenu .list").click(accordion);

    $(".ereamenu .list").click();

});
    </script>


</div><!--container_end-->
<?PHP require_once "phdsp/dsp_forml.php";?>

    <script src="js/scripts-futta.js"></script>
    
<!--    <script src="js/accordion.js"></script> -->



<?php

require("$PCMOJPATH/phdsp/dsp_futta.php");
?>
