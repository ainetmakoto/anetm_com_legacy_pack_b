<?PHP require_once "pageHead.php";?>
<?PHP require_once "pageNavigation.php";?>

<!-- Contents Start -->

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3015.php"); //HTL_SVSTYPE_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$InputErrMsg1="";
$InputErrMsg2="";
$InputErrMsg3="";
$htmlbody = "";

//ID系のみ
$center_khn_ID=$Center_khn_ID;  //INSERT
$roumu_khn_ID=$Roumu_khn_ID;  //INSERT
$mailesyohin_khn_ID=$Mailesyohin_khn_ID;  //INSERT

$Pistrroumu_khn_id = $roumu_khn_ID;
$Pistrmailesyohin_khn_id = $mailesyohin_khn_ID;


$Syorimsg = '';
$sts=10;

$updcnt=0;
$r=0;
while(1){

	$r++;

	if ($r > $rmax){
		break;
	}

	$checkmaile_colname="mailesyohinuser_".$r;
	$checkid_colname="mailesyohinuser_khn_id_r_".$r;


	$checkmaile = $$checkmaile_colname;
	$checkid = $$checkid_colname;

	if ($checkmaile == "on"){


		$PistrKENSAK = "mailesyohinuser_khn_id = '$checkid'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM3015_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加

		}else{

			$updcnt++;

			$kanryoroumuop_khn_id=$roumuop_khn_id;
			$kanryoopnameseimei=$admin_name;

			$PistrROUMU_KHN_ID=$roumu_khn_id;
			$PistrMAILESYOHINUSER_KHN_ID=$checkid;

			$mosts=4;
			SQL_UPD_ROM3015_MOSTS($PiobjRDB_Database);

			SQL_UPD_ROM3015_KANRYO($PiobjRDB_Database);
	        	$Syorimsg = '更新しました。';
	        	//$Syorimsg = '更新しました。hid='.$roumu_khn_id.'/'.'/hID='.$roumu_khn_ID.'//cid='.$center_khn_id.'/'.'/cID='.$center_khn_ID.'/CID='.$Center_khn_ID;
		}

	}



}

	if ($updcnt>0){
        	$Syorimsg = $updcnt.' 件更新しました。';
//        	$Syorimsg = $updcnt.' 件更新しました。'."m=".$PistrMAILESYOHINUSER_KHN_ID."/r=".$PistrROUMU_KHN_ID;
	}else{
        	$Syorimsg = $rmax . '件中処理対象はありませんでした';
	}



	$AC='';

       	$mailesyohinname    = '';
       	$mailesyohinsuryo = '';
       	$mailesyohinimg01   = '';


	$key_line="x=$sec&NYMD=$XNkyymd&NTIM=$XNkytim&as=$MembID&ss=$SystemID&MAXSEQ13=$Maxseq13&z=$sec$hour$mon$min$mday$year$Ipnam&SYORIMSG=$Syorimsg";
	$Urlnam="mm.php?SC=dsp_roumumailesyohinhassoulist&$key_line";  //登録変更削除完了後の画面へ
	if ($AC == 'AEND') {
		$Urlnam="mm.php?SC=dsp_roumumailesyohinhassoulist&$key_line"; //初期画面へ戻るとき
	}


	$htmlbody .= "<br>\n";
	#$htmlbody .= "正常に処理は終了しました。\n";
	#$htmlbody .= "画面を読み込んでいます。しばらくお待ちください・・・。\n";
	$htmlbody .= "<font color=#CCCCCC>処理を行なっています。しばらくお待ちください・・・。</font>\n";
	$htmlbody .= "              <br>\n";
	#$htmlbody .= "<a href=\"$PCCGINAME_00?SC=DSP_SYSMAINMENU&$key_line\" ><font size=\"4\" color=\"#000099\">・メニューへ戻る</font></a><br>\n";
	#$htmlbody .= "<br>\n";
	#$htmlbody .= "このページは、ここまま閉じて下さい。<br>\n";
	#$htmlbody .= "<input type=\"button\" name=\"Close\" value=\"閉じる\" onClick=javascript:window.close(); \n";
	#$htmlbody .= "style=\"font-family:ＭＳ Ｐゴシック, Osaka;font-size:16pt;color:#000000;border:1 solid #6633FF; background-color:#9966FF; color:#FFFFFF\"\n";
	#$htmlbody .= ">\n";

	$htmlbody .= "	<SCRIPT language=JavaScript>\n";
	$htmlbody .= " <!--\n";
	$htmlbody .= "		document.location.href = '$Urlnam';\n";
	$htmlbody .= "	//-->\n";
	$htmlbody .= "	</SCRIPT>\n";



	$htmlbody .= "<br />\n";
	$htmlbody .= "<br />\n";




	echo $htmlbody ;

?>

<?PHP require_once "phdsp/dsp_forml.php";?>

    <!-- Custom Theme JavaScript Futta -->
    <script src="js/scripts-futta.js"></script>

<!-- Contents End -->

<!-- futta -->

<?PHP require_once "pageFoot.php";?>
