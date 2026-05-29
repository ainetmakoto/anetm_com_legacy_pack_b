<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4010.php"); //HTL_SVSTYPE_KHN

	$wkoprolloption = '';
	//$PistrORDERBY  = "  dspno asc";
	$PistrORDERBY = " wkoprolllv asc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
	SQL_CHK_ROM4010_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY  = "";
	if ($intRet == 0){
		//$htmlbody = "登録データはありません<br>\n";
		$wkoprolloption .= '<option value="0">※未設定</option>';
		$wkoprolloptionhelp = '';
	}else{


		$wkoprolloption .= '<option value=""></option>';


		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			//$Vhosptal_khn_id   = $ref['hosptal_khn_id'];
       			//$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vwkoproll_khn_id = $ref['wkoproll_khn_id'];

                        //$Vwkoprollsuryo   = $ref['wkoprollsuryo'];
                        $Vwkoprollname    = $ref['wkoprolllv'];


			$Selectedtstr='';
			if($Vwkoproll_khn_id == $wkoproll_khn_id ){
				$wkoprollname = $Vwkoprollname;
				$Selectedtstr='selected';
			}



			//$Twkoprollname=COV_TAGSTR($Vwkoprollname);
			$wkoprolloptvalue =  $Vwkoproll_khn_id;
			$wkoprolloptdsp = $Vwkoprollname;
			//$wkoprolloption .= '<option value="'.$Vwkoproll_mst_id.'"'." $Selectedtstr ".'>'.$Twkoproll_name.":".$Vwkoproll_bunrui.":(￥".$Vwkoproll_kin.")".'</option>';
			//$wkoprolloption .= '<option value="'.$Vwkoprollname.'"'." $Selectedtstr ".'>'.$Twkoproll_name.":".$Vwkoproll_bunrui.":(￥".$Vwkoproll_kin.")".'</option>';
			$wkoprolloption .= '<option value="'.$wkoprolloptvalue.'"'." $Selectedtstr ".'>'.$wkoprolloptdsp.'</option>';



		}

		//$wkoprolloption .= '<option value="add">追加</option>';

        }



?>