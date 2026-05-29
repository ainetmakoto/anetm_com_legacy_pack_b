<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS4010.php"); //HTL_SVSTYPE_KHN

	$oprolloption = '';
	//$PistrORDERBY  = "  dspno asc";
	$PistrORDERBY = " oprolllv asc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and center_khn_id = '$Center_khn_ID' ";
	SQL_CHK_SPS4010_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY  = "";
	if ($intRet == 0){
		//$htmlbody = "登録データはありません<br>\n";
		$oprolloption .= '<option value="0">※未設定</option>';
		$oprolloptionhelp = '';
	}else{


		$oprolloption .= '<option value=""></option>';


		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			//$Vhosptal_khn_id   = $ref['hosptal_khn_id'];
       			//$Vcenter_khn_id   = $ref['center_khn_id'];
                        $Voproll_khn_id = $ref['oproll_khn_id'];

                        //$Voprollsuryo   = $ref['oprollsuryo'];
                        $Voprollname    = $ref['oprolllv'];


			$Selectedtstr='';
			if($Voproll_khn_id == $oproll_khn_id ){
				$oprollname = $Voprollname;
				$Selectedtstr='selected';
			}



			//$Toprollname=COV_TAGSTR($Voprollname);
			$oprolloptvalue =  $Voproll_khn_id;
			$oprolloptdsp = $Voprollname;
			//$oprolloption .= '<option value="'.$Voproll_mst_id.'"'." $Selectedtstr ".'>'.$Toproll_name.":".$Voproll_bunrui.":(￥".$Voproll_kin.")".'</option>';
			//$oprolloption .= '<option value="'.$Voprollname.'"'." $Selectedtstr ".'>'.$Toproll_name.":".$Voproll_bunrui.":(￥".$Voproll_kin.")".'</option>';
			$oprolloption .= '<option value="'.$oprolloptvalue.'"'." $Selectedtstr ".'>'.$oprolloptdsp.'</option>';



		}

		//$oprolloption .= '<option value="add">追加</option>';

        }



?>