<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3050.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,mailerireki_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
        $PistrKENSAK  .= " and user_khn_id = '$user_khn_ID' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM3050_ALLKENSAK($PiobjRDB_Database);
//echo "SQL_CHK_ROM1010_ALLKENSAK";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
	if ($intRet == 0){
		$htmlbody = "登録データはありません<br>\n";
	}else{

		$htmlbody .= "                            <div class=\"table-responsive\">\n";
		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
		$htmlbody .= "                                    <thead>\n";
		$htmlbody .= "                                        <tr>\n";
		//$htmlbody .= "                                            <th></th>\n";
		$htmlbody .= "                                            <th>日時</th>\n";
		$htmlbody .= "                                            <th>項目</th>\n";
		$htmlbody .= "                                            <th>加算</th>\n";
		$htmlbody .= "                                            <th>減算</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vmailerireki_khn_id = $ref['mailerireki_khn_id'];

                        $Vmailesyohin   = $ref['mailesyohin'];
                        $Vmaileadd    = $ref['maileadd'];

                        $Vmaileaddymd    = $ref['maileaddymd'];
                        $Vmaileaddtim    = $ref['maileaddtim'];

                        $Vmailerireki_sts    = $ref['sts'];
                        $Vmailerireki_nkyymd = $ref['nkyymd'];
                        $Vmailerireki_nkytim = $ref['nkytim'];
                        $Vmailerireki_trkymd = $ref['trkymd'];
                        $Vmailerireki_trktim = $ref['trktim'];

                        $Vmailerireki_nkydatetime = $Vmailerireki_nkyymd.$Vmailerireki_nkytim;
                        $Vmailerireki_trkdatetime = $Vmailerireki_trkymd.$Vmailerireki_trktim;


                        $Vmailerireki_adddatetime = $Vmaileaddymd.$Vmaileaddtim;

			if (strlen($Vmailerireki_nkydatetime)>=14){
				$Vmailerireki_nkydatetime_y = substr($Vmailerireki_nkydatetime,0,4);
				$Vmailerireki_nkydatetime_m = substr($Vmailerireki_nkydatetime,4,2);
				$Vmailerireki_nkydatetime_d = substr($Vmailerireki_nkydatetime,6,2);
				$Vmailerireki_nkydatetime_hh = substr($Vmailerireki_nkydatetime,8,2);
				$Vmailerireki_nkydatetime_mm = substr($Vmailerireki_nkydatetime,11,2);
				$Vmailerireki_nkydatetime_ss = substr($Vmailerireki_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmailerireki_nkydatetime = $Vmailerireki_nkydatetime_y."/".$Vmailerireki_nkydatetime_m."/".$Vmailerireki_nkydatetime_d." ".$Vmailerireki_nkydatetime_hh.":".$Vmailerireki_nkydatetime_mm;
			}else{
				$Vmailerireki_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vmailerireki_trkdatetime)>=14){
				$Vmailerireki_trkdatetime_y = substr($Vmailerireki_trkdatetime,0,4);
				$Vmailerireki_trkdatetime_m = substr($Vmailerireki_trkdatetime,4,2);
				$Vmailerireki_trkdatetime_d = substr($Vmailerireki_trkdatetime,6,2);
				$Vmailerireki_trkdatetime_hh = substr($Vmailerireki_trkdatetime,8,2);
				$Vmailerireki_trkdatetime_mm = substr($Vmailerireki_trkdatetime,11,2);
				$Vmailerireki_trkdatetime_ss = substr($Vmailerireki_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmailerireki_trkdatetime = $Vmailerireki_trkdatetime_y."/".$Vmailerireki_trkdatetime_m."/".$Vmailerireki_trkdatetime_d." ".$Vmailerireki_trkdatetime_hh.":".$Vmailerireki_trkdatetime_mm;
			}else{
				$Vmailerireki_trkdatetime = "0000/00/00 00:00";
			}

			if (strlen($Vmailerireki_adddatetime)>=14){
				$Vmailerireki_adddatetime_y =  substr($Vmailerireki_adddatetime,0,4);
				$Vmailerireki_adddatetime_m =  substr($Vmailerireki_adddatetime,4,2);
				$Vmailerireki_adddatetime_d =  substr($Vmailerireki_adddatetime,6,2);
				$Vmailerireki_adddatetime_hh = substr($Vmailerireki_adddatetime,8,2);
				$Vmailerireki_adddatetime_mm = substr($Vmailerireki_adddatetime,11,2);
				$Vmailerireki_adddatetime_ss = substr($Vmailerireki_adddatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmailerireki_adddatetime = $Vmailerireki_adddatetime_y."/".$Vmailerireki_adddatetime_m."/".$Vmailerireki_adddatetime_d." ".$Vmailerireki_adddatetime_hh.":".$Vmailerireki_adddatetime_mm;
			}else{
				$Vmailerireki_adddatetime = "0000/00/00 00:00";
			}


			$Tmailerirekiname=COV_TAGSTR($Vmailerirekiname);

			$Vmaileaddplus='';
			$Vmaileaddminus='';
			if ($Vmaileadd > 0){
				$Vmaileaddplus=$Vmaileadd;
			}else if ($Vmaileadd < 0){
				$Vmaileaddminus=$Vmaileadd;
			}else{
			}


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			//$htmlbody .= "                                          <td>\n";
			//$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_roumumailerirekireg','$Vmailerireki_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			//$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Vmailerireki_adddatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmailesyohin\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmaileaddplus\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmaileaddminus\n";
			$htmlbody .= "						</td>\n";
/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmailerireki_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmailerireki_trkdatetime\n";
			$htmlbody .= "						</td>\n";
*/

			$htmlbody .= "                                        </tr>\n";
			$htmlbody .= "\n";
			$htmlbody .= "\n";
			$htmlbody .= "\n";


		}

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

