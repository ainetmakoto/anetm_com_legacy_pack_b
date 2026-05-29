<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2010.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_SVSTYPE_KHN

//echo "lib";

$htmlbody = '';


$htmlbodyclender = '';

//選択中日付スタイル
$LC_Clender_sel_style=' style="background-color:rgba(145,10,130,0.3);" ';
//日曜日日付スタイル
$LC_Clender_sun_style=' style="background-color:rgba(255,153,143,0.3);"  ';
//土曜日日付スタイル
$LC_Clender_sat_style=' style="background-color:rgba(153,204,255,0.3);"  ';
//それ以外日付スタイル
$LC_Clender_oth_style=' style="background-color:#f0f0f0;"  ';

$yotei_oncolor='#ff0000';
$yotei_defcolor='#ffffff';
$jisseki_oncolor='#0000ff';
$jisseki_defcolor='#ffffff';

//とある日付のデータを取得します。
//日別データは、オーダーテーブルを日付で抽出してループ表示します。
//$Symdtime = $symd." ".'00:00';
$Symdtime = $symd." ".'09:00';
//$Eymdtime = $symd." ".'23:59';
$symdymdp = date("Y/m/d", strtotime("$symd 1 day"  ));
//$Eymdtime = $symdymdp." ".'23:59';
$Eymdtime = $symdymdp." ".'08:59';


//勤務の遅刻許容
$strglaytime='15';
//勤務の退社許容
$endglaytime='15';

require("phdsp/sub_syuttaikinkousuinit.php"); //

//前月の締め
$wkop_staymd=substr(date("Ymd", strtotime("$symd -1 month"  )),0,6).$roumu_simebi; //'20190428';
//当月の締め
$wkop_endymd=substr(date("Ymd", strtotime("$symd -0 month"  )),0,6).$roumu_simebi; //'20190528';

$syosutenketa=2;

//echo "wkop_staymd = @".$wkop_staymd."@\n";
//echo "wkop_endymd = @".$wkop_endymd."@\n";



if (strlen($yymd)>0 ){
    
}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
}
require("phdsp/sub_syuttaikinkousuinit.php"); //


	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,user_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	$PistrORDERBY='';
	SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
		$htmlbody = "登録データはありません<br>\n";
	}else{


		$defjavacolerrchk = "<script>";
		//$defjavacolerrchk .= '$'."(function() {";


		$sthroop=$sth;
		$r=0;
		$colr=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vuser_khn_id = $ref['user_khn_id'];

                        //$Vusersuryo   = $ref['usersuryo'];
                        //$Vusername    = $ref['username'];


			$Vwkopnamesei = $ref['wkopnamesei'];
			$Vwkopnamemei = $ref['wkopnamemei'];
			$Vwkopnameseikana = $ref['wkopnameseikana'];
			$Vwkopnamemeikana = $ref['wkopnamemeikana'];
			$Vwkopjtelno = $ref['wkopjtelno'];
			$Vwkophtelno = $ref['wkophtelno'];
			$Vwkopemail = $ref['wkopemail'];
			$Vwkopzip = $ref['wkopzip'];
			$Vwkopadr1 = $ref['wkopadr1'];
			$Vwkopadr2 = $ref['wkopadr2'];
			$Vwkopadr3 = $ref['wkopadr3'];
			$Vwkopnyusyaymd = $ref['wkopnyusyaymd'];
			$Vwkoppin = $ref['wkoppin'];
			$Vwkopkosujyogen = $ref['wkopkosujyogen'];
			$Vwkopkosujyogentuki = $ref['wkopkosujyogentuki'];
			$Vwkopkosujyogenweek = $ref['wkopkosujyogenweek'];
			$Vwkopjyukihon = $ref['wkopjyukihon'];
			$Vwkopjyujikangai = $ref['wkopjyujikangai'];
			$Vwkopjyusinya = $ref['wkopjyusinya'];
			$Vwkopjyujikyu = $ref['wkopjyujikyu'];
			$Vwkopjyujikangaijikan = $ref['wkopjyujikangaijikan'];
			$Vwkopjyujikangaikaisu = $ref['wkopjyujikangaikaisu'];
			$Vwkopjyusinyajikan = $ref['wkopjyusinyajikan'];
			$Vwkopjyusinyakaisu = $ref['wkopjyusinyakaisu'];
			$Vwkopkoutuhi = $ref['wkopkoutuhi'];
			$Vwkopyuukyu = $ref['wkopyuukyu'];
			$Vwkopyuukyukin = $ref['wkopyuukyukin'];
			$Vwkopyuukyukinkaisu = $ref['wkopyuukyukinkaisu'];
			$Vwkopyuukyukinjikan = $ref['wkopyuukyukinjikan'];
			$Vwkoppatjikyu = $ref['wkoppatjikyu'];
			$Vwkoppatjikangai = $ref['wkoppatjikangai'];
			$Vwkoppatsinya = $ref['wkoppatsinya'];
			$Vwkopmailebairitu = $ref['wkopmailebairitu'];
			$Vwkoprollscok = $ref['wkoprollscok'];
			$Vwkoprollscupd = $ref['wkoprollscupd'];
			$Vwkoprollkintaiupd = $ref['wkoprollkintaiupd'];
			$Vwkoprolltisoupd = $ref['wkoprolltisoupd'];
			$Vwkoprollteateupd = $ref['wkoprollteateupd'];
			$Vwkoprolljyugyoupd = $ref['wkoprolljyugyoupd'];
			$Vwkoprollooiriupd = $ref['wkoprollooiriupd'];
			$Vwkoprollkyuryoupd = $ref['wkoprollkyuryoupd'];
			$Vwkoprollmaileupd = $ref['wkoprollmaileupd'];
			$Vwkoprollscsyokai = $ref['wkoprollscsyokai'];
			$Vwkoprollmailesyokai = $ref['wkoprollmailesyokai'];
			$Vupdworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
			$Vupdworkplaceop_opname = $ref['updworkplaceop_opname'];
			$Vupdworkplaceop_ymd = $ref['updworkplaceop_ymd'];
			$Vupdworkplaceop_tim = $ref['updworkplaceop_tim'];


                        $Vuser_sts    = $ref['sts'];
                        $Vuser_nkyymd = $ref['nkyymd'];
                        $Vuser_nkytim = $ref['nkytim'];
                        $Vuser_trkymd = $ref['trkymd'];
                        $Vuser_trktim = $ref['trktim'];




			$colr++;

                     	$rom_user_khn_id["$colr"] = $Vuser_khn_id;
                     	$rom_simei["$colr"] = $Vwkopnamesei." ".$Vwkopnamemei;

                     	$rom_koutuhi["$colr"]  = $Vwkopkoutuhi;

                     	$rom_jyujikyu["$colr"] = $Vwkopjyujikyu;
                     	$rom_jyusinya["$colr"] = $Vwkopjyusinya;
                     	$rom_jyukihon["$colr"] = $Vwkopjyukihon;
                     	$rom_jyujikangai["$colr"] = $Vwkopjyujikangai;

                     	$rom_patjikyu["$colr"] = $Vwkoppatjikyu;
                     	$rom_patsinya["$colr"] = $Vwkoppatsinya;
                     	$rom_patjikangai["$colr"] = $Vwkoppatjikangai;



			//当月の締め日までの合計工数
                     	$rom_sumkousu["$colr"] = 0;
			$PistrSELECT = "sum(kinmukousu) as sumkinmukousu";
		        $PistrKENSAK   = "sts = '10' ";
		        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
		        $PistrKENSAK  .= " and user_khn_id = '$Vuser_khn_id' ";
		        $PistrKENSAK  .= " and staymd > '$wkop_staymd' ";
		        $PistrKENSAK  .= " and endymd <= '$wkop_endymd' ";
		//echo "PistrKENSAK=$PistrKENSAK";
		//echo "intRet=$intRet";
		//echo "lib";
			SQL_CHK_ROM1020_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 0){
			}else{
				$ref = mysql_fetch_array($sth);
				$Vsumkinmukousu = $ref['sumkinmukousu'];
	                     	$rom_sumkousu["$colr"] = floor( $Vsumkinmukousu * pow( 10 , $syosutenketa ) ) / pow( 10 , $syosutenketa ) ;
			}

			//当日から６０日間
			//$daycnt = 0;
			//$week = array("日", "月", "火", "水", "木", "金", "土");
			//$daystrweek= date("w", strtotime("+".$daycnt." day"  ));
			//$month = date('M', strtotime("+".$daycnt." day"  ));


			$week = array("日", "月", "火", "水", "木", "金", "土");
			$daystrweek= date("w", strtotime("$yymd"  ));
			$month = date('M', strtotime("$yymd"  ));

			//日付 ///

			//$daystrfull= date("Y/m/d", strtotime("+".$daycnt." day"  ));
			//$daystrmd= date("m/d", strtotime("+".$daycnt." day"  ));
			//$daystrd= date("j", strtotime("+".$daycnt." day"  ));
			//$daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
			//$daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
			//$daystrweek= date("w", strtotime("+".$daycnt." day"  ));


			$daystrfull= date("Y/m/d", strtotime("$yymd"  ));
			$daystrmd= date("m/d", strtotime("$yymd"  ));
			$daystrd= date("j", strtotime("$yymd"  ));
			$daystrparam= date("Ymd", strtotime("$yymd"  ));
			$daystrday= date("Y/m/d", strtotime("$yymd"  ));
			$daystrweek= date("w", strtotime("$yymd"  ));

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


			//if ($colr == 1){
			//	$htmlbodyclender .= "                                            <th  $clender_style>\n";
			//	$htmlbodyclender .= "                                            $daystrmd\n";
			//	$htmlbodyclender .= "                                            </th>\n";
			//}


			$VVschduleschdule_khn_id  = '';
			$VVschduleymd = '';
			$VVschdulefromtim = '';
			$VVschduletotim = '';
			$VVworkplaceop_khn_id = '';
			$VVsimei = '';
			$VVupdworkplaceop_khn_id = '';
			$VVupdworkplaceop_opname = '';
			$VVupdworkplaceop_ymd = '';
			$VVupdworkplaceop_tim = '';



			$PistrKENSAK = "schduleymd='$daystrparam'";
			$PistrKENSAK .= " and user_khn_id='$Vuser_khn_id'";
		        $PistrKENSAK .= " and roumu_khn_id = '$roumu_khn_id' ";
			$PistrKENSAK .= " and sts='10'";
			SQL_CHK_ROM2010_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 0){
			//該当なし
			}else{
			//該当あり

				$ref = mysql_fetch_array($sth);
	       			//$roumu_khn_id = $ref['roumu_khn_id'];
			       	$VVschdulename = $ref['schdulename'];
			       	//$schdulesuryo = $ref['schdulesuryo'];
			       	//$schduleimg01 = $ref['schduleimg01'];

				$VVschduleschdule_khn_id = $ref['schdule_khn_id'];
				$VVschduleymd = $ref['schduleymd'];
				$VVschdulefromtim = $ref['schdulefromtim'];
				$VVschduletotim = $ref['schduletotim'];
				$VVworkplaceop_khn_id = $ref['workplaceop_khn_id'];
				$VVsimei = $ref['simei'];
				$VVupdworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
				$VVupdworkplaceop_opname = $ref['updworkplaceop_opname'];
				$VVupdworkplaceop_ymd = $ref['updworkplaceop_ymd'];
				$VVupdworkplaceop_tim = $ref['updworkplaceop_tim'];



			}


                     	$rom_schdule_schdule_khn_id["$colr"] = $VVschduleschdule_khn_id;
                     	$rom_schdule_ymd["$colr"] = $daystrparam;
                     	$rom_schdule_ymdmd["$colr"] = $daystrmd;
                     	$rom_schdule_simei["$colr"] = $Vwkopnamesei." ".$Vwkopnamemei;
                     	$rom_schdule_user_khn_id["$colr"] = $Vuser_khn_id;
                     	$rom_schdule_fromtim["$colr"] = $VVschdulefromtim;
                     	$rom_schdule_totim["$colr"] = $VVschduletotim;
                     	$rom_schdule_rechit["$colr"] = $intRet;

			
			$rom_schdule_fromymd["$colr"] = $daystrnowtou;
                     	$rom_schdule_fromymdfull["$colr"] = $daystrnowfulltou;
			if ($rom_schdule_totim["$colr"] > $rom_schdule_fromtim["$colr"]){
			//同日内
	                     	$rom_schdule_toymd["$colr"] = $daystrnowtou;
	                     	$rom_schdule_toymdfull["$colr"] = $daystrnowfulltou;
			}else{
			//日付をまたがる
	                     	$rom_schdule_toymd["$colr"] = $daystrnowyoku;
	                     	$rom_schdule_toymdfull["$colr"] = $daystrnowfullyoku;
			}



			$VVworkplaceop_khn_id = '';
			$VVsyuttaikin_khn_id = '';
			$VVsimei = '';
			$VVsyuttaikinymd = '';
			$VVsyuttaikinyukujitu = '';
			$VVstaymd = '';
			$VVstatim = '';
			$VVstatyu = '';
			$VVendymd = '';
			$VVendtim = '';
			$VVendtyu = '';
			$VVkinmukousu = '';
			$VVkihonkyu = '';
			$VVjikangai = '';
			$VVsinya = '';
			$VVooiri = '';
			$VVtokubetu = '';
			$VVkoutuhi = '';
			$VVupdworkplaceop_khn_id = '';
			$VVupdworkplaceop_opname = '';
			$VVupdworkplaceop_ymd = '';
			$VVupdworkplaceop_tim = '';

			/*
			//デフォルト値
			$VVstaymd = $daystrnowtou;
			if ($rom_schdule_totim["$colr"] > $rom_schdule_fromtim["$colr"]){
			//同日内
	                     	$VVendymd = $daystrnowtou;
			}else{
			//日付をまたがる
	                     	$VVendymd = $daystrnowyoku;
			}
			//デフォルト値
			*/


			$PistrORDERBY  = "  roumu_khn_id desc";
			$PistrORDERBY .= " ,syuttaikin_khn_id desc";
		        $PistrKENSAK   = "sts = '10' ";
			$PistrKENSAK  .= " and staymd='$daystrparam'";
		        $PistrKENSAK  .= " and roumu_khn_id = '$Vroumu_khn_id' ";
			$PistrKENSAK  .= " and user_khn_id='$Vuser_khn_id'";
		//echo "PistrKENSAK=$PistrKENSAK";
		//echo "intRet=$intRet";
		//echo "lib";
			SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
		//echo "SQL_CHK_ROM1010_ALLKENSAK";
		//echo "PistrKENSAK=$PistrKENSAK";
		//echo "intRet=$intRet";
			$PistrORDERBY='';

			if ($intRet == 0){
			//該当なし
			}else{
			//該当あり

				$ref = mysql_fetch_array($sth);
	       			//$roumu_khn_id = $ref['roumu_khn_id'];
			   //    	$VVschdulename = $ref['schdulename'];
			       	//$schdulesuryo = $ref['schdulesuryo'];
			       	//$schduleimg01 = $ref['schduleimg01'];

				//$VVschduleschdule_khn_id = $ref['schdule_khn_id'];
				//$VVschduleymd = $ref['schduleymd'];
				//$VVschdulefromtim = $ref['schdulefromtim'];
				//$VVschduletotim = $ref['schduletotim'];
				//$VVworkplaceop_khn_id = $ref['workplaceop_khn_id'];
				//$VVsimei = $ref['simei'];
				//$VVupdworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
				//$VVupdworkplaceop_opname = $ref['updworkplaceop_opname'];
				//$VVupdworkplaceop_ymd = $ref['updworkplaceop_ymd'];
				//$VVupdworkplaceop_tim = $ref['updworkplaceop_tim'];




				$VVsyuttaikin_khn_id = $ref['syuttaikin_khn_id'];
				$VVworkplaceop_khn_id = $ref['workplaceop_khn_id'];
				$VVsimei = $ref['simei'];
				$VVsyuttaikinymd = $ref['syuttaikinymd'];
				$VVsyuttaikinyukujitu = $ref['syuttaikinyukujitu'];
				$VVstaymd = $ref['staymd'];
				$VVstatim = $ref['statim'];
				$VVstatyu = $ref['statyu'];
				$VVendymd = $ref['endymd'];
				$VVendtim = $ref['endtim'];
				$VVendtyu = $ref['endtyu'];
				$VVkinmukousu = $ref['kinmukousu'];
				$VVkihonkyu = $ref['kihonkyu'];
				$VVjikangai = $ref['jikangai'];
				$VVsinya = $ref['sinya'];
				$VVooiri = $ref['ooiri'];
				$VVtokubetu = $ref['tokubetu'];
				$VVkoutuhi = $ref['koutuhi'];
				$VVupdworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
				$VVupdworkplaceop_opname = $ref['updworkplaceop_opname'];
				$VVupdworkplaceop_ymd = $ref['updworkplaceop_ymd'];
				$VVupdworkplaceop_tim = $ref['updworkplaceop_tim'];



	                        $Vsyuttaikin_sts    = $ref['sts'];
	                        $Vsyuttaikin_nkyymd = $ref['nkyymd'];
	                        $Vsyuttaikin_nkytim = $ref['nkytim'];
	                        $Vsyuttaikin_trkymd = $ref['trkymd'];
	                        $Vsyuttaikin_trktim = $ref['trktim'];

	                        $Vsyuttaikin_nkydatetime = $Vsyuttaikin_nkyymd.$Vsyuttaikin_nkytim;
	                        $Vsyuttaikin_trkdatetime = $Vsyuttaikin_trkymd.$Vsyuttaikin_trktim;


				if (strlen($Vsyuttaikin_nkydatetime)>=14){
					$Vsyuttaikin_nkydatetime_y = substr($Vsyuttaikin_nkydatetime,0,4);
					$Vsyuttaikin_nkydatetime_m = substr($Vsyuttaikin_nkydatetime,4,2);
					$Vsyuttaikin_nkydatetime_d = substr($Vsyuttaikin_nkydatetime,6,2);
					$Vsyuttaikin_nkydatetime_hh = substr($Vsyuttaikin_nkydatetime,8,2);
					$Vsyuttaikin_nkydatetime_mm = substr($Vsyuttaikin_nkydatetime,11,2);
					$Vsyuttaikin_nkydatetime_ss = substr($Vsyuttaikin_nkydatetime,14,2);
					//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
					$Vsyuttaikin_nkydatetime = $Vsyuttaikin_nkydatetime_y."/".$Vsyuttaikin_nkydatetime_m."/".$Vsyuttaikin_nkydatetime_d." ".$Vsyuttaikin_nkydatetime_hh.":".$Vsyuttaikin_nkydatetime_mm;
				}else{
					$Vsyuttaikin_nkydatetime = "0000/00/00 00:00";
				}

				if (strlen($Vsyuttaikin_trkdatetime)>=14){
					$Vsyuttaikin_trkdatetime_y = substr($Vsyuttaikin_trkdatetime,0,4);
					$Vsyuttaikin_trkdatetime_m = substr($Vsyuttaikin_trkdatetime,4,2);
					$Vsyuttaikin_trkdatetime_d = substr($Vsyuttaikin_trkdatetime,6,2);
					$Vsyuttaikin_trkdatetime_hh = substr($Vsyuttaikin_trkdatetime,8,2);
					$Vsyuttaikin_trkdatetime_mm = substr($Vsyuttaikin_trkdatetime,11,2);
					$Vsyuttaikin_trkdatetime_ss = substr($Vsyuttaikin_trkdatetime,14,2);
					//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
					$Vsyuttaikin_trkdatetime = $Vsyuttaikin_trkdatetime_y."/".$Vsyuttaikin_trkdatetime_m."/".$Vsyuttaikin_trkdatetime_d." ".$Vsyuttaikin_trkdatetime_hh.":".$Vsyuttaikin_trkdatetime_mm;
				}else{
					$Vsyuttaikin_trkdatetime = "0000/00/00 00:00";
				}

				$Tsyuttaikinname=COV_TAGSTR($Vsyuttaikinname);


				if (strlen($VVstaymd)>=8){
					$Vsyuttaikin_staymd_m = substr($VVstaymd,4,2);
					$Vsyuttaikin_staymd_d = substr($VVstaymd,6,2);
					$Vsyuttaikin_staymd = $Vsyuttaikin_trkdatetime_m."/".$Vsyuttaikin_trkdatetime_d;
				}else{
					$Vsyuttaikin_staymd = "00/00";
				}




			}
//echo "	$VVsimei VVsyuttaikin_khn_id = $VVsyuttaikin_khn_id<br>\n";

                     	$rom_syuttaikin_syuttaikin_khn_id["$colr"]   = $VVsyuttaikin_khn_id;
                     	$rom_syuttaikin_syuttaikinymd["$colr"]       = $VVsyuttaikinymd;
                     	$rom_syuttaikin_syuttaikinyukujitu["$colr"]  = $VVsyuttaikinyukujitu;
                     	$rom_syuttaikin_staymd["$colr"]              = $VVstaymd;
                     	$rom_syuttaikin_statim["$colr"]              = $VVstatim;
                     	$rom_syuttaikin_statyu["$colr"]              = $VVstatyu;
                     	$rom_syuttaikin_endymd["$colr"]              = $VVendymd;
                     	$rom_syuttaikin_endtim["$colr"]              = $VVendtim;
                     	$rom_syuttaikin_endtyu["$colr"]              = $VVendtyu;
                     	$rom_syuttaikin_user_khn_id["$colr"]         = $Vuser_khn_id;
                     	$rom_syuttaikin_kinmukousu["$colr"]          = $VVkinmukousu;
                     	$rom_syuttaikin_kihonkyu["$colr"]            = $VVkihonkyu;
                     	$rom_syuttaikin_jikangai["$colr"]            = $VVjikangai;
                     	$rom_syuttaikin_sinya["$colr"]               = $VVsinya;
                     	$rom_syuttaikin_ooiri["$colr"]               = $VVooiri;
                     	$rom_syuttaikin_tokubetu["$colr"]            = $VVtokubetu;
                     	$rom_syuttaikin_koutuhi["$colr"]             = $VVkoutuhi;
                     	$rom_syuttaikin_rechit["$colr"]      = $intRet;

//echo "$colr	$VVsimei  = ".$rom_syuttaikin_syuttaikin_khn_id["$colr"]."<br>\n";

			if (strlen(trim( $rom_syuttaikin_staymd["$colr"] ))>=8){
				$Vsyuttaikin_staymd_y = substr($rom_syuttaikin_staymd["$colr"],0,4);
				$Vsyuttaikin_staymd_m = substr($rom_syuttaikin_staymd["$colr"],4,2);
				$Vsyuttaikin_staymd_d = substr($rom_syuttaikin_staymd["$colr"],6,2);
	                     	$rom_syuttaikin_staymdfull["$colr"] = $Vsyuttaikin_staymd_y."/".$Vsyuttaikin_staymd_m."/".$Vsyuttaikin_staymd_d;
			}else{
				$rom_syuttaikin_staymdfull["$colr"] = "0000/00/00";
			}


			if (strlen(trim( $rom_syuttaikin_endymd["$colr"] ))>=8){
				$Vsyuttaikin_endymd_y = substr($rom_syuttaikin_endymd["$colr"],0,4);
				$Vsyuttaikin_endymd_m = substr($rom_syuttaikin_endymd["$colr"],4,2);
				$Vsyuttaikin_endymd_d = substr($rom_syuttaikin_endymd["$colr"],6,2);
	                     	$rom_syuttaikin_endymdfull["$colr"] = $Vsyuttaikin_endymd_y."/".$Vsyuttaikin_endymd_m."/".$Vsyuttaikin_endymd_d;
			}else{
				$rom_syuttaikin_endymdfull["$colr"] = "0000/00/00";
			}

			//日付 ////


		}
		$colrmax = $colr;

	}


	$htmlbody .= "<input type=\"hidden\" name=\"daystrnowtou\" value=\"$daystrnowtou\" >\n";
	$htmlbody .= "<input type=\"hidden\" name=\"daystrnowyoku\" value=\"$daystrnowyoku\" >\n";


$defsstyle = "";

$defsstyle .= "<style>\n";
//$defsstyle .= ".boxdrag{width:120px;height:20px;border:1px solid #000;text-align:center;}\n";
$defsstyle .= ".boxdrag{width:80px;height:20px;border:1px solid #000;text-align:center;}\n";
$defsstyle .= "#dragbox1{background-color:red;}\n";
$defsstyle .= "#dragbox2{background-color:yellow;}\n";
$defsstyle .= "#dragbox3{background-color:DodgerBlue;}\n";
$defsstyle .= "#dragtable1{width:150px;height:150px;color:#000;text-align:left;";
$defsstyle .= "border:1px solid #000;background-color:BlanchedAlmond;}\n";
$defsstyle .= "</style>\n";

//$selectstyle="width:120px;";
$selectstyle="width:100%;-webkit-appearance:none;-moz-appearance:none;appearance:none;border: none;";



		$htmlbody .= "                            <div class=\"table-responsive\">\n";
		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
		$htmlbody .= "                                    <thead>\n";
		$htmlbody .= "                                        <tr>\n";
		//$htmlbody .= "                                            <th></th>\n";
		//$htmlbody .= "                                            <th>出退勤日付</th>\n";
		$htmlbody .= "                                            <th>氏名（姓名）</th>\n";
		$htmlbody .= "                                            <th>IN</th>\n";
		$htmlbody .= "                                            <th>OUT</th>\n";
		$htmlbody .= "                                            <th>勤務時間</th>\n";
		$htmlbody .= "                                            <th>基本給</th>\n";
		$htmlbody .= "                                            <th>時間外手当</th>\n";
		$htmlbody .= "                                            <th>深夜手当</th>\n";
		$htmlbody .= "                                            <th>大入り</th>\n";
		$htmlbody .= "                                            <th>特別手当</th>\n";
		$htmlbody .= "                                            <th>交通費</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

//echo "test 620<br>\n";

		$schdulecolrr=0;

		$colr=0;
		while ($colr < $colrmax) {
			$colr++;


			$schdulecolrr++;


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";

			$htmlbody .= "                                          <th class=\"blank\">\n";
	                //$htmlbody .= $rom_user_khn_id["$colr"] ."\n";
	                $htmlbody .= $rom_simei["$colr"] ."<br>\n";

			//当月の締め日までの合計工数
	                $htmlbody .= $rom_sumkousu["$colr"] ."\n";

			$htmlbody .= "                                          \n";
			$htmlbody .= "                                          </th>\n";


                     	$Vwkopkoutuhi = $rom_koutuhi["$colr"]  ;

                     	$Vwkopjyujikyu = $rom_jyujikyu["$colr"] ;
                     	$Vwkopjyusinya = $rom_jyusinya["$colr"] ;
                     	$Vwkopjyukihon = $rom_jyukihon["$colr"] ;
                     	$Vwkopjyujikangai = $rom_jyujikangai["$colr"] ;

                     	$Vwkoppatjikyu = $rom_patjikyu["$colr"] ;
                     	$Vwkoppatsinya = $rom_patsinya["$colr"] ;
                     	$Vwkoppatjikangai = $rom_patjikangai["$colr"] ;


			$VVschduleschdule_khn_id = $rom_schdule_schdule_khn_id["$colr"];
			$daystrparam = $rom_schdule_ymd["$colr"];
			$daystrmd = $rom_schdule_ymdmd["$colr"];

			$VVschdule_simei = $rom_schdule_simei["$colr"];
			$VVschdule_user_khn_id = $rom_schdule_user_khn_id["$colr"];
			$VVschdule_fromtim = $rom_schdule_fromtim["$colr"];
			$VVschdule_totim = $rom_schdule_totim["$colr"];
			$VVschdule_intRet = $rom_schdule_rechit["$colr"];

			$VVsyuttaikinsyuttaikin_khn_id    = $rom_syuttaikin_syuttaikin_khn_id["$colr"];
			$VVsyuttaikinymd                  = $rom_syuttaikin_syuttaikinymd["$colr"];
			$VVsyuttaikinyukujitu             = $rom_syuttaikin_syuttaikinyukujitu["$colr"];
			$VVsyuttaikin_staymd              = $rom_syuttaikin_staymd["$colr"];
			$VVsyuttaikin_statim              = $rom_syuttaikin_statim["$colr"];
			$VVsyuttaikin_statyu              = $rom_syuttaikin_statyu["$colr"];
			$VVsyuttaikin_endymd              = $rom_syuttaikin_endymd["$colr"];
			$VVsyuttaikin_endtim              = $rom_syuttaikin_endtim["$colr"];
			$VVsyuttaikin_endtyu              = $rom_syuttaikin_endtyu["$colr"];
			$VVsyuttaikin_user_khn_id         = $rom_syuttaikin_user_khn_id["$colr"];
			$VVsyuttaikin_kinmukousu          = $rom_syuttaikin_kinmukousu["$colr"];
			$VVsyuttaikin_kihonkyu            = $rom_syuttaikin_kihonkyu["$colr"];
			$VVsyuttaikin_jikangai            = $rom_syuttaikin_jikangai["$colr"];
			$VVsyuttaikin_sinya               = $rom_syuttaikin_sinya["$colr"];
			$VVsyuttaikin_ooiri               = $rom_syuttaikin_ooiri["$colr"];
			$VVsyuttaikin_tokubetu            = $rom_syuttaikin_tokubetu["$colr"];
			$VVsyuttaikin_koutuhi             = $rom_syuttaikin_koutuhi["$colr"];
			$VVsyuttaikin_intRet              = $rom_syuttaikin_rechit["$colr"];

			//$htmlbody .= "                                            <td>$VVstaymd\n";
			//$htmlbody .= "						</td>\n";
		//	$htmlbody .= "                                            <td class=\"center\">\n";
		//	$htmlbody .= "						$VVsimei\n";
		//	$htmlbody .= "						</td>\n";

//echo "table $colr	$VVsimei  = ".$rom_syuttaikin_syuttaikin_khn_id["$colr"]."<br>\n";
//echo "table VVsyuttaikin_intRet $VVsyuttaikin_intRet ".$rom_syuttaikin_rechit["$colr"]."<br>\n";
//echo "table VVschdule_intRet $VVschdule_intRet ".$rom_schdule_rechit["$colr"]."<br>\n";


//出勤時間IN
			$htmlbody .= "                                            <td class=\"center\">\n";

///

			$prm_jyukihon = $Vwkopjyukihon;
			$prm_patjikyu = $Vwkoppatjikyu;

			$prm_jyujikangai = $Vwkopjyujikangai;
			$prm_patjikangai = $Vwkoppatjikangai;


			$prm_jyusinya = $Vwkopjyusinya;
			$prm_patsinya = $Vwkoppatsinya;


			$prm_syuttaikin_staymd = $VVsyuttaikin_staymd;
			$prm_syuttaikin_statim = $VVsyuttaikin_statim;
			$prm_syuttaikin_endymd = $VVsyuttaikin_endymd;
			$prm_syuttaikin_endtim = $VVsyuttaikin_endtim;
			//////////$VVsyuttaikin_kinmukousu          = $rom_syuttaikin_kinmukousu["$colr"];
			$prm_syuttaikin_kihonkyu  = $VVsyuttaikin_kihonkyu;
			$prm_syuttaikin_jikangai  = $VVsyuttaikin_jikangai;
			$prm_syuttaikin_sinya     = $VVsyuttaikin_sinya;


			$prm_schdule_fromtim        = $rom_schdule_fromtim["$colr"];
			$prm_schdule_fromymd        = $rom_schdule_fromymd["$colr"];
			$prm_schdule_fromymdfull    = $rom_schdule_fromymdfull["$colr"];
			$prm_schdule_totim          = $rom_schdule_totim["$colr"];
			$prm_schdule_toymd          = $rom_schdule_toymd["$colr"];
			$prm_schdule_toymdfull      = $rom_schdule_toymdfull["$colr"];
			$prm_syuttaikin_fromtim     = $VVsyuttaikin_statim; //$rom_syuttaikin_fromtim["$colr"];
			$prm_syuttaikin_fromymd     = $VVsyuttaikin_staymd; //$rom_syuttaikin_fromymd["$colr"];
			$prm_syuttaikin_fromymdfull = $rom_syuttaikin_fromymdfull["$colr"];
			$prm_syuttaikin_totim       = $VVsyuttaikin_endtim; //$rom_syuttaikin_totim["$colr"];
			$prm_syuttaikin_toymd       = $VVsyuttaikin_endymd; //$rom_syuttaikin_toymd["$colr"];
			$prm_syuttaikin_toymdfull   = $rom_syuttaikin_toymdfull["$colr"];
			$prm_syuttaikin_rechit      = $rom_syuttaikin_rechit["$colr"];
			require("phdsp/sub_syuttaikinkousu.php"); //


			////////////////////////////////////////////////////////////////////////////////////

			$schdulehai='schdule_'.$schdulecolrr;
			$schduleidhai='schduleid_'.$schdulecolrr;
			$schdulenamehai='schdulename_'.$schdulecolrr;


//rom_schdule_ymd
////////////
			$Vuser_khn_id=$rom_user_khn_id["$colr"];
			$VColkhnid=$rom_syuttaikin_syuttaikin_khn_id["$colr"];
			$VColkhnname=$rom_simei["$colr"]." ".$rom_schdule_ymdmd["$colr"];

			$VRecdataid="syuttaikin_". $Vuser_khn_id."_".$rom_schdule_ymd["$colr"]."_".$rom_syuttaikin_rechit["$colr"];

//echo "table $colr	$VVsimei  = ".$rom_syuttaikin_syuttaikin_khn_id["$colr"]."<br>\n";

			$htmlbody .= "<input type=\"hidden\" name=\"$schdulehai\" value=\"$VRecdataid\" >\n";
			$htmlbody .= "<input type=\"hidden\" name=\"$schduleidhai\" value=\"$VColkhnid\" >\n";
			$htmlbody .= "<input type=\"hidden\" name=\"$schdulenamehai\" value=\"$VColkhnname\" >\n";


////////
			$VColname    = "syuttaikinymd_". $colr;
			$VColnameval = $rom_schdule_ymd["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "syuttaikinyukujitu_". $colr;
			$VColnameval = $rom_schdule_syuttaikinyukujitu["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "syuttaikin_staymd_". $colr;
			$VColnameval = $rom_syuttaikin_staymd["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "syuttaikin_endymd_". $colr;
			$VColnameval = $rom_syuttaikin_endymd["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "syuttaikin_rechit_". $colr;
			$VColnameval = $rom_syuttaikin_rechit["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "syuttaikin_kinmukousu_". $colr;
			$VColnameval = $rom_syuttaikin_kinmukousu["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "syuttaikin_kihonkyu_". $colr;
			$VColnameval = $rom_syuttaikin_kihonkyu["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "syuttaikin_jikangai_". $colr;
			$VColnameval = $rom_syuttaikin_jikangai["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "syuttaikin_sinya_". $colr;
			$VColnameval = $rom_syuttaikin_sinya["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";




			$VColname    = "simei_". $colr;
			$VColnameval = $rom_simei["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";


			$VColname    = "koutuhi_". $colr;
			$VColnameval = $rom_koutuhi["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "jyujikyu_". $colr;
			$VColnameval = $rom_jyujikyu["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "jyusinya_". $colr;
			$VColnameval = $rom_jyusinya["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "jyukihon_". $colr;
			$VColnameval = $rom_jyukihon["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "jyujikangai_". $colr;
			$VColnameval = $rom_jyujikangai["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "patjikyu_". $colr;
			$VColnameval = $rom_patjikyu["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "patsinya_". $colr;
			$VColnameval = $rom_patsinya["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "patjikangai_". $colr;
			$VColnameval = $rom_patjikangai["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";




//予定の時刻を下部に記述する（デフォルトは灰色）

$schdule_inymdtime = '';
$syuttaikin_inymdtime = '';
$yoteiinstyle="color:#cccccc;";
$yoteiindtl ='';
$yoteioutdtl ='';
$yoteiindtlmk ='';
$yoteioutdtlmk ='';
if (strlen(trim($VVschdule_fromtim))>2){

	$schdule_inymdtime = $rom_schdule_fromymd["$colr"]."".$VVschdule_fromtim;
	$syuttaikin_inymdtime = $prm_syuttaikin_fromymd."".$prm_syuttaikin_fromtim;

	$yoteiindtl = $VVschdule_fromtim;

	if (strlen(trim($syuttaikin_inymdtime))>10){
	//出社あり
		if ($syuttaikin_inymdtime.":00" > $schdule_inymdtime.":00" ){
		//現在時刻が予定の時刻を超えていたら遅刻
			$yoteiinstyle="color:#ff0000;";
			$yoteiindtlmk ='遅';
		}else{
		//大丈夫
			$yoteiinstyle="color:#00ff00;";
			$yoteiindtlmk ='出';
		}








		$schdule_outymdtime = '';
		$syuttaikin_outymdtime = '';
		$yoteioutstyle="color:#cccccc;";
		$yoteioutdtl ='';
		$yoteioutdtlmk ='';
		if (strlen(trim($VVschdule_totim))>2){

			$schdule_outymdtime = $rom_schdule_toymd["$colr"]."".$VVschdule_totim;
			$syuttaikin_outymdtime = $prm_syuttaikin_toymd."".$prm_syuttaikin_totim;

			$yoteioutdtl = $VVschdule_totim;


			if (strlen(trim($syuttaikin_outymdtime))>10){
			//出社あり
				if ($trkymd.$trktim > $schdule_outymdtime.":".$endglaytime ){
				//現在時刻が予定の時刻を超えていたら残業
					$yoteioutstyle="color:#6fa19e;";
					$yoteioutdtlmk ='残退';
				}else{
				//大丈夫
					$yoteioutstyle="color:#00ff00;";
					$yoteioutdtlmk ='退';
				}
			}else{
			//まだ出社ナシ

				if ($trkymd.$trktim > $schdule_outymdtime.":".$endglaytime ){
				//現在時刻が予定の時刻を超えていたら残業
					$yoteioutstyle="color:#6fa19e;";
					$yoteioutdtlmk ='残勤';
				}else{
				//まだ大丈夫
					$yoteioutstyle="color:#00ff00;";
					$yoteioutdtlmk ='勤';
				}

			}

		}





	}else{
	//まだ出社ナシ

		if ($trkymd.$trktim >= $schdule_inymdtime.":00" ){
		//現在時刻が予定の時刻を超えていたら遅刻
			$yoteiinstyle="color:#ff0000;";
			$yoteiindtlmk ='遅';
		}else{
		//まだ大丈夫
			$yoteiindtlmk ='予';
		}



		

		$yoteioutstyle="color:#cccccc;";
		$yoteioutdtl ='';
		$yoteioutdtlmk ='';
		if (strlen(trim($VVschdule_totim))>2){

			$schdule_outymdtime = $rom_schdule_toymd["$colr"]."".$VVschdule_totim;
			$syuttaikin_outymdtime = $prm_syuttaikin_toymd."".$prm_syuttaikin_totim;

			$yoteioutdtl = $VVschdule_totim;


			if (strlen(trim($syuttaikin_outymdtime))>2){
			//出社あり

				//ありえない
				/*
				if ($trkymd.$trktim > $schdule_outymdtime.":00" ){
				//現在時刻が予定の時刻を超えていたら残業
					$yoteioutstyle="color:#6fa19e;";
					$yoteioutdtlmk ='残';
				}else{
				//大丈夫
					$yoteioutstyle="color:#00ff00;";
					$yoteioutdtlmk ='退';
				}
				*/
				//ありえない


				$yoteioutdtlmk ='予';

			}else{
			//まだ出社ナシ

				if ($trkymd.$trktim > $schdule_outymdtime.":00" ){
				//現在時刻が予定の時刻を超えていたら残業
					$yoteioutstyle="color:#ff0000;";
					$yoteiindtlmk ='欠';
					$yoteioutdtlmk ='欠';
				}else{
				//まだ大丈夫
					$yoteioutdtlmk ='予';
				}

			}
			

		}





	}
}




			$VColname="drptimehh_statim_". $colr;



			//$drptimehh=$rom_schdule_fromtim["$colr"]["$daycnt"];
			//$val=$drptimehh;
			$val=$valhh_fromtim;
			$drptimehh=$val;
		//Dropdown

			$VCdropdownlist="drp_roumudrptimehhpick";

			require("phdsp/drp_subcolname.php"); //



			$VColname="drptimemm_statim_". $colr;

			$htmlbody .= ":";

			$val=$valmm_fromtim;
			$drptimemm=$val;

			$VCdropdownlist="drp_roumudrptimemmpick";

			require("phdsp/drp_subcolname.php"); //




				$defjavacolerrchk .= '$'."(function() {";
				$defjavacolerrchk .= "  ".'$'."('#"."drptimehh_statim_". $colr."Select').change(function() {";
				//$defjavacolerrchk .= "    var val = ".'$'."(this).val();";
				//$defjavacolerrchk .= "   alert('aaa');";
				//$defjavacolerrchk .= "    '$'"."(this).val('00');";
				$defjavacolerrchk .= "    ".'$'."('#".$VColname."Select').val('00');";
				$defjavacolerrchk .= "  });";
				$defjavacolerrchk .= "});";

//出勤時間IN





			$htmlbody .= "						<br>\n";
			$htmlbody .= "						<span style=\"$yoteiinstyle\">$yoteiindtl $yoteiindtlmk</span>\n";

//			$htmlbody .= "						$VVstatim\n";
			$htmlbody .= "						</td>\n";



//出勤時間OUT
			$htmlbody .= "                                            <td class=\"center\">\n";


			$VColname="drptimehh_endtim_". $colr;



			//$drptimehh=$rom_schdule_fromtim["$colr"]["$daycnt"];
			//$val=$drptimehh;
			$val=$valhh_totim;
			$drptimehh=$val;
		//Dropdown

			$VCdropdownlist="drp_roumudrptimehhpick";

			require("phdsp/drp_subcolname.php"); //



			$VColname="drptimemm_endtim_". $colr;

			$htmlbody .= ":";

			$val=$valmm_totim;
			$drptimemm=$val;

			$VCdropdownlist="drp_roumudrptimemmpick";

			require("phdsp/drp_subcolname.php"); //




				$defjavacolerrchk .= '$'."(function() {";
				$defjavacolerrchk .= "  ".'$'."('#"."drptimehh_endtim_". $colr."Select').change(function() {";
				//$defjavacolerrchk .= "    var val = ".'$'."(this).val();";
				//$defjavacolerrchk .= "   alert('aaa');";
				//$defjavacolerrchk .= "    '$'"."(this).val('00');";
				$defjavacolerrchk .= "    ".'$'."('#".$VColname."Select').val('00');";
				$defjavacolerrchk .= "  });";
				$defjavacolerrchk .= "});";


			$htmlbody .= "						<br>\n";
			$htmlbody .= "						<span style=\"$yoteioutstyle\">$yoteioutdtl $yoteioutdtlmk</span>\n";

//			$htmlbody .= "						$VVendtim\n";
			$htmlbody .= "						</td>\n";

//出勤時間OUT

////////////////////////////



			$htmlbody .= "                                            <td class=\"center\">\n";


			$htmlbody .= "						$VVkinmukousu\n";


			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";



			$htmlbody .= "						$VVkihonkyudsp\n";
			$htmlbody .= "						</td>\n";


/*
                     	$Vwkopkoutuhi = $rom_koutuhi["$colr"]  ;

                     	$Vwkopjyujikyu = $rom_jyujikyu["$colr"] ;
                     	$Vwkopjyusinya = $rom_jyusinya["$colr"] ;
                     	$Vwkopjyukihon = $rom_jyukihon["$colr"] ;
                     	$Vwkopjyujikangai = $rom_jyujikangai["$colr"] ;

                     	$Vwkoppatjikyu = $rom_patjikyu["$colr"] ;
                     	$Vwkoppatsinya = $rom_patsinya["$colr"] ;
                     	$Vwkoppatjikangai = $rom_patjikangai["$colr"] ;

			$VVsyuttaikin_kinmukousu          = $rom_syuttaikin_kinmukousu["$colr"];
			$VVsyuttaikin_kihonkyu            = $rom_syuttaikin_kihonkyu["$colr"];
			$VVsyuttaikin_jikangai            = $rom_syuttaikin_jikangai["$colr"];
			$VVsyuttaikin_sinya               = $rom_syuttaikin_sinya["$colr"];
			$VVsyuttaikin_ooiri               = $rom_syuttaikin_ooiri["$colr"];
			$VVsyuttaikin_tokubetu            = $rom_syuttaikin_tokubetu["$colr"];
			$VVsyuttaikin_koutuhi             = $rom_syuttaikin_koutuhi["$colr"];
*/



			$htmlbody .= "                                            <td class=\"center\">\n";

/*
			$VColname="drpjikangai_". $rom_user_khn_id["$colr"];
			//$val=$drptimehh;
			$val=$valhh_totim;
			$drptimehh=$val;
		//Dropdown

			$VCdropdownlist="drp_roumudrpjikangai";

			require("phdsp/drp_subcolname.php"); //
*/



			$htmlbody .= "						$VVjikangaidsp\n";
			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVsinyadsp\n";
			$htmlbody .= "						</td>\n";


//大入り
			$htmlbody .= "                                            <td class=\"center\">\n";

			$VColname="drpooirikin_". $colr;
			$val=$VVsyuttaikin_ooiri;
			$ooirikin=$val;

			$VCdropdownlist="drp_roumuooiri";

			require("phdsp/drp_subcolname.php"); //

			//$htmlbody .= "						$VVooiri\n";

			$htmlbody .= "						</td>\n";

//大入り




//特別
			$htmlbody .= "                                            <td class=\"center\">\n";


			$VColname="drptokubetukin_". $colr;
			$val=$VVsyuttaikin_tokubetu;
			$tokubetukin=$val;

			$VCdropdownlist="drp_roumutokubetu";

			require("phdsp/drp_subcolname.php"); //

//			$htmlbody .= "						$VVtokubetu\n";

			$htmlbody .= "						</td>\n";
//特別



//交通費
			$htmlbody .= "                                            <td class=\"center\">\n";

			$VColname="drpkoutuhikin_". $colr;
			$val=$VVsyuttaikin_koutuhi;
			$koutuhikin=$val;

			$VCdropdownlist="drp_roumukoutuhi";

			require("phdsp/drp_subcolname.php"); //


//			$htmlbody .= "						$VVkoutuhi\n";
			$htmlbody .= "						</td>\n";
//交通費



		}


		$htmlbody .= "                                    </tbody>\n";
		$htmlbody .= "                                </table>\n";
		$htmlbody .= "\n";
		$htmlbody .= "                        </div>\n";





	$htmlbody .= "<input type=\"hidden\" name=\"schdulecolrrmax\" value=\"$schdulecolrr\" >\n";


	//$defjavacolerrchk .= "});";
	$defjavacolerrchk .= "</script>";



/*

		$htmlbody .= "                            <div class=\"table-responsive\">\n";
		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
		$htmlbody .= "                                    <thead>\n";
		$htmlbody .= "                                        <tr>\n";
		//$htmlbody .= "                                            <th></th>\n";
		$htmlbody .= "                                            <th>出退勤日付</th>\n";
		$htmlbody .= "                                            <th>氏名（姓名）</th>\n";
		$htmlbody .= "                                            <th>IN</th>\n";
		$htmlbody .= "                                            <th>OUT</th>\n";
		$htmlbody .= "                                            <th>勤務時間</th>\n";
		$htmlbody .= "                                            <th>基本給</th>\n";
		$htmlbody .= "                                            <th>時間外手当</th>\n";
		$htmlbody .= "                                            <th>深夜手当</th>\n";
		$htmlbody .= "                                            <th>大入り</th>\n";
		$htmlbody .= "                                            <th>特別手当</th>\n";
		$htmlbody .= "                                            <th>交通費</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vsyuttaikin_khn_id = $ref['syuttaikin_khn_id'];

                        //$Vsyuttaikinsuryo   = $ref['syuttaikinsuryo'];
                        //$Vsyuttaikinname    = $ref['syuttaikinname'];


			$VVworkplaceop_khn_id = $ref['workplaceop_khn_id'];
			$VVsimei = $ref['simei'];
			$VVsyuttaikinymd = $ref['syuttaikinymd'];
			$VVsyuttaikinyukujitu = $ref['syuttaikinyukujitu'];
			$VVstaymd = $ref['staymd'];
			$VVstatim = $ref['statim'];
			$VVstatyu = $ref['statyu'];
			$VVendymd = $ref['endymd'];
			$VVendtim = $ref['endtim'];
			$VVendtyu = $ref['endtyu'];
			$VVkinmukousu = $ref['kinmukousu'];
			$VVkihonkyu = $ref['kihonkyu'];
			$VVjikangai = $ref['jikangai'];
			$VVsinya = $ref['sinya'];
			$VVooiri = $ref['ooiri'];
			$VVtokubetu = $ref['tokubetu'];
			$VVkoutuhi = $ref['koutuhi'];
			$VVupdworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
			$VVupdworkplaceop_opname = $ref['updworkplaceop_opname'];
			$VVupdworkplaceop_ymd = $ref['updworkplaceop_ymd'];
			$VVupdworkplaceop_tim = $ref['updworkplaceop_tim'];



                        $Vsyuttaikin_sts    = $ref['sts'];
                        $Vsyuttaikin_nkyymd = $ref['nkyymd'];
                        $Vsyuttaikin_nkytim = $ref['nkytim'];
                        $Vsyuttaikin_trkymd = $ref['trkymd'];
                        $Vsyuttaikin_trktim = $ref['trktim'];

                        $Vsyuttaikin_nkydatetime = $Vsyuttaikin_nkyymd.$Vsyuttaikin_nkytim;
                        $Vsyuttaikin_trkdatetime = $Vsyuttaikin_trkymd.$Vsyuttaikin_trktim;


			if (strlen($Vsyuttaikin_nkydatetime)>=14){
				$Vsyuttaikin_nkydatetime_y = substr($Vsyuttaikin_nkydatetime,0,4);
				$Vsyuttaikin_nkydatetime_m = substr($Vsyuttaikin_nkydatetime,4,2);
				$Vsyuttaikin_nkydatetime_d = substr($Vsyuttaikin_nkydatetime,6,2);
				$Vsyuttaikin_nkydatetime_hh = substr($Vsyuttaikin_nkydatetime,8,2);
				$Vsyuttaikin_nkydatetime_mm = substr($Vsyuttaikin_nkydatetime,11,2);
				$Vsyuttaikin_nkydatetime_ss = substr($Vsyuttaikin_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vsyuttaikin_nkydatetime = $Vsyuttaikin_nkydatetime_y."/".$Vsyuttaikin_nkydatetime_m."/".$Vsyuttaikin_nkydatetime_d." ".$Vsyuttaikin_nkydatetime_hh.":".$Vsyuttaikin_nkydatetime_mm;
			}else{
				$Vsyuttaikin_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vsyuttaikin_trkdatetime)>=14){
				$Vsyuttaikin_trkdatetime_y = substr($Vsyuttaikin_trkdatetime,0,4);
				$Vsyuttaikin_trkdatetime_m = substr($Vsyuttaikin_trkdatetime,4,2);
				$Vsyuttaikin_trkdatetime_d = substr($Vsyuttaikin_trkdatetime,6,2);
				$Vsyuttaikin_trkdatetime_hh = substr($Vsyuttaikin_trkdatetime,8,2);
				$Vsyuttaikin_trkdatetime_mm = substr($Vsyuttaikin_trkdatetime,11,2);
				$Vsyuttaikin_trkdatetime_ss = substr($Vsyuttaikin_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vsyuttaikin_trkdatetime = $Vsyuttaikin_trkdatetime_y."/".$Vsyuttaikin_trkdatetime_m."/".$Vsyuttaikin_trkdatetime_d." ".$Vsyuttaikin_trkdatetime_hh.":".$Vsyuttaikin_trkdatetime_mm;
			}else{
				$Vsyuttaikin_trkdatetime = "0000/00/00 00:00";
			}

			$Tsyuttaikinname=COV_TAGSTR($Vsyuttaikinname);


			if (strlen($VVstaymd)>=8){
				$Vsyuttaikin_staymd_m = substr($VVstaymd,4,2);
				$Vsyuttaikin_staymd_d = substr($VVstaymd,6,2);
				$Vsyuttaikin_staymd = $Vsyuttaikin_trkdatetime_m."/".$Vsyuttaikin_trkdatetime_d;
			}else{
				$Vsyuttaikin_staymd = "00/00";
			}



			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			//$htmlbody .= "                                          <td>\n";
			//$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_roumusyuttaikinreg','$Vsyuttaikin_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			//$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$VVstaymd\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVsimei\n";
			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVstatim\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVendtim\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVkinmukousu\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVkihonkyu\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVjikangai\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVsinya\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVooiri\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVtokubetu\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVkoutuhi\n";
			$htmlbody .= "						</td>\n";



//			$htmlbody .= "                                            <td class=\"center\">\n";
//			$htmlbody .= "						$Vsyuttaikin_sts\n";
//			$htmlbody .= "						</td>\n";

//			$htmlbody .= "                                            <td class=\"center\">\n";
//			$htmlbody .= "					        $Vsyuttaikin_nkydatetime\n";
//			$htmlbody .= "						</td>\n";
//			$htmlbody .= "                                            <td class=\"center\">\n";
//			$htmlbody .= "					        $Vsyuttaikin_trkdatetime\n";
//			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                        </tr>\n";
			$htmlbody .= "\n";
			$htmlbody .= "\n";
			$htmlbody .= "\n";


		}

		$htmlbody .= "                                    </tbody>\n";
		$htmlbody .= "                                </table>\n";
		$htmlbody .= "\n";
		$htmlbody .= "                        </div>\n";

*/


echo $htmlbody;

echo $defjavacolerrchk ;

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

