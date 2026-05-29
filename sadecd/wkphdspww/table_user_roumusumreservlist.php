<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";
require_once("./phdsp/func_string.php"); //ストリング関数

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_RESERV_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_RESERV_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';


$Vroumu_khn_id=$roumu_khn_id;


$Vhki=$Vroumu_khn_id;

$htl_reserv["$Vhki"] = 0;
$htl_suryo["$Vhki"] = 0;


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
		$htmlbody .= "                                        <tr>\n";
		$htmlbody .= "                                            <th></th>\n";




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


			$htmlbody .= "                                            <th>$Tsvstypename</th>\n";

		}
		$colrmax = $colr;


		$htmlbody .= "                                            <th>済/合計</th>\n";
		$htmlbody .= "                                        </tr>\n";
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

				$Tsvstimename=COV_TAGSTR($Vsvstimename);

				$Vsvstime=$Vsvstime_khn_id;

                     		$rowhtlreserv = 0;
                     		$rowhtlsuryo = 0;

				$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
				$htmlbody .= "                                          <td>\n";
				$htmlbody .= "                                            $Tsvstimename\n";
				$htmlbody .= "						</td>\n";

				$colr=0;
				while(1){
					$colr++;
					if ($colr>$colrmax){
						break;
					}

					$htmlbody .= "                                          <td>\n";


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

					//$htmlbody .= "(<font color=#ff0000>客 $htlreserv</font> + <font color=#0000ff>管 $htlreservkan</font>) <b>$htlreservall/$htlsuryo</b>\n";
					$htmlbody .= "(<font color=#ff0000>客 $htlreserv</font> ) <b>$htlreservall/$htlsuryo</b>\n";

					//$htmlbody .= "  <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumusumreservreg','".$yymd."_".$Vsvstype."_".$Vsvstime."') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>空数変更</button>\n";

					$htmlbody .= "						</td>\n";

				}



				$htmlbody .= "                                          <td>\n";
				$htmlbody .= "<b>$rowhtlreserv/$rowhtlsuryo</b>\n";
				$htmlbody .= "						</td>\n";

				$htmlbody .= "                                        </tr>\n";
			}



	        }

//管理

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


		$htmlbody .= "                                    </tbody>\n";
		$htmlbody .= "                                </table>\n";
		$htmlbody .= "\n";
		$htmlbody .= "                        </div>\n";


	}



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

