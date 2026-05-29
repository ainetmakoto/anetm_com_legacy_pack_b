<?PHP


//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2020.php"); //HTL_SVSTYPE_KHN

	$drptimehhpickoption = '';

$drptimehhpickcnt = -1;

$drptimehhpick = '';

		$drptimehhpickoption .= '<option value="">--</option>';

		$drpr=0;
		while(1) {
			$drptimehhpickcnt++;
			if ($drptimehhpickcnt > 23){
				break;
			}

			//$vtimehh = substr($timehhcnt+100 , 1,2).':00';
			$Vdrptimehh = substr($drptimehhpickcnt+100 , 1,2);
			$Vdrptimehhname  = substr($drptimehhpickcnt+100 , 1,2);

			$Selectedtstr='';
			if($Vdrptimehh == $drptimehh ){
				$drptimehhname = $Vdrptimehhname;
				$Selectedtstr='selected';
			}

//開始時刻 paramstrtim より小さい時刻の場合は先頭に翌日を付けてリスト表示する

			$drptimehhpickoptvalue =  $Vdrptimehh;
			//if ($paramstrtim > $vdrptimehh){
			//	$drptimehhoptdsp = '翌'.$vdrptimehh;
			//}else{
				$drptimehhpickoptdsp = $Vdrptimehh;
			//}
			$drptimehhpickoption .= '<option value="'.$drptimehhpickoptvalue.'"'." $Selectedtstr ".'>'.$drptimehhpickoptdsp.'</option>';



		}

		//$sifttypeoption .= '<option value="add">追加</option>';

 


?>