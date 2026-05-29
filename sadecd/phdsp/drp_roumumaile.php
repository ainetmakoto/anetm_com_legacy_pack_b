<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3030.php"); //HTL_SVSTYPE_KHN

	$maileoption = '';
	//$PistrORDERBY  = "  dspno asc";
	$PistrORDERBY = " mailelv asc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
	SQL_CHK_ROM3030_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY  = "";
	if ($intRet == 0){
		//$htmlbody = "登録データはありません<br>\n";
		$maileoption .= '<option value="0">※未設定</option>';
		$maileoptionhelp = '';
	}else{


		$maileoption .= '<option value=""></option>';


		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			//$Vhosptal_khn_id   = $ref['hosptal_khn_id'];
       			//$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vmaile_khn_id = $ref['maile_khn_id'];

                        //$Vmailesuryo   = $ref['mailesuryo'];
                        $Vmailename    = $ref['mailelv'];


			$Selectedtstr='';
			if($Vmaile_khn_id == $maile_khn_id ){
				$mailename = $Vmailename;
				$Selectedtstr='selected';
			}



			//$Tmailename=COV_TAGSTR($Vmailename);
			$maileoptvalue =  $Vmaile_khn_id;
			$maileoptdsp = $Vmailename;
			//$maileoption .= '<option value="'.$Vmaile_mst_id.'"'." $Selectedtstr ".'>'.$Tmaile_name.":".$Vmaile_bunrui.":(￥".$Vmaile_kin.")".'</option>';
			//$maileoption .= '<option value="'.$Vmailename.'"'." $Selectedtstr ".'>'.$Tmaile_name.":".$Vmaile_bunrui.":(￥".$Vmaile_kin.")".'</option>';
			$maileoption .= '<option value="'.$maileoptvalue.'"'." $Selectedtstr ".'>'.$maileoptdsp.'</option>';



		}

		//$maileoption .= '<option value="add">追加</option>';

        }



?>