<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";
require_once("./phdsp/func_string.php"); //ストリング関数

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_RESERV_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_RESERV_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

//20180716
$PCSQLPATH=LB_SQLPATH;
$hki=$roumu_khn_id;
require("phdsp/chk_roumudtl.php");

$javablinkarray='';
//20180716


$htmlbody = '';


$Vroumu_khn_id=$roumu_khn_id;


$Vhki=$Vroumu_khn_id;

$htl_reserv["$Vhki"] = 0;
$htl_suryo["$Vhki"] = 0;



//20180722
$daystrnoww= date("w", strtotime("$yymd"  ));  //曜日 20180202
//20180722



	//ここで、勤怠  のサービス IDをチェックする
	$PistrORDERBY  = "";
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$Vroumu_khn_id."'";
	SQL_CHK_ROM1040_ALLKENSAK($PiobjRDB_Database);
	$sthtype = $sth;

	if ($intRet == 0){
		$htmlbody = "登録データはありません<br>\n";
	}else{


		$htmlbody .= "                            <div class=\"table-responsive\">\n";
//		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" >\n";
		$htmlbody .= "                                    <thead>\n";


//20180716		$htmlbody .= "                                        <tr>\n";
//20180716		$htmlbody .= "                                            <th></th>\n";




		$sthtype=$sth;
		$colr=0;
		while($ref = mysql_fetch_array($sthtype)) {
			
			$colr++;


		       	$Vsvstype_khn_id = $ref['svstype_khn_id'];
             		$Vsvstypesuryo = $ref['svstypesuryo'] ;
             		$Vsvstypename  = $ref['svstypename'] ;

			$Tsvstypename=COV_TAGSTR($Vsvstypename);

			$Vsvstype = $Vsvstype_khn_id;


                     	$htl_svstype["$colr"] = $Vsvstype;

                     	$htl_reserv["$colr"]["$Vsvstype"] = 0;
                     	$htl_suryo["$colr"]["$Vsvstype"] = $Vsvstypesuryo;
			$htl_svstype_khn_id["$colr"]["$Vsvstype"] = $Vsvstype_khn_id;  //20180716 add
			$htl_svstypename["$colr"]["$Vsvstype"] = $Tsvstypename;  //20180716 add
                     	$htl_svstype_suryo["$Vsvstype"] = $Vsvstypesuryo;  //20180716 add


//20180716			$htmlbody .= "                                            <th>$Tsvstypename</th>\n";



			///予め集計する
			$PistrORDERBY  = "  roumu_khn_id desc";
			$PistrORDERBY .= " ,reserv_khn_id desc";

		        //$PistrKENSAK   = " sts='10' ";
			 $PistrKENSAK = "sts in ( '10','15','17','20','22','50' )";
		        //$PistrKENSAK   .= " and concat(nkyymd,nkytim) <= '$PistrENKYYMDTIME' ";
		        $PistrKENSAK   .= " and user_khn_id <> '0000000000' ";
		        $PistrKENSAK   .= " and svstype_khn_id = '$Vsvstype_khn_id' ";
		        //$PistrKENSAK   .= " and svstime_khn_id = '$svstime_khn_id' ";
		        $PistrKENSAK   .= " and strymd = '$yymd' ";


			SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
			$okyaku = $intRet;



		        //$PistrKENSAK   = " sts='10' ";
			 $PistrKENSAK = "sts in ( '10','15','17','20','22','50' )";
		        //$PistrKENSAK   .= " and concat(nkyymd,nkytim) <= '$PistrENKYYMDTIME' ";
		        $PistrKENSAK   .= " and user_khn_id = '0000000000' ";
		        $PistrKENSAK   .= " and svstype_khn_id = '$Vsvstype_khn_id' ";
		        //$PistrKENSAK   .= " and svstime_khn_id = '$svstime_khn_id' ";
		        $PistrKENSAK   .= " and strymd = '$yymd' ";


			SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
			$kanri = $intRet;

			$allyoyaku=$okyaku+$kanri;
			///予め集計する


			$htl_svstype_kanri["$Vsvstype"]=$kanri;  //20180716 add
			$htl_svstype_reserv["$Vsvstype"]=$okyaku;  //20180716 add
			$htl_svstype_allyoyaku["$Vsvstype"]=$allyoyaku;  //20180716 add





		}
		$colrmax = $colr;


//20180716		$htmlbody .= "                                            <th>済/合計</th>\n";
//20180716		$htmlbody .= "                                        </tr>\n";


//20180716 add
		$htmlbody .= "                                        <tr>\n";
		$htmlbody .= "                                            <th>プラン</th>\n";
		$htmlbody .= "                                            <th>予約</th>\n";
		$htmlbody .= "                                        </tr>\n";
//20180716 add


		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";




		//ここで、勤怠  のサービス IDをチェックする
		$PistrORDERBY  = "";
		$PistrKENSAK = "sts = '10' ";
		$PistrKENSAK .= "and roumu_khn_id = '".$Vroumu_khn_id."'";
		SQL_CHK_ROM1030_ALLKENSAK($PiobjRDB_Database);
		$sthtime = $sth;
		if ($intRet == 0){
		//
			$htmlbody = "登録データはありません<br>\n";
		}else{
		//



			$sthtimeroop=$sth;
			$r=0;
			while($ref = mysql_fetch_array($sthtimeroop)) {




			       	$Vsvstime_khn_id = $ref['svstime_khn_id'];
	             		$Vsvstimename  = $ref['svstimename'] ;
	             		$Vsvstimekbn   = $ref['svstimekbn'] ;
	             		$Vsvstimeprice = $ref['svstimeprice'] ;
	             		$Vsvsdtl       = $ref['svsdtl'] ;
	             		$Vchkintime    = $ref['chkintime'] ;

				//20180722
			       	$Vchkouttime      = $ref['chkouttime'];
			       	$Vmodesel        = $ref['modesel'];
			       	$Vprnwsun        = $ref['prnwsun'];
			       	$Vprnwmon        = $ref['prnwmon'];
			       	$Vprnwtue        = $ref['prnwtue'];
			       	$Vprnwwed        = $ref['prnwwed'];
			       	$Vprnwthu        = $ref['prnwthu'];
			       	$Vprnwfri        = $ref['prnwfri'];
			       	$Vprnwsat        = $ref['prnwsat'];
			       	$Vprnstrymd      = $ref['prnstrymd'];
			       	$Vprnendymd      = $ref['prnendymd'];
			       	$Vmodesuryo      = $ref['modesuryo'];
			       	$Vsvstimesuryo   = $ref['svstimesuryo'];
				//20180722



			       	$VRoomsvstype_khn_id = $ref['svstype_khn_id'];

				$Tsvstimename=COV_TAGSTR($Vsvstimename);

				$Vsvstime=$Vsvstime_khn_id;

                     		$rowhtlreserv = 0;
                     		$rowhtlsuryo = 0;




				//20180722 Start  期間指定曜日指定
				$dspflg=0;

				if ($Vmodesel == "1"){
				//曜日指定
					if ($daystrnoww == "0" && $Vprnwsun == "1"){
						$dspflg=1;
					}
					if ($daystrnoww == "1" && $Vprnwmon == "1"){
						$dspflg=1;
					}
					if ($daystrnoww == "2" && $Vprnwtue == "1"){
						$dspflg=1;
					}
					if ($daystrnoww == "3" && $Vprnwwed == "1"){
						$dspflg=1;
					}
					if ($daystrnoww == "4" && $Vprnwthu == "1"){
						$dspflg=1;
					}
					if ($daystrnoww == "5" && $Vprnwfri == "1"){
						$dspflg=1;
					}
					if ($daystrnoww == "6" && $Vprnwsat == "1"){
						$dspflg=1;
					}
				}else if ($Vmodesel == "2"){
				//期間指定
					$ChkVprnstrymd=str_replace( "/" , "" ,$Vprnstrymd);
					$ChkVprnendymd=str_replace( "/",  "" ,$Vprnendymd);
			//echo $yymd.":".$ChkVprnstrymd.":".$ChkVprnendymd."<br>";
					if ($ChkVprnstrymd <= $yymd && $ChkVprnendymd >= $yymd){
						$dspflg=1;
					}

				//20180722 Add
				}else if ($Vmodesel == "3"){
				//期間指定と曜日指定
					$ChkVprnstrymd=str_replace( "/" , "" ,$Vprnstrymd);
					$ChkVprnendymd=str_replace( "/",  "" ,$Vprnendymd);
			//echo $yymd.":".$ChkVprnstrymd.":".$ChkVprnendymd."<br>";
					if ($ChkVprnstrymd <= $yymd && $ChkVprnendymd >= $yymd){
						if ($daystrnoww == "0" && $Vprnwsun == "1"){
							$dspflg=1;
						}
						if ($daystrnoww == "1" && $Vprnwmon == "1"){
							$dspflg=1;
						}
						if ($daystrnoww == "2" && $Vprnwtue == "1"){
							$dspflg=1;
						}
						if ($daystrnoww == "3" && $Vprnwwed == "1"){
							$dspflg=1;
						}
						if ($daystrnoww == "4" && $Vprnwthu == "1"){
							$dspflg=1;
						}
						if ($daystrnoww == "5" && $Vprnwfri == "1"){
							$dspflg=1;
						}
						if ($daystrnoww == "6" && $Vprnwsat == "1"){
							$dspflg=1;
						}
					}
				//20180722 Add


				}else{
				//全期間
					$dspflg=1;
				}
				//20180722 End　期間指定曜日指定





				if ($dspflg == 1){
				//期間内

					$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
					$htmlbody .= "                                          <td>\n";
					$htmlbody .= "                                            $Tsvstimename\n";
					$htmlbody .= "                                            <br>￥$Vsvstimeprice\n";
					$htmlbody .= "						</td>\n";


	//20180716
					$htmlbody .= "                                          <td>\n";

					//$htl_svstype_kanri["$Vsvstype"]=$kanri;  //20180716 add
					//$htl_svstype_reserv["$Vsvstype"]=$okyaku;  //20180716 add
					//$htl_svstype_allyoyaku["$Vsvstype"]=$allyoyaku;  //20180716 add

					//$htmlbody .= "".( $htl_reserv["$Vhki_$VRoomsvstype_khn_id"])."\n";
				//	$htmlbody .= "".( $htl_svstype_reserv["$VRoomsvstype_khn_id"])."\n";
					//$htmlbody .= $VRoomsvstype_khn_id."/".($htl_svstype_suryo["$VRoomsvstype_khn_id"])."\n";
				//	$htmlbody .= "/".($htl_svstype_suryo["$VRoomsvstype_khn_id"])."\n";

	//20180716
					$akiroom= $htl_svstype_suryo["$VRoomsvstype_khn_id"] - $htl_svstype_reserv["$VRoomsvstype_khn_id"];


					$colr=0;
					while(1){
						$colr++;
						if ($colr>$colrmax){
							break;
						}

	//20180716
	/*
						$htmlbody .= "                                          <td>\n";
	*/
	//20180716


	                     			$Vsvstype = $htl_svstype["$colr"] ;
	                     			$htlsuryo = $htl_suryo["$colr"]["$Vsvstype"];


						//お客さんの予約数を検索する
			                         //さらに部屋のタイプでの空き部屋を検索します
						$PistrORDERBY  = "";
			                	 //$PistrKENSAK = "sts = '10' ";
			                	 $PistrKENSAK = "sts in ( '10','15','17','20','22','50' )";
			                	 $PistrKENSAK .= " and roumu_khn_id = '$Vhki' ";
			                	 $PistrKENSAK .= " and svstype_khn_id = '$Vsvstype' ";
			                	 $PistrKENSAK .= " and svstime_khn_id = '$Vsvstime' ";
			                	 $PistrKENSAK .= " and user_khn_id <> '0000000000' ";

			                         if (strlen($yymd)>0){
			                             $PistrKENSAK .= " and strymd = '$yymd' ";
			                         }else{
			                             //デフォルトは当日 
			                             $PistrKENSAK .= " and strymd = '" . date("Ymd", strtotime("+0 day"  )) . "' ";
			                         }

	//echo $PistrKENSAK;
			                	 SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
			                	 $sth2 = $sth;
			                         $htlreserv = $intRet;


						$htlreservall = $htlreserv ;


	                     			$htl_reserv["$colr"]["$Vsvstype"] = $htl_reserv["$colr"]["$Vsvstype"]+$htlreservall;

						$rowhtlreserv = $rowhtlreserv + $htlreservall;
						$rowhtlsuryo = $rowhtlsuryo + $htlsuryo;


	//20180716
	/*
						//$htmlbody .= "(<font color=#ff0000>客 $htlreserv</font> + <font color=#0000ff>管 $htlreservkan</font>) <b>$htlreservall/$htlsuryo</b>\n";
						$htmlbody .= "(<font color=#ff0000>客 $htlreserv</font> ) <b>$htlreservall/$htlsuryo</b>\n";


						$htmlbody .= "<hr>\n";
	*/
	//20180716

						//部屋数でループする

						$sthroomroop=$sth;
						$r=0;
						while($ref = mysql_fetch_array($sthroomroop)) {

				       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
				                        $Vreserv_khn_id = $ref['reserv_khn_id'];

						       	$Vreservorder = $ref['reservorder'];
						       	$Vreservcmnt = $ref['reservcmnt'];
						       	$Vuser_khn_id = $ref['user_khn_id'];
						       	$Vsvstime_khn_id = $ref['svstime_khn_id'];
						       	$Vsvstype_khn_id = $ref['svstype_khn_id'];
						       	$Vreservlat = $ref['reservlat'];
						       	$Vreservlon = $ref['reservlon'];
						       	$Vreservacc = $ref['reservacc'];
						       	$Vstrymd = $ref['strymd'];
						       	$Vstrtim = $ref['strtim'];
						       	$Vendymd = $ref['endymd'];
						       	$Vendtim = $ref['endtim'];

				                        $Vreserv_sts    = $ref['sts'];
				                        $Vreserv_nkyymd = $ref['nkyymd'];
				                        $Vreserv_nkytim = $ref['nkytim'];
				                        $Vreserv_trkymd = $ref['trkymd'];
				                        $Vreserv_trktim = $ref['trktim'];

						       	$Vreserv_strymd = $ref['strymd'];
						       	$Vreserv_strtim = $ref['strtim'];
						       	$Vreserv_endymd = $ref['endymd'];
						       	$Vreserv_endtim = $ref['endtim'];

						       	$Vcinymd = $ref['cinymd'];
						       	$Vcintim = $ref['cintim'];
				                        $Vroosts = $ref['roosts'];
						       	$Vrooymd = $ref['rooymd'];
						       	$Vrootim = $ref['rootim'];


				                        $Vreserv_nkydatetime = $Vreserv_nkyymd.$Vreserv_nkytim;
				                        $Vreserv_trkdatetime = $Vreserv_trkymd.$Vreserv_trktim;

				                        $Vreserv_strdatetime = $Vreserv_strymd.$Vreserv_strtim;
				                        $Vreserv_enddatetime = $Vreserv_endymd.$Vreserv_endtim;

							if (strlen($Vreserv_nkydatetime)>=14){
								$Vreserv_nkydatetime_y = substr($Vreserv_nkydatetime,0,4);
								$Vreserv_nkydatetime_m = substr($Vreserv_nkydatetime,4,2);
								$Vreserv_nkydatetime_d = substr($Vreserv_nkydatetime,6,2);
								$Vreserv_nkydatetime_hh = substr($Vreserv_nkydatetime,8,2);
								$Vreserv_nkydatetime_mm = substr($Vreserv_nkydatetime,11,2);
								$Vreserv_nkydatetime_ss = substr($Vreserv_nkydatetime,14,2);
								//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
								$Vreserv_nkydatetime = $Vreserv_nkydatetime_y."/".$Vreserv_nkydatetime_m."/".$Vreserv_nkydatetime_d." ".$Vreserv_nkydatetime_hh.":".$Vreserv_nkydatetime_mm;
							}else{
								$Vreserv_nkydatetime = "0000/00/00 00:00";
							}

							if (strlen($Vreserv_trkdatetime)>=14){
								$Vreserv_trkdatetime_y = substr($Vreserv_trkdatetime,0,4);
								$Vreserv_trkdatetime_m = substr($Vreserv_trkdatetime,4,2);
								$Vreserv_trkdatetime_d = substr($Vreserv_trkdatetime,6,2);
								$Vreserv_trkdatetime_hh = substr($Vreserv_trkdatetime,8,2);
								$Vreserv_trkdatetime_mm = substr($Vreserv_trkdatetime,11,2);
								$Vreserv_trkdatetime_ss = substr($Vreserv_trkdatetime,14,2);
								//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
								$Vreserv_trkdatetime = $Vreserv_trkdatetime_y."/".$Vreserv_trkdatetime_m."/".$Vreserv_trkdatetime_d." ".$Vreserv_trkdatetime_hh.":".$Vreserv_trkdatetime_mm;
							}else{
								$Vreserv_trkdatetime = "0000/00/00 00:00";
							}

							$Vreserv_strdatetimeyoku='';
							if (strlen($Vreserv_strdatetime)>=12){
								$Vreserv_strdatetime_y = substr($Vreserv_strdatetime,0,4);
								$Vreserv_strdatetime_m = substr($Vreserv_strdatetime,4,2);
								$Vreserv_strdatetime_d = substr($Vreserv_strdatetime,6,2);
								$Vreserv_strdatetime_hh = substr($Vreserv_strdatetime,8,2);
								$Vreserv_strdatetime_mm = substr($Vreserv_strdatetime,11,2);
								//$Vreserv_strdatetime_ss = substr($Vreserv_strdatetime,14,2);
								//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
								$Vreserv_strdatetime = $Vreserv_strdatetime_y."/".$Vreserv_strdatetime_m."/".$Vreserv_strdatetime_d." ".$Vreserv_strdatetime_hh.":".$Vreserv_strdatetime_mm;

								if($Vreserv_strdatetime_hh>23){
						                       $targetTime = strtotime(substr($Vreserv_strymd,0,4).'-'.substr($Vreserv_strymd,4,2).'-'.substr($Vreserv_strymd,6,2).' 00:00:00');
						                       $goraitenyoyakuday = date("Y/m/d", strtotime("+1 day"  ,$targetTime  ));

									$yokuday='翌日';
									$Vreserv_strdatetime_hh=$Vreserv_strdatetime_hh-24;
									$Vreserv_strdatetimeyoku = '(★翌'.$goraitenyoyakuday."の".$Vreserv_strdatetime_hh.":".$Vreserv_strdatetime_mm.')';
								}

							}else{
								$Vreserv_strdatetime = "0000/00/00 00:00";
							}

							if (strlen($Vreserv_enddatetime)>=12){
								$Vreserv_enddatetime_y = substr($Vreserv_enddatetime,0,4);
								$Vreserv_enddatetime_m = substr($Vreserv_enddatetime,4,2);
								$Vreserv_enddatetime_d = substr($Vreserv_enddatetime,6,2);
								$Vreserv_enddatetime_hh = substr($Vreserv_enddatetime,8,2);
								$Vreserv_enddatetime_mm = substr($Vreserv_enddatetime,11,2);
								//$Vreserv_enddatetime_ss = substr($Vreserv_enddatetime,14,2);
								//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
								$Vreserv_enddatetime = $Vreserv_enddatetime_y."/".$Vreserv_enddatetime_m."/".$Vreserv_enddatetime_d." ".$Vreserv_enddatetime_hh.":".$Vreserv_enddatetime_mm;
							}else{
								$Vreserv_enddatetime = "0000/00/00 00:00";
							}

							$Vreservstsname=get_1020sts($Vreserv_sts);

							$Treservorder=COV_TAGSTR($Vreservorder);
							$Treservstsname=COV_TAGSTR($Vreservstsname);



							//ここで、勤怠  のサービス IDをチェックする
							$PistrORDERBY  = "";
							$PistrKENSAK = "sts = '10' ";
							$PistrKENSAK .= "and roumu_khn_id = '".$Vroumu_khn_id."'";
							$PistrKENSAK .= "and svstype_khn_id = '".$Vsvstype_khn_id."'";
							SQL_CHK_ROM1040_ALLKENSAK($PiobjRDB_Database);
							$sthtype = $sth;
							if ($intRet == 0){
							//
						             $Vsvstypename  = "該当なし";
							}else{
							//
						             $row = mysql_fetch_array($sthtype);
						             $Vsvstypesuryo = $row['svstypesuryo'] ;
						             $Vsvstypename  = $row['svstypename'] ;
						        }


							//ここで、勤怠  のサービス IDをチェックする
							$PistrORDERBY  = "";
							$PistrKENSAK = "sts = '10' ";
							$PistrKENSAK .= "and roumu_khn_id = '".$Vroumu_khn_id."'";
							$PistrKENSAK .= "and svstime_khn_id = '".$Vsvstime_khn_id."'";
							SQL_CHK_ROM1030_ALLKENSAK($PiobjRDB_Database);
							$sthtime = $sth;
							if ($intRet == 0){
							//
						             $Vsvstimename  = "該当なし";
						             $Vsvstimekbn   = "00" ;
						             $Vsvsdtl       = "";
						             $Vsvstimeprice = "" ;
						             $Vchkintime    = "00:00" ;
							}else{
							//
						             $row = mysql_fetch_array($sthtime);
						             $Vsvstimename  = $row['svstimename'] ;
						             $Vsvstimekbn   = $row['svstimekbn'] ;
						             $Vsvstimeprice = $row['svstimeprice'] ;
						             $Vsvsdtl       = $row['svsdtl'] ;
						             $Vchkintime    = $row['chkintime'] ;
						        }



							$PistrORDERBY  = "";
							$PistrKENSAK = "sts = '10' ";
							$PistrKENSAK .= "and user_khn_id = '".$Vuser_khn_id."'";
							SQL_CHK_ROM1050_ALLKENSAK($PiobjRDB_Database);
							if ($intRet == 0){
							//
								$username  = "該当なし";
								$emailsts  = "0" ;
								$email  = "" ;

							}else{
							//
								$row = mysql_fetch_array($sth);
								$username  = "お客様";
								$userid  = $row['user_khn_id'] ;
								$emailsts  = $row['emailsts'] ;
								$email  = $row['useremail'] ;

								if ($emailsts == 10){
									$username  = "($email)確認済み";
								}else{
									if (strlen(trim($email))==0){
										$email='※アドレス未設定';
									}
									$username  = "($email):未確認";

								}

							}

							$Tusername=COV_TAGSTR($username);
							$Tsvstypename=COV_TAGSTR($Vsvstypename);
							$Tsvsdtl=COV_TAGSTR($Vsvsdtl);
							$Tsvstimename=COV_TAGSTR($Vsvstimename);

							$yoyakutimessub=900;

							//$date1 = date("2016-11-17 12:00:00");
							//$date2 = date("2016-11-17 14:00:00");

							//$diff_hour = (strtotime($date2) - strtotime($date1)) / 3600;

							$diff_min=0;
							$diff_hour=0;
							if ($Vreserv_strdatetimeyoku == ''){

								$date1 = $Vreserv_strymd." ".$Vreserv_strtim;
								$date2 = $af000_PistrENDYYMD." ".$af000_PistrENDTIME;
								$diff_min = (strtotime($date2) - strtotime($date1)) / 60;
								$diff_hour = (strtotime($date2) - strtotime($date1)) / 3600;

								//echo $date1."-".$date2."=".$diff_min."/".$diff_hour."\n";
								//echo "<br>\n";
							}else{

								// '(★翌'.$goraitenyoyakuday."の".$Vreserv_strdatetime_hh.":".$Vreserv_strdatetime_mm.')';

								$date1 = $goraitenyoyakuday." ".$Vreserv_strdatetime_hh.":".$Vreserv_strdatetime_mm;
								$date2 = $af000_PistrENDYYMD." ".$af000_PistrENDTIME;
								$diff_min = (strtotime($date2) - strtotime($date1)) / 60;
								$diff_hour = (strtotime($date2) - strtotime($date1)) / 3600;

								//echo $date1."-".$date2."=".$diff_min."/".$diff_hour."\n";
								//echo "<br>\n";

							}



							##予約時刻の時間前計算(min)
							/*
							if ($af000_PistrENDYYMD == $Vreserv_strymd && $af000_PistrENDTIME >= $Vreserv_strtim){
								$yoyakutimessub=-1;
							}
							if ($af000_PistrENDY24YMD == $Vreserv_strymd && $af000_PistrEND24TIME >= $Vreserv_strtim){
								$yoyakutimessub=-1;
							}
							if ($af060_PistrENDYYMD == $Vreserv_strymd && $af060_PistrENDTIME >= $Vreserv_strtim){
								$yoyakutimessub=59;
							}
							if ($af060_PistrENDY24YMD == $Vreserv_strymd && $af060_PistrEND24TIME >= $Vreserv_strtim){
								$yoyakutimessub=59;
							}
							if ($af120_PistrENDYYMD == $Vreserv_strymd && $af120_PistrENDTIME >= $Vreserv_strtim){
								$yoyakutimessub=119;
							}
							if ($af120_PistrENDY24YMD == $Vreserv_strymd && $af120_PistrEND24TIME >= $Vreserv_strtim){
								$yoyakutimessub=119;
							}
							*/

							//予約状態
							$defyoyakucolor="background-color: #0000ff;border-color: #0000ff;color: #fff;";


							if ($diff_min > -120){
							//２時間を切った 黄色
								$defyoyakucolor="background-color: #ffff00;border-color: #ffff00;color: #000;";
							}
							if ($diff_min > -60){
							//１時間を切った 赤色点滅 (部屋準備完了で緑)
								if ($Vroosts == 1){
									$defyoyakucolor="background-color: #00ff00;border-color: #00ff00;color: #fff;";
								}else{
									$defyoyakucolor="background-color: #ff0000;border-color: #ff0000;color: #fff;";
								}
							}
							if ($diff_min > 0){
							//0時間を切った 赤色点滅 (部屋準備完了で緑点滅)
								if ($Vroosts == 1){
									$defyoyakucolor="background-color: #00ff00;border-color: #00ff00;color: #fff;";
								}else{
									$defyoyakucolor="background-color: #ff0000;border-color: #ff0000;color: #fff;";
								}
							}
							if ($Vreserv_sts == 50){
							//すでにチェックイン済み
								$defyoyakucolor="background-color: #ff00ff;border-color: #ff00ff;color: #fff;";
							}


							//$htmlbody .= "  <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumusumreservreg','".$yymd."_".$Vsvstype."_".$Vsvstime."') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>空数変更</button>\n";
							//$htmlbody .= "  <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumusumreservbtnschkin','".$Vreserv_khn_id."') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>$Treservorder<br>$Tsvstypename<br>$Vreserv_strdatetime<font color=#ff0000>$Vreserv_strdatetimeyoku</font></button>\n";
							$btids = "htbt".$Vreserv_khn_id;
							if ($Vreserv_sts == 50){
								$htmlbody .= "  <button type=\"button\" id=\"$btids\"  class=\"btn btn-success btn-sm\" style=\"$defyoyakucolor\" onClick=doIt('dsp_user_roumusumreservbtnschkin','".$Vreserv_khn_id."') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>$Treservorder<br>$Tsvstypename<br>$Vreserv_strdatetime<b>$Vreserv_strdatetimeyoku</b></button>\n";
							}else if ($diff_min > -60){
								$htmlbody .= "  <button type=\"button\" id=\"$btids\"  class=\"btn btn-success btn-sm\" style=\"$defyoyakucolor\" onClick=doIt('dsp_user_roumusumreservbtnschkin','".$Vreserv_khn_id."') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>$Treservorder<br>$Tsvstypename<br>$Vreserv_strdatetime<b>$Vreserv_strdatetimeyoku</b></button>\n";
								if ($Vroosts == 1){
								}else{
									$javablinkarray .='$'."('#".$btids."').fadeOut(500,function(){".'$'."(this).fadeIn(500)});"."\n";
								}
								//echo "javablinkarray ".$javablinkarray."<br>\n";
							}else if ($diff_min > 0){
								$htmlbody .= "  <button type=\"button\" id=\"$btids\"  class=\"btn btn-success btn-sm\" style=\"$defyoyakucolor\" onClick=doIt('dsp_user_roumusumreservbtnschkin','".$Vreserv_khn_id."') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>$Treservorder<br>$Tsvstypename<br>$Vreserv_strdatetime<b>$Vreserv_strdatetimeyoku</b></button>\n";
								$javablinkarray .='$'."('#".$btids."').fadeOut(500,function(){".'$'."(this).fadeIn(500)});"."\n";
								//echo "javablinkarray ".$javablinkarray."<br>\n";
							}else{
								$htmlbody .= "  <button type=\"button\" id=\"$btids\"  class=\"btn btn-success btn-sm\" style=\"$defyoyakucolor\" onClick=doIt('dsp_user_roumusumreservbtnschkin','".$Vreserv_khn_id."') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>$Treservorder<br>$Tsvstypename<br>$Vreserv_strdatetime<b>$Vreserv_strdatetimeyoku</b></button>\n";
							}
							//部屋数でループする

						}

	//20180716
	/*
						$htmlbody .= "						</td>\n";
	*/
	//20180716

					}



					
					$roomr=0;
					while(1){
						$roomr++;
						if ($roomr>$akiroom){
							break;
						}
						$htmlbody .= "  <button type=\"button\" class=\"btn btn-success btn-sm\" style=\"background-color: #ffffff;border-color: #000000;color: #000;\" onClick=doItTarget('dsp_user_roumuyoyakujump','".$yymd."_".$VRoomsvstype_khn_id."_".$Vsvstime."_".$Vhki."') ><i class=\"fa fa-pencil-square-o fa-lg\"></i><br>".$htl_svstypename["$VRoomsvstype_khn_id"]."<br>(空き)</button>\n";
					}

	//20180716
					$htmlbody .= "                                          </td>\n";
	//20180716

	//20180716
	/*
					$htmlbody .= "                                          <td>\n";
					$htmlbody .= "<b>$rowhtlreserv/$rowhtlsuryo</b>\n";
					$htmlbody .= "						</td>\n";
	*/

					$htmlbody .= "                                        </tr>\n";


				//期間内

				}else{
					//期間外は表示しない


				}

			}



	        }

//20180716
//管理
/*
                $rowhtlreserv = 0;
                $rowhtlsuryo = 0;

		$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
		$htmlbody .= "                                          <td>\n";
		$htmlbody .= "                                            管理確保\n";
		$htmlbody .= "						</td>\n";

		$colr=0;
		while(1){
			$colr++;
			if ($colr>$colrmax){
				break;
			}

			$htmlbody .= "                                          <td>\n";


                     	$Vsvstype = $htl_svstype["$colr"] ;
                     	//$htlreserv = $htl_reserv["$colr"]["$Vsvstype"];
                     	$htlsuryo = $htl_suryo["$colr"]["$Vsvstype"];


			//$rowhtlreserv = $rowhtlreserv + $htlreserv;
			$rowhtlsuryo = $rowhtlsuryo + $htlsuryo;

			$Vsvstime='0000000000';


			//管理側の予約を検索する
                         //さらに部屋のタイプでの空き部屋を検索します
			$PistrORDERBY  = "";
                	 //$PistrKENSAK = "sts = '10' ";
                	 $PistrKENSAK = "sts in ( '10','15','17','20','22','50' )";
                	 $PistrKENSAK .= " and roumu_khn_id = '$Vhki' ";
                	 $PistrKENSAK .= " and svstype_khn_id = '$Vsvstype' ";
                	 $PistrKENSAK .= " and svstime_khn_id = '$Vsvstime' ";
                	 $PistrKENSAK .= " and user_khn_id = '0000000000' ";

                         if (strlen($yymd)>0){
                             $PistrKENSAK .= " and strymd = '$yymd' ";
                         }else{
                             //デフォルトは当日 
                             $PistrKENSAK .= " and strymd = '" . date("Ymd", strtotime("+0 day"  )) . "' ";
                         }

                	 SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
                	 $sth2 = $sth;
                         $htlreservkan = $intRet;
			$rowhtlreserv = $rowhtlreserv + $htlreservkan;


			$htlreservall =  $htlreservkan;

                   	$htl_reserv["$colr"]["$Vsvstype"] = $htl_reserv["$colr"]["$Vsvstype"]+$htlreservall;


			$htmlbody .= "(<font color=#0000ff>管 $htlreservkan</font> ) <b>$htlreservall/$htlsuryo</b>\n";

			$htmlbody .= "  <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumusumreservreg','".$yymd."_".$Vsvstype."_".$Vsvstime."') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>空数変更</button>\n";
			$htmlbody .= "						</td>\n";

		}

		$htmlbody .= "                                          <td>\n";
		$htmlbody .= "<b>$rowhtlreserv/$rowhtlsuryo</b>\n";
		$htmlbody .= "						</td>\n";

		$htmlbody .= "                                        </tr>\n";






//合計

                $rowhtlreserv = 0;
                $rowhtlsuryo = 0;


		$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
		$htmlbody .= "                                          <td>\n";
		$htmlbody .= "                                            合計\n";
		$htmlbody .= "						</td>\n";

		$colr=0;
		while(1){
			$colr++;
			if ($colr>$colrmax){
				break;
			}

			$htmlbody .= "                                          <td>\n";


                     	$Vsvstype = $htl_svstype["$colr"] ;
                     	$htlreserv = $htl_reserv["$colr"]["$Vsvstype"];
                     	$htlsuryo = $htl_suryo["$colr"]["$Vsvstype"];


			$rowhtlreserv = $rowhtlreserv + $htlreserv;
			$rowhtlsuryo = $rowhtlsuryo + $htlsuryo;


			$htmlbody .= "<b>$htlreserv/$htlsuryo</b>\n";
			$htmlbody .= "						</td>\n";

		}

		$htmlbody .= "                                          <td>\n";
		$htmlbody .= "<b>$rowhtlreserv/$rowhtlsuryo</b>\n";
		$htmlbody .= "						</td>\n";

		$htmlbody .= "                                        </tr>\n";

*/
//20180716


		$htmlbody .= "                                    </tbody>\n";
		$htmlbody .= "                                </table>\n";
		$htmlbody .= "\n";
		$htmlbody .= "                        </div>\n";


	}



echo $htmlbody;

$javablinks = '<script type="text/javascript">'."\n";
$javablinks .= "$(function(){ \n";
$javablinks .= "    setInterval(function(){ \n";

$javablinke = "    },1000); \n";
$javablinke .= "}); \n";
$javablinke .= "</script> \n";


if ($javablinkarray == ""){
}else{
	echo $javablinks;
	echo $javablinkarray;
	echo $javablinke;
}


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

