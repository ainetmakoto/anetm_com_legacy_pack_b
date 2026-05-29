<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4030.php"); //HTL_SVSTYPE_KHN

	$kyuryooption = '';
	//$PistrORDERBY  = "  dspno asc";
	$PistrORDERBY = " kyuryolv asc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
	SQL_CHK_ROM4030_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY  = "";
	if ($intRet == 0){
		//$htmlbody = "登録データはありません<br>\n";
		$kyuryooption .= '<option value="0">※未設定</option>';
		$kyuryooptionhelp = '';
	}else{


		$kyuryooption .= '<option value=""></option>';


		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			//$Vhosptal_khn_id   = $ref['hosptal_khn_id'];
       			//$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vkyuryo_khn_id = $ref['kyuryo_khn_id'];

                        //$Vkyuryosuryo   = $ref['kyuryosuryo'];
                        $Vkyuryoname    = $ref['kyuryolv'];


			$Selectedtstr='';
			if($Vkyuryo_khn_id == $kyuryo_khn_id ){
				$kyuryoname = $Vkyuryoname;
				$Selectedtstr='selected';
			}



			//$Tkyuryoname=COV_TAGSTR($Vkyuryoname);
			$kyuryooptvalue =  $Vkyuryo_khn_id;
			$kyuryooptdsp = $Vkyuryoname;
			//$kyuryooption .= '<option value="'.$Vkyuryo_mst_id.'"'." $Selectedtstr ".'>'.$Tkyuryo_name.":".$Vkyuryo_bunrui.":(￥".$Vkyuryo_kin.")".'</option>';
			//$kyuryooption .= '<option value="'.$Vkyuryoname.'"'." $Selectedtstr ".'>'.$Tkyuryo_name.":".$Vkyuryo_bunrui.":(￥".$Vkyuryo_kin.")".'</option>';
			$kyuryooption .= '<option value="'.$kyuryooptvalue.'"'." $Selectedtstr ".'>'.$kyuryooptdsp.'</option>';



		}

		//$kyuryooption .= '<option value="add">追加</option>';

        }



?>