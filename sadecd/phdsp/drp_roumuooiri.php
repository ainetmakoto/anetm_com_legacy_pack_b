<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4020.php"); //HTL_SVSTYPE_KHN

	$ooirioption = '';
	//$PistrORDERBY  = "  dspno asc";
	$PistrORDERBY = " ooirikin asc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
	SQL_CHK_ROM4020_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY  = "";
	if ($intRet == 0){
		//$htmlbody = "登録データはありません<br>\n";
		$ooirioption .= '<option value="0">※未設定</option>';
		$ooirioptionhelp = '';
	}else{


		$ooirioption .= '<option value="">--</option>';


		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			//$Vhosptal_khn_id   = $ref['hosptal_khn_id'];
       			//$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vooiri_khn_id = $ref['ooiri_khn_id'];

                        //$Vooirisuryo   = $ref['ooirisuryo'];
                        $Vooiriname    = $ref['ooirikinmemo'];
                        $Vooirikin    = $ref['ooirikin'];


			$Selectedtstr='';
			if($Vooirikin == $ooirikin ){
				$ooiriname = $Vooiriname;
				$Selectedtstr='selected';
			}


			//$Tooiriname=COV_TAGSTR($Vooiriname);
			$ooirioptvalue =  $Vooirikin;
			//$ooirioptdsp = $Vooiriname;
			$ooirioptdsp = number_format($Vooirikin)."円";
			$ooirioption .= '<option value="'.$ooirioptvalue.'"'." $Selectedtstr ".'>'.$ooirioptdsp.'</option>';



		}

		//$ooirioption .= '<option value="add">追加</option>';

        }



?>