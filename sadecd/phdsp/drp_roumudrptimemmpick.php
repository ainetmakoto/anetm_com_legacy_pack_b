<?PHP


//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2020.php"); //HTL_SVSTYPE_KHN

	$drptimemmpickoption = '';

$drptimemmpickcnt = -1;

$drptimemmpick = '';

		$drptimemmpickoption .= '<option value="">--</option>';

		$drpr=0;
		while(1) {
			$drptimemmpickcnt++;
			if ($drptimemmpickcnt > 59){
				break;
			}

			//$vtimemm = substr($timemmcnt+100 , 1,2).':00';
			$Vdrptimemm = substr($drptimemmpickcnt+100 , 1,2);
			$Vdrptimemmname  = substr($drptimemmpickcnt+100 , 1,2);

			$Selectedtstr='';
			if($Vdrptimemm == $drptimemm ){
				$drptimemmname = $Vdrptimemmname;
				$Selectedtstr='selected';
			}

			$drptimemmpickoptvalue =  $Vdrptimemm;
			$drptimemmpickoptdsp = $Vdrptimemm;
			$drptimemmpickoption .= '<option value="'.$drptimemmpickoptvalue.'"'." $Selectedtstr ".'>'.$drptimemmpickoptdsp.'</option>';



		}

		//$sifttypeoption .= '<option value="add">追加</option>';



?>