<?PHP


//出勤状態によって、処理対象の日付の条件を変えます
//出勤中かどうかのチェック ///////////////////////////////////////////

		//必ず、前日の前日、前日から当日の２パターンのみ
		//それ以外は管理画面からのリカバリをしてもらうこと

$misyutu=0; //未処理出勤 0:なし 1:出勤中あり 
$zensyutu=0; //前日出勤 0:未 1:出勤中 2:出勤して退勤済み
$tousyutu=0; //当日出勤 0:未 1:出勤中 2:出勤して退勤済み

$syuttaiflg = 0; //0:未処理 1:出勤処理 2:退勤処理

			$staymd = '';
			$statim = '';
			$statyu = '';
			$endymd = '';
			$endtim = '';
			$endtyu = '';

			$VVmi_staymdlist='';

			$VVmi_syuttaikinymd = '';
			$VVmi_syuttaikinyukujitu = '';
			$VVmi_staymd = '';
			$VVmi_statim = '';
			$VVmi_statyu = '';
			$VVmi_endymd = '';
			$VVmi_endtim = '';
			$VVmi_endtyu = '';

			$VVzen_syuttaikinymd = '';
			$VVzen_syuttaikinyukujitu = '';
			$VVzen_staymd = '';
			$VVzen_statim = '';
			$VVzen_statyu = '';
			$VVzen_endymd = '';
			$VVzen_endtim = '';
			$VVzen_endtyu = '';

			$VVtou_syuttaikinymd = '';
			$VVtou_syuttaikinyukujitu = '';
			$VVtou_staymd = '';
			$VVtou_statim = '';
			$VVtou_statyu = '';
			$VVtou_endymd = '';
			$VVtou_endtim = '';
			$VVtou_endtyu = '';

//未処理の出勤状態があるか？


			$PistrORDERBY  = "  roumu_khn_id desc";
			$PistrORDERBY .= " ,syuttaikin_khn_id desc";
		        $PistrKENSAK   = "sts = '10' ";
			$PistrKENSAK  .= " and staymd>'00000000'";
			$PistrKENSAK  .= " and statim>'00:00'";
			$PistrKENSAK  .= " and endymd=''";
			$PistrKENSAK  .= " and endtim=''";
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

		//必ず、前日の前日、前日から当日の２パターンのみ
		//それ以外は管理画面からのリカバリをしてもらうこと


			if ($intRet == 0){
			//該当なし
			//出勤可能


			}else{
			//該当あり
			//出勤中なので退勤

				$sthmiroop=$sth;
				while($ref = mysql_fetch_array($sthmiroop)) {

					$VVmi_syuttaikinymd = $ref['syuttaikinymd'];
					$VVmi_syuttaikinyukujitu = $ref['syuttaikinyukujitu'];
					$VVmi_staymd = $ref['staymd'];
					$VVmi_statim = $ref['statim'];
					$VVmi_statyu = $ref['statyu'];
					$VVmi_endymd = $ref['endymd'];
					$VVmi_endtim = $ref['endtim'];
					$VVmi_endtyu = $ref['endtyu'];

					if (strlen(trim($VVmi_staymdlist))>0){
						$VVmi_staymdlist .= ",".$VVmi_staymd;
					}else{
						$VVmi_staymdlist .= $VVmi_staymd;
					}

				}

			}










//前日の出勤状態はどうか？

			$PistrORDERBY  = "  roumu_khn_id desc";
			$PistrORDERBY .= " ,syuttaikin_khn_id desc";
		        $PistrKENSAK   = "sts = '10' ";
			$PistrKENSAK  .= " and staymd='$daystrnowzen'";
			$PistrKENSAK  .= " and statim>='00:00'";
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

		//必ず、前日の前日、前日から当日の２パターンのみ
		//それ以外は管理画面からのリカバリをしてもらうこと


			if ($intRet == 0){
			//該当なし
			//出勤可能
//前日の出勤は処理済み

//$Toastopmsg='出勤できます';
//
				$zensyutu=0; //前日出勤 0:未 1:出勤中 2:出勤して退勤済み

			}else{
			//該当あり
			//出勤中なので退勤


				$zensyutu=1; //前日出勤 0:未 1:出勤中 2:出勤して退勤済み

				$ref = mysql_fetch_array($sth);


				$VVzen_syuttaikin_khn_id = $ref['syuttaikin_khn_id'];

				$VVzen_syuttaikinymd = $ref['syuttaikinymd'];
				$VVzen_syuttaikinyukujitu = $ref['syuttaikinyukujitu'];
				$VVzen_staymd = $ref['staymd'];
				$VVzen_statim = $ref['statim'];
				$VVzen_statyu = $ref['statyu'];
				$VVzen_endymd = $ref['endymd'];
				$VVzen_endtim = $ref['endtim'];
				$VVzen_endtyu = $ref['endtyu'];


				if (strlen(trim($VVzen_endymd)) == 5 || strlen(trim($VVzen_endtim)) == 5 ){

					$zensyutu=2; //前日出勤 0:未 1:出勤中 2:出勤して退勤済み

				}else{

					$zensyutu=1; //前日出勤 0:未 1:出勤中 2:出勤して退勤済み
				}


			}








//当日の出勤状態はどうか？

			$PistrORDERBY  = "  roumu_khn_id desc";
			$PistrORDERBY .= " ,syuttaikin_khn_id desc";
		        $PistrKENSAK   = "sts = '10' ";
			$PistrKENSAK  .= " and staymd='$daystrnowtou'";
			$PistrKENSAK  .= " and statim>='00:00'";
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

		//必ず、前日の前日、前日から当日の２パターンのみ
		//それ以外は管理画面からのリカバリをしてもらうこと


			if ($intRet == 0){
			//該当なし
			//出勤可能
//当日の出勤は処理済み

//$Toastopmsg='出勤できます';
//
				$tousyutu=0; //当日出勤 0:未 1:出勤中 2:出勤して退勤済み
			}else{
			//該当あり
			//出勤中なので退勤


				$tousyutu=1; //当日出勤 0:未 1:出勤中 2:出勤して退勤済み

				$ref = mysql_fetch_array($sth);

				$VVtou_syuttaikin_khn_id = $ref['syuttaikin_khn_id'];

				$VVtou_syuttaikinymd = $ref['syuttaikinymd'];
				$VVtou_syuttaikinyukujitu = $ref['syuttaikinyukujitu'];
				$VVtou_staymd = $ref['staymd'];
				$VVtou_statim = $ref['statim'];
				$VVtou_statyu = $ref['statyu'];
				$VVtou_endymd = $ref['endymd'];
				$VVtou_endtim = $ref['endtim'];
				$VVtou_endtyu = $ref['endtyu'];


				if (strlen(trim($VVtou_endymd)) == 5 || strlen(trim($VVtou_endtim)) == 5 ){

					$tousyutu=2; //当日出勤 0:未 1:出勤中 2:出勤して退勤済み


				}else{

					$tousyutu=1; //当日出勤 0:未 1:出勤中 2:出勤して退勤済み


					$staymd = $VVtou_staymd;
					$statim = $VVtou_statim;
					$statyu = $VVtou_statyu;
					$endymd = $VVtou_endymd;
					$endtim = $VVtou_endtim;
					$endtyu = $VVtou_endtyu;
				}


			}



			if ($zensyutu == 1){
			//前日から出勤していてまだ勤務中



				if ($tousyutu == 1){
				//ありえない

					//エラーのある出勤状態（退勤し忘れ）
					//管理画面での確認を促します



				}else if ($tousyutu == 2){
				//本日は勤務終了

					//処理済み


				}else{
				//前日からの出勤から～退勤する

					$syuttaiflg = 2; //0:未処理 1:出勤処理 2:退勤処理

					//前日にします
					$yymd = $daystrnowzen;

					$syuttaikin_khn_ID = $VVzen_syuttaikin_khn_id;

					$staymd = $VVzen_staymd;
					$statim = $VVzen_statim;
					$statyu = $VVzen_statyu;
					$endymd = $yymd;
					$endtim = $nowtime;
					$endtyu = '';


				}


			}else {
			//前日からの出勤中はない


				//当日にします
				$yymd = $daystrnowtou;

				if ($tousyutu == 1){

				//当日からの出勤から～退勤する

					$syuttaiflg = 2; //0:未処理 1:出勤処理 2:退勤処理

					$syuttaikin_khn_ID = $VVtou_syuttaikin_khn_id;

					$staymd = $VVtou_staymd;
					$statim = $VVtou_statim;
					$statyu = $VVtou_statyu;
					$endymd = $yymd;
					$endtim = $nowtime;
					$endtyu = '';



				}else if ($tousyutu == 2){
				//本日は勤務終了

					//処理済み
				}else{
				//当日の出勤扱い


					$syuttaiflg = 1; //0:未処理 1:出勤処理 2:退勤処理

					$syuttaikin_khn_ID = '';

					$staymd = $yymd;
					$statim = $nowtime;
					$statyu = '';
					$endymd = '';
					$endtim = '';
					$endtyu = '';

				}
			}



//出勤中かどうかのチェック ///////////////////////////////////////////



//基準日が変わったかもしれないので、再初期化
require("phdsp/sub_syuttaikinkousuinit.php"); //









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
			$PistrKENSAK='';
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


?>