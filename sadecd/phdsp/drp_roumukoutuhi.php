<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4050.php"); //HTL_SVSTYPE_KHN

	$koutuhioption = '';
	//$PistrORDERBY  = "  dspno asc";
	$PistrORDERBY = " koutuhikin asc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
	SQL_CHK_ROM4050_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY  = "";
	if ($intRet == 0){
		//$htmlbody = "登録データはありません<br>\n";
		$koutuhioption .= '<option value="0">※未設定</option>';
		$koutuhioptionhelp = '';
	}else{


		$koutuhioption .= '<option value="">--</option>';


		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			//$Vhosptal_khn_id   = $ref['hosptal_khn_id'];
       			//$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vkoutuhi_khn_id = $ref['koutuhi_khn_id'];

                        //$Vkoutuhisuryo   = $ref['koutuhisuryo'];
                        $Vkoutuhiname    = $ref['koutuhikinmemo'];

			$Vkoutuhikin = $ref['koutuhikin'];

			$Selectedtstr='';
			if($Vkoutuhikin == $koutuhikin ){
				$koutuhiname = $Vkoutuhiname;
				$Selectedtstr='selected';
			}


			//$Tkoutuhiname=COV_TAGSTR($Vkoutuhiname);
			$koutuhioptvalue =  $Vkoutuhikin;
			//$koutuhioptdsp = $Vkoutuhiname;
			//$koutuhioptdsp = number_format($Vkoutuhikin)."円";
			$koutuhioptdsp = $Vkoutuhiname;
			$koutuhioption .= '<option value="'.$koutuhioptvalue.'"'." $Selectedtstr ".'>'.$koutuhioptdsp.'</option>';



		}

		//$koutuhioption .= '<option value="add">追加</option>';

        }



?>