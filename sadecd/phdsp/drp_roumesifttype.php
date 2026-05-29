<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2020.php"); //HTL_SVSTYPE_KHN

	$sifttypeoption = '';
	//$PistrORDERBY  = "  dspno asc";
	$PistrORDERBY = " sifttypefromtim asc";
	$PistrORDERBY .= " ,sifttypetotim asc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
	SQL_CHK_ROM2020_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY  = "";
	if ($intRet == 0){
		//$htmlbody = "登録データはありません<br>\n";
		$sifttypeoption .= '<option value="0">※未設定</option>';
		$sifttypeoptionhelp = '';
	}else{


		$sifttypeoption .= '<option value=""></option>';


		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			//$Vhosptal_khn_id   = $ref['hosptal_khn_id'];
       			//$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vsifttype_khn_id = $ref['sifttype_khn_id'];

                        //$Vsifttypesuryo   = $ref['sifttypesuryo'];
                        $Vsifttypename    = $ref['sifttypename'];

			$Vsifttypefromtim = $ref['sifttypefromtim'];
			$Vsifttypetotim = $ref['sifttypetotim'];
			$Vsifttypefromtimglay = $ref['sifttypefromtimglay'];
			$Vsifttypetotimglay = $ref['sifttypetotimglay'];
			$Vsifttypecolor = $ref['sifttypecolor'];

			$Selectedtstr='';
			if($Vsifttype_khn_id == $sifttype_khn_id ){
				$sifttypename = $Vsifttypename;
				$Selectedtstr='selected';
			}

			if($Vsifttypefromtim == $sifttypefromtim && $Vsifttypetotim == $sifttypetotim ){
				$Selectedtstr='selected';
			}


			//$Tsifttypename=COV_TAGSTR($Vsifttypename);
			$sifttypeoptvalue =  $Vsifttypefromtim.','.$Vsifttypetotim;
			$sifttypeoptdsp = $Vsifttypefromtim.'-'.$Vsifttypetotim;
			//$sifttypeoption .= '<option value="'.$Vsifttype_mst_id.'"'." $Selectedtstr ".'>'.$Tsifttype_name.":".$Vsifttype_bunrui.":(￥".$Vsifttype_kin.")".'</option>';
			//$sifttypeoption .= '<option value="'.$Vsifttypename.'"'." $Selectedtstr ".'>'.$Tsifttype_name.":".$Vsifttype_bunrui.":(￥".$Vsifttype_kin.")".'</option>';
			$sifttypeoption .= '<option value="'.$sifttypeoptvalue.'"'." $Selectedtstr ".'>'.$sifttypeoptdsp.'</option>';



		}

		//$sifttypeoption .= '<option value="add">追加</option>';

        }



?>