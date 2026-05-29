<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4040.php"); //HTL_SVSTYPE_KHN

	$tokubetuoption = '';
	//$PistrORDERBY  = "  dspno asc";
	$PistrORDERBY = " tokubetukin asc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
	SQL_CHK_ROM4040_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY  = "";
	if ($intRet == 0){
		//$htmlbody = "登録データはありません<br>\n";
		$tokubetuoption .= '<option value="0">※未設定</option>';
		$tokubetuoptionhelp = '';
	}else{


		$tokubetuoption .= '<option value="">--</option>';


		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			//$Vhosptal_khn_id   = $ref['hosptal_khn_id'];
       			//$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vtokubetu_khn_id = $ref['tokubetu_khn_id'];

                        //$Vtokubetusuryo   = $ref['tokubetusuryo'];
                        $Vtokubetuname    = $ref['tokubetukinmemo'];

			$Vtokubetukin = $ref['tokubetukin'];

			$Selectedtstr='';
			if($Vtokubetukin == $tokubetukin ){
				$tokubetuname = $Vtokubetuname;
				$Selectedtstr='selected';
			}


			//$Ttokubetuname=COV_TAGSTR($Vtokubetuname);
			$tokubetuoptvalue =  $Vtokubetukin;
			//$tokubetuoptdsp = $Vtokubetuname;
			$tokubetuoptdsp = number_format($Vtokubetukin)."円";
			$tokubetuoption .= '<option value="'.$tokubetuoptvalue.'"'." $Selectedtstr ".'>'.$tokubetuoptdsp.'</option>';



		}

		//$tokubetuoption .= '<option value="add">追加</option>';

        }



?>