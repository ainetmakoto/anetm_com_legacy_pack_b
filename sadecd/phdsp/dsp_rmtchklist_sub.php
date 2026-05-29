<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4010.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4020.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4025.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4030.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4050.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4052.php"); //HTL_SVSTYPE_KHN

//echo "lib";

$defjavamentautochk = "";

$htmlbody = '';

	$PistrORDERBY  = "  roomdspjyun asc";
	$PistrORDERBY .= " ,room_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_RMT4030_ALLKENSAK($PiobjRDB_Database);
//echo "SQL_CHK_ROM1010_ALLKENSAK";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
	$PistrORDERBY  = "";
	if ($intRet == 0){
		$htmlbody = "登録データはありません<br>\n";
	}else{

		$sthroop=$sth;
		$r=0;
		$chkroopr=0;
		while($ref = mysql_fetch_array($sthroop)) {


       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vroom_khn_id = $ref['room_khn_id'];

                        $Vroomkin   = $ref['roomkin'];
                        $Vroommemo    = $ref['roommemo'];
                        $Vroomname    = $ref['roomname'];
                        $Vroomdspjyun    = $ref['roomdspjyun'];

                        $Vroom_sts    = $ref['sts'];
                        $Vroom_nkyymd = $ref['nkyymd'];
                        $Vroom_nkytim = $ref['nkytim'];
                        $Vroom_trkymd = $ref['trkymd'];
                        $Vroom_trktim = $ref['trktim'];

                        $Vroom_nkydatetime = $Vroom_nkyymd.$Vroom_nkytim;
                        $Vroom_trkdatetime = $Vroom_trkymd.$Vroom_trktim;


			if (strlen($Vroom_nkydatetime)>=14){
				$Vroom_nkydatetime_y = substr($Vroom_nkydatetime,0,4);
				$Vroom_nkydatetime_m = substr($Vroom_nkydatetime,4,2);
				$Vroom_nkydatetime_d = substr($Vroom_nkydatetime,6,2);
				$Vroom_nkydatetime_hh = substr($Vroom_nkydatetime,8,2);
				$Vroom_nkydatetime_mm = substr($Vroom_nkydatetime,11,2);
				$Vroom_nkydatetime_ss = substr($Vroom_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vroom_nkydatetime = $Vroom_nkydatetime_y."/".$Vroom_nkydatetime_m."/".$Vroom_nkydatetime_d." ".$Vroom_nkydatetime_hh.":".$Vroom_nkydatetime_mm;
			}else{
				$Vroom_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vroom_trkdatetime)>=14){
				$Vroom_trkdatetime_y = substr($Vroom_trkdatetime,0,4);
				$Vroom_trkdatetime_m = substr($Vroom_trkdatetime,4,2);
				$Vroom_trkdatetime_d = substr($Vroom_trkdatetime,6,2);
				$Vroom_trkdatetime_hh = substr($Vroom_trkdatetime,8,2);
				$Vroom_trkdatetime_mm = substr($Vroom_trkdatetime,11,2);
				$Vroom_trkdatetime_ss = substr($Vroom_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vroom_trkdatetime = $Vroom_trkdatetime_y."/".$Vroom_trkdatetime_m."/".$Vroom_trkdatetime_d." ".$Vroom_trkdatetime_hh.":".$Vroom_trkdatetime_mm;
			}else{
				$Vroom_trkdatetime = "0000/00/00 00:00";
			}

			$Troommemo=COV_TAGSTR($Vroommemo);
			$Troomname=COV_TAGSTR($Vroomname);




$VFieldsjp=$Vroomname;
$VColname="room".$Vroom_khn_id;
$puthtml='';




			//前回入力データ
			$PistrORDERBY  = "  roomdspjyun asc";
			$PistrORDERBY .= " ,room_khn_id desc";
		        $PistrKENSAK   = "sts = '10' ";
		        $PistrKENSAK  .= " and roumu_khn_id = '$Vroumu_khn_id' ";
		        $PistrKENSAK  .= " and mentechk_khn_id = '$mentechk_khn_ID' ";
		        $PistrKENSAK  .= " and room_khn_id = '$Vroom_khn_id' ";
		//echo "PistrKENSAK=$PistrKENSAK";
		//echo "intRet=$intRet";
		//echo "lib";
			SQL_CHK_RMT4052_ALLKENSAK($PiobjRDB_Database);
		//echo "SQL_CHK_ROM1010_ALLKENSAK";
		//echo "PistrKENSAK=$PistrKENSAK";
		//echo "intRet=$intRet";
			$PistrORDERBY  = "";
			if ($intRet == 0){
				//$htmlbody = "登録データはありません<br>\n";

				$defjavamentautochk .= '$'."('#".$VColname."Check').prop('checked',false);";

			}else{

				$sthchk=$sth;
				while($ref = mysql_fetch_array($sthchk)) {
		       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
		                        $Vroom_khn_id = $ref['room_khn_id'];
				}
				$defjavamentautochk .= '$'."('#".$VColname."Check').prop('checked',true);";
				$defjavamentautochk .= '$'."('#".$VColname."Box').slideToggle(true);";

			}
			//前回入力データ


		//	$puthtml .= "<div class=\"box2\" $divpadding >\n";
			//$puthtml .= "	<label $lblstyle>$VFieldsjp</label>\n";

		//	$valaddteikei= $VFieldsjp."：".$Trkymd." ".$Trktim."に作成した"."定型文";

		//	$teikei_syurui=$VTablename;

		//	require("./phdsp/drp_hosptalteikei.php"); //

		//	$VColnamesel=$VColname."SEL";

			//$puthtml .= "<br>\n";
		//	$puthtml .= "<select id=\"$VColname"."Select\"  name=\"$VColnamesel\" style=\"$VCstyle\" >\n";
		//	$puthtml .= "    ".$teikeioption."\n";
		//	$puthtml .= "</select>\n";
			//$puthtml .= "<br><font color=#cccccc>$spmsg</font><br>\n";
			//$puthtml .= "".$teikeioptionhelp."\n";

			//$puthtml .= "<div>\n";
			//$puthtml .= "<br>\n";


			//$puthtml .= "<br>\n";
			$puthtml .= "<label><input type=\"checkbox\" name=\"$VColname"."Check\" id=\"$VColname"."Check\">$VFieldsjp</label>\n";
			$puthtml .= "<div id=\"$VColname"."Box\"  style=\"display:none;\">\n";

			$puthtml .= "<div class=\"box16\">\n";
//			$puthtml .= "	<label>$VFieldsjp チェック内容</label>\n";
//			$puthtml .= "	<input class=\"form-control\"   placeholder=\"$VCplacholder\" name=\"".$VColname."AddTeikei\" value=\"$valaddteikei\" $boxstyles > <font color=#cccccc>（選択時に表示されます）</font>\n";


//閉じている内容


			$PistrORDERBY  = "  menteblockdspjyun asc";
			//$PistrORDERBY .= " ,room_khn_id desc";
		        $PistrKENSAK   = "sts = '10' ";
		        $PistrKENSAK  .= " and center_khn_id = '$Center_khn_ID' ";
		//echo "PistrKENSAK=$PistrKENSAK";
		//echo "intRet=$intRet";
		//echo "lib";
			SQL_CHK_RMT4020_ALLKENSAK($PiobjRDB_Database);
		//echo "SQL_CHK_ROM1010_ALLKENSAK";
		//echo "PistrKENSAK=$PistrKENSAK";
		//echo "intRet=$intRet";
			$PistrORDERBY  = "";
			if ($intRet == 0){
				$htmlbody = "登録データはありません<br>\n";
			}else{

				$sthchkroop=$sth;
				$r=0;
				while($ref = mysql_fetch_array($sthchkroop)) {

		       			$Vmenteblock_khn_id   = $ref['menteblock_khn_id'];
		                        $Vmenteblockname    = $ref['menteblockname'];
		                        $Vmenteblockdspjyun    = $ref['menteblockdspjyun'];



					$VFieldsjpsub=$Vmenteblockname;
					$VColnamesub="roomsub".$Vroom_khn_id.$Vmenteblock_khn_id;





					//前回入力データ
					$PistrORDERBY  = "  roomdspjyun asc";
					$PistrORDERBY .= " ,room_khn_id desc";
				        $PistrKENSAK   = "sts = '10' ";
				        $PistrKENSAK  .= " and roumu_khn_id = '$Vroumu_khn_id' ";
				        $PistrKENSAK  .= " and mentechk_khn_id = '$mentechk_khn_ID' ";
				        $PistrKENSAK  .= " and menteblock_khn_id = '$Vmenteblock_khn_id' ";
				        $PistrKENSAK  .= " and room_khn_id = '$Vroom_khn_id' ";
				//echo "PistrKENSAK=$PistrKENSAK";
				//echo "intRet=$intRet";
				//echo "lib";
					SQL_CHK_RMT4052_ALLKENSAK($PiobjRDB_Database);
				//echo "SQL_CHK_ROM1010_ALLKENSAK";
				//echo "PistrKENSAK=$PistrKENSAK";
				//echo "intRet=$intRet";
					$PistrORDERBY  = "";
					if ($intRet == 0){
						//$htmlbody = "登録データはありません<br>\n";

						$defjavamentautochk .= '$'."('#".$VColnamesub."Check').prop('checked',false);";

					}else{

						$sthchk=$sth;
						while($ref = mysql_fetch_array($sthchk)) {
				       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
				                        $Vroom_khn_id = $ref['room_khn_id'];
						}
						$defjavamentautochk .= '$'."('#".$VColnamesub."Check').prop('checked',true);";
						$defjavamentautochk .= '$'."('#".$VColnamesub."Box').slideToggle(true);";

					}
					//前回入力データ


					//$puthtml .= "<br>\n";
					$puthtml .= "<label><input type=\"checkbox\" name=\"$VColnamesub"."Check\" id=\"$VColnamesub"."Check\">$VFieldsjpsub</label>\n";
					$puthtml .= "<div id=\"$VColnamesub"."Box\"  style=\"display:none;\">\n";

					$puthtml .= "<div class=\"box14\">\n";
					$puthtml .= "	<label>$VFieldsjpsub チェック内容</label>\n";




					$PistrORDERBY  = "  menteblockchkdspjyun asc";
					//$PistrORDERBY .= " ,room_khn_id desc";
				        $PistrKENSAK   = "sts = '10' ";
				        $PistrKENSAK  .= " and center_khn_id = '$Center_khn_ID' ";
				        $PistrKENSAK  .= " and menteblock_khn_id = '$Vmenteblock_khn_id' ";
				//echo "PistrKENSAK=$PistrKENSAK";
				//echo "intRet=$intRet";
				//echo "lib";
					SQL_CHK_RMT4025_ALLKENSAK($PiobjRDB_Database);
				//echo "SQL_CHK_ROM1010_ALLKENSAK";
				//echo "PistrKENSAK=$PistrKENSAK";
				//echo "intRet=$intRet";
					$PistrORDERBY  = "";
					if ($intRet == 0){
						$htmlbody = "チェックありません<br>\n";
					}else{

						$puthtml .= "<br>\n";
						$sthchkdtlroop=$sth;
						$r=0;
						while($ref = mysql_fetch_array($sthchkdtlroop)) {


							$chkroopr++;

				       			$Vmenteblockchk_khn_id   = $ref['menteblockchk_khn_id'];
				                        $Vmenteblockchkname    = $ref['menteblockchkname'];
				                        $Vmenteblockchkdspjyun    = $ref['menteblockchkdspjyun'];




							$VFieldsjpsubdtl=$Vmenteblockchkname;
							$VColnamesubdtl="roomsubdtl".$Vroom_khn_id.$Vmenteblock_khn_id.$Vmenteblockchk_khn_id;






							//前回入力データ
							$PistrORDERBY  = "  roomdspjyun asc";
							$PistrORDERBY .= " ,room_khn_id desc";
						        $PistrKENSAK   = "sts = '10' ";
						        $PistrKENSAK  .= " and roumu_khn_id = '$Vroumu_khn_id' ";
						        $PistrKENSAK  .= " and mentechk_khn_id = '$mentechk_khn_ID' ";
						        $PistrKENSAK  .= " and menteblock_khn_id = '$Vmenteblock_khn_id' ";
						        $PistrKENSAK  .= " and menteblockchk_khn_id = '$Vmenteblockchk_khn_id' ";
						        $PistrKENSAK  .= " and room_khn_id = '$Vroom_khn_id' ";
						//echo "PistrKENSAK=$PistrKENSAK";
						//echo "intRet=$intRet";
						//echo "lib";
							SQL_CHK_RMT4052_ALLKENSAK($PiobjRDB_Database);
						//echo "SQL_CHK_ROM1010_ALLKENSAK";
						//echo "PistrKENSAK=$PistrKENSAK";
						//echo "intRet=$intRet";
							$PistrORDERBY  = "";
							if ($intRet == 0){
								//$htmlbody = "登録データはありません<br>\n";

								$defjavamentautochk .= '$'."('#".$VColnamesubdtl."Check').prop('checked',false);";

					                        $Vmentechkkekka01 = '';
					                        $Vmentechkimage01 = '';
					                        $Vmentechkmsi_khn_id = '';
								$val='';

							}else{

								$sthchk=$sth;
								while($ref = mysql_fetch_array($sthchk)) {
						       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
						                        $Vroom_khn_id = $ref['room_khn_id'];

						                        $Vmentechkkekka01 = $ref['mentechkkekka01'];
						                        $Vmentechkimage01 = $ref['mentechkimage01'];
						                        $Vmentechkmsi_khn_id = $ref['mentechkmsi_khn_id'];
								}

								$val=$Vmentechkimage01;

								$defjavamentautochk .= '$'."('#".$VColnamesubdtl."Check').prop('checked',true);";
								$defjavamentautochk .= '$'."('#".$VColnamesubdtl."Box').slideToggle(true);";


								$defjavamentautochk .= "$('#roumuchkkakunin_mst_id_".$VColnamesubdtl."Select option').filter(function(index){";
								$defjavamentautochk .= "	return $(this).text() === '$Vmentechkkekka01';";
								$defjavamentautochk .= "}).prop('selected', true);";


							}
							//前回入力データ


							//$puthtml .= "<br>\n";
							$puthtml .= "<label><input type=\"checkbox\" name=\"$VColnamesubdtl"."Check\" id=\"$VColnamesubdtl"."Check\">$VFieldsjpsubdtl</label>\n";
							$puthtml .= "<div id=\"$VColnamesubdtl"."Box\"  style=\"display:none;\">\n";

							$puthtml .= "<div class=\"box2\">\n";
							$puthtml .= "	<label>$VFieldsjpsubdtl チェック内容</label>\n";


							//カメラ
							$puthtml .= "<div class=\"form-group\" $divpadding>\n";
							//$puthtml .= "	<label $lblstyle>$VFieldsjp</label>\n";
							//$puthtml .= "	<input class=\"form-control\" placeholder=\"$VCplacholder\" name=\"$VColname\" value=\"$val\" $boxstyles >\n";

							$puthtml .= "	<label>お写真</label>\n";
							//$puthtml .= "	カメラをタッチして撮影してください<br>\n";
							//$puthtml .= "	<label class=\"ui-btn ui-corner-all\" >\n";
							//$puthtml .= "	<img src=\"images/select_btn300400.png\" width=\"60px\" id=\"photoselimg\">\n";
							//$puthtml .= "		<div id=\"photosel_f_kusuriimg\" >\n";
							//$puthtml .= "			<input type=\"file\" id=\"file_f_kusuriimg\" name=\"f_kusuriimg\" class=\"upimg\"  accept=\"image/jpeg, image/jpg, image/png;capture=camera\" >\n";
							//$puthtml .= "		</div>\n";
							//$puthtml .= "	</label>\n";


							$puthtml .= "<input class=\"form-control\" placeholder=\"hosptal_".$VColnamesubdtl.".jpg\" id=\"".$VColnamesubdtl."\" name=\"".$VColnamesubdtl."\" style=\"$boxstyle_s\"  value=\"$val\">\n";

							$puthtml .= "<div id=\"photoptogress_f_".$VColnamesubdtl."\" class=\"photoptogress\" style=\"visibility:hidden;\">\n";
							$puthtml .= "	<progress id=\"progressBar_f_".$VColnamesubdtl."\" class=\"progressBar\" value=\"0\" max=\"100\" style=\"width:200px;\"></progress>\n";
							$puthtml .= "</div>\n";
							$puthtml .= "<div id=\"photosel_f_".$VColnamesubdtl."\" >\n";
							$puthtml .= "	<label class=\"ui-btn ui-corner-all\" >\n";
							$puthtml .= "	<img src=\"images/select_btn300400.png\" width=\"60px\" id=\"photoselimg_".$VColnamesubdtl."\">\n";
							$puthtml .= "	<input type=\"file\" id=\"file_f_".$VColnamesubdtl."\" name=\"f_".$VColnamesubdtl."\" class=\"upimg\"  accept=\"image/jpeg, image/jpg, image/png;capture=camera\" >\n";
							$puthtml .= "	</label>\n";
							$puthtml .= "</div>\n";
							$puthtml .= "<div id=\"bg_f_".$VColnamesubdtl."\">\n";
							if (strlen($val)>0){
								$pdfimgfile       = $Imagemainpath.$val;   // 画像ファイル名
								$puthtml .= "<img src='".$pdfimgfile."' name='photoimg' id='bgimg' border='1' class='img-thumbnail img-thumbnail-dotted img-rounded-20px' style='visibility:visible'>";
							}
							$puthtml .= "</div>\n";
							$puthtml .= "<input type=\"hidden\" id=\"upload_f_".$VColnamesubdtl."\" name=\"upload_f_".$VColnamesubdtl."\"  value=\"\" >\n";

							$puthtml .= "$VChelpwordmsg</div>\n";
							//カメラ


						//	$puthtml .= "<div class=\"form-group\">\n";
						//	$puthtml .= "	<label>お写真</label>\n";
						//	$puthtml .= "	カメラをタッチして撮影してください<br>\n";
						//	$puthtml .= "	<label class=\"ui-btn ui-corner-all\" >\n";
						//	$puthtml .= "	<img src=\"images/select_btn300400.png\" width=\"60px\" id=\"photoselimg\">\n";
						//	$puthtml .= "		<div id=\"photosel_f_kusuriimg\" >\n";
						//	$puthtml .= "			<input type=\"file\" id=\"file_f_kusuriimg\" name=\"f_kusuriimg\" class=\"upimg\"  accept=\"image/jpeg, image/jpg, image/png;capture=camera\" >\n";
						//	$puthtml .= "		</div>\n";
						//	$puthtml .= "	</label>\n";
						//	$puthtml .= "\n";
						//	$puthtml .= "	<input class=\"form-control inputfocus\" placeholder=\"img01.jpg\" id=\"kusuriimg\" name=\"kusuriimg\" style=\"$boxstyle_s;display:none;\"  value=\"$kusuriimg\" >\n";
						//	$puthtml .= "\n";
						//	$puthtml .= "	<div id=\"photoptogress_f_kusuriimg\" class=\"photoptogress\" style=\"visibility:hidden;\">\n";
						//	$puthtml .= "		<progress id=\"progressBar_f_kusuriimg\" class=\"progressBar\" value=\"0\" max=\"100\" style=\"width:200px;\"></progress>\n";
						//	$puthtml .= "	</div>\n";
						//	$puthtml .= "	<div id=\"bg_f_kusuriimg\">\n";
						//	$puthtml .= "	<img src='$Imagemainpath.$kusuriimg' name='photoimg' id='bgimg' border='1' width='100'  style='visibility:visible'>\n";
						//	$puthtml .= "	</div>\n";
						//	$puthtml .= "	<input type=\"hidden\" id=\"upload_f_kusuriimg\" name=\"upload_f_kusuriimg\"  value=\"\" >\n";
						//	$puthtml .= "\n";
						//	$puthtml .= "<div>\n";



							//確認結果

							$puthtml .= "<div class=\"box6\">\n";
							$puthtml .= "	<label>確認結果</label>\n";
							$puthtml .= "        <select id=\"roumuchkkakunin_mst_id_".$VColnamesubdtl."Select\"  class=\"inputfocus\"  name=\"kakunin_".$VColnamesubdtl."\" style=\"$boxstyle_s\" >\n";
							$puthtml .= $drproumuchkkakuninpickoption;
							$puthtml .= "        </select>\n";
							$puthtml .= "        <br>     \n";
							$puthtml .= $drproumuchkkakuninpickoptionhelp;
							$puthtml .= "</div>\n";

							//確認結果



							$puthtml .= "</div>\n";
							//$puthtml .= "<br>\n";

							$puthtml .= "</div>\n";

							$defjavacol .= '$'."(function() {";
							$defjavacol .= "  ".'$'."('#".$VColnamesubdtl."Check').click(function() {";
							$defjavacol .= '$'."('#".$VColnamesubdtl."Box').slideToggle(this.checked);";
							$defjavacol .= "  });";


							$defjavacol .= "});";

							$defjavacol .= '$'."('#".$VColnamesubdtl."Check').prop('checked',false);";


							$puthtml .= "<br>\n";



							$chkrooprkey="roumu_khn_id_".$chkroopr;
							$htmlbody .= "<input type=\"hidden\" name=\"$chkrooprkey\" value=\"$Vroumu_khn_id\">";


							$chkrooprkey="room_khn_id_".$chkroopr;
							$htmlbody .= "<input type=\"hidden\" name=\"$chkrooprkey\" value=\"$Vroom_khn_id\">";

							$chkrooprkey="menteblock_khn_id_".$chkroopr;
							$htmlbody .= "<input type=\"hidden\" name=\"$chkrooprkey\" value=\"$Vmenteblock_khn_id\">";

							$chkrooprkey="menteblockchk_khn_id_".$chkroopr;
							$htmlbody .= "<input type=\"hidden\" name=\"$chkrooprkey\" value=\"$Vmenteblockchk_khn_id\">";

							$chkrooprkey="mentechkmsi_khn_id_".$chkroopr;
							$htmlbody .= "<input type=\"hidden\" name=\"$chkrooprkey\" value=\"$Vmentechkmsi_khn_id\">";


							$chkrooprkey="roomname_".$chkroopr;
							$htmlbody .= "<input type=\"hidden\" name=\"$chkrooprkey\" value=\"$Vroomname\">";

							$chkrooprkey="menteblockname_".$chkroopr;
							$htmlbody .= "<input type=\"hidden\" name=\"$chkrooprkey\" value=\"$Vmenteblockname\">";

							$chkrooprkey="menteblockchkname_".$chkroopr;
							$htmlbody .= "<input type=\"hidden\" name=\"$chkrooprkey\" value=\"$Vmenteblockchkname\">";





							$chkrooprkey="roomdspjyun_".$chkroopr;
							$htmlbody .= "<input type=\"hidden\" name=\"$chkrooprkey\" value=\"$Vroomdspjyun\">";

							$chkrooprkey="menteblockdspjyun_".$chkroopr;
							$htmlbody .= "<input type=\"hidden\" name=\"$chkrooprkey\" value=\"$Vmenteblockdspjyun\">";

							$chkrooprkey="menteblockchkdspjyun_".$chkroopr;
							$htmlbody .= "<input type=\"hidden\" name=\"$chkrooprkey\" value=\"$Vmenteblockchkdspjyun\">";

						}
					}







					$puthtml .= "</div>\n";
					//$puthtml .= "<br>\n";

					$puthtml .= "</div>\n";

					$defjavacol .= '$'."(function() {";
					$defjavacol .= "  ".'$'."('#".$VColnamesub."Check').click(function() {";
					$defjavacol .= '$'."('#".$VColnamesub."Box').slideToggle(this.checked);";
					$defjavacol .= "  });";


					$defjavacol .= "});";

					$defjavacol .= '$'."('#".$VColnamesub."Check').prop('checked',false);";


					$puthtml .= "<br>\n";



				}
			}

//閉じている内容

			$puthtml .= "</div>\n";
			//$puthtml .= "<br>\n";

			$puthtml .= "</div>\n";
			//$puthtml .= "</div>\n";
			//$puthtml .= "<br>\n";


//			$defjavacol .= '$'."(function() {";
//			#$defjavacol .= "  //セレクトボックスが切り替わったら発動";
//			$defjavacol .= "  ".'$'."('#".$VColname."Select').change(function() {";
//			#$defjavacol .= "    //選択したvalue値を変数に格納";
//			$defjavacol .= "    var val = ".'$'."(this).val();";
//			//$defjavacol .= "    //選択したvalue値をp要素に出力";
//			//$defjavacol .= "    $('p').text(val);";
//			//$defjavacol .= "    alert(val);";
//
//			$defjavacol .= '$'."('#".$VColname."Text').text(val);";
//
//			//値を入れ替える
////				$defjavacol .= '$'."('#".$VColname."Textarea').val(val);";
//
//
//
//			//値を挿入する
//			$defjavacol .= "var sentence = ".'$'."('#".$VColname."Textarea').val();";
//
//			$defjavacol .= "var len      = sentence.length;";
//
//
//
//			$defjavacol .= "var pos      = ".'$'."('#".$VColname."Textarea').prop('selectionStart');";
//
//			$defjavacol .= "var before   = sentence.substr(0, pos);";
//			$defjavacol .= "var word     = val; ";
//			$defjavacol .= "var after    = sentence.substr(pos, len);";
//
//			$defjavacol .= "sentence = before + word + after;";
//
//
//
//			$defjavacol .= '$'."('#".$VColname."Textarea').val( sentence);";
//
//
//			//$defjavacol .= "    doItKensinForm('dsp_hosptalkensinregmain','$kensin_khn_id',val);";
//			$defjavacol .= "  });";
//			$defjavacol .= "});";
//
//
//
			$defjavacol .= '$'."(function() {";
			$defjavacol .= "  ".'$'."('#".$VColname."Check').click(function() {";
			$defjavacol .= '$'."('#".$VColname."Box').slideToggle(this.checked);";
			$defjavacol .= "  });";


			$defjavacol .= "});";


//			//$defjavacol .= '$'."('#".$VColname."Box').slideToggle(('#".$VColname."Check').prop('checked'));";
//
			$defjavacol .= '$'."('#".$VColname."Check').prop('checked',false);";

			$puthtml .= "<br>\n";
//			$puthtml .= "<textarea name=\"$VColname\"  id=\"".$VColname."Textarea\" cols=\"$VTextcol\" rows=\"$VTextrow\">";
//			$puthtml .= "$val";
//			$puthtml .= "</textarea>\n";
//
//			$puthtml .= "$VChelpwordmsg</div>\n";
//

$htmlbody .= $puthtml;

		}
	}


$htmlbody .= "<input type=\"hidden\" name=\"chkrooprmax\" value=\"$chkroopr\">";


echo $htmlbody;

$htmlbody = "<br>\n";
/*
$htmlbody .= "本予・・・・本日の予約数<br>\n";
$htmlbody .= "本設室・・・本日の全室数（空き室＋予約数）<br>\n";
$htmlbody .= "明予・・・・明日の予約数<br>\n";
$htmlbody .= "明設室・・・明日の全室数全室数（空き室＋予約数）<br>\n";
$htmlbody .= "２予・・・・２ヶ月の予約数<br>\n";
$htmlbody .= "２設室・・・２ヶ月の全室数（空き室＋予約数）<br>\n";
$htmlbody .= "<br>\n";
$htmlbody .= "昨実・・・・昨日の予約数<br>\n";

echo $htmlbody;
*/

?>

