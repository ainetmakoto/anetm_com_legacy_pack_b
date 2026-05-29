<?PHP


//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2020.php"); //HTL_SVSTYPE_KHN

	$drproumuchkkakuninpickoption = '';

$drproumuchkkakuninpickcnt = 0;

$drproumuchkkakuninpick = '';

		$drproumuchkkakuninpickoption .= '<option value="">--</option>';

		$drpr=0;
		while(1) {
			$drproumuchkkakuninpickcnt=$drproumuchkkakuninpickcnt+1;
			if ($drproumuchkkakuninpickcnt > 6){
				break;
			}

			//$vroumuchkkakunin = substr($roumuchkkakunincnt+100 , 1,2).':00';
			$Vdrproumuchkkakunin = substr($drproumuchkkakuninpickcnt+100 , 1,2);
			//$Vdrproumuchkkakuninname  = substr($drproumuchkkakuninpickcnt+100 , 1,2);

//紹介する場合のみに変換は適用すべき
//ランゲージ変換後のままDBに登録すると、判定が面倒になる

			//if ($drproumuchkkakuninpickcnt == 1){
			//	$Vdrproumuchkkakuninname = cov_local('朝',$LANG_MST_ID);
			//}else if ($drproumuchkkakuninpickcnt == 2){
			//	$Vdrproumuchkkakuninname = cov_local('昼',$LANG_MST_ID);
			//}else if ($drproumuchkkakuninpickcnt == 3){
			//	$Vdrproumuchkkakuninname = cov_local('夕',$LANG_MST_ID);
			//}else if ($drproumuchkkakuninpickcnt == 4){
			//	$Vdrproumuchkkakuninname = cov_local('夜',$LANG_MST_ID);
			//}else if ($drproumuchkkakuninpickcnt == 5){
			//	$Vdrproumuchkkakuninname = cov_local('寝る前',$LANG_MST_ID);
			//}else if ($drproumuchkkakuninpickcnt == 6){
			//	$Vdrproumuchkkakuninname = cov_local('頓服',$LANG_MST_ID);
			//}

//ランゲージ変換後のままDBに登録すると、判定が面倒になる
//紹介する場合のみに変換は適用すべき

			if ($drproumuchkkakuninpickcnt == 1){
				$Vdrproumuchkkakuninname = '◎正常';
			}else if ($drproumuchkkakuninpickcnt == 2){
				$Vdrproumuchkkakuninname = '△交換';
			}else if ($drproumuchkkakuninpickcnt == 3){
				$Vdrproumuchkkakuninname = '△汚れ';
			}else if ($drproumuchkkakuninpickcnt == 4){
				$Vdrproumuchkkakuninname = '△破損';
			}else if ($drproumuchkkakuninpickcnt == 5){
				$Vdrproumuchkkakuninname = '△清掃';
			}else if ($drproumuchkkakuninpickcnt == 6){
				$Vdrproumuchkkakuninname = '×修繕';
			}

			$Selectedtstr='';
			if($Vdrproumuchkkakuninname == $drproumuchkkakunin ){
				$drproumuchkkakuninname = $Vdrproumuchkkakuninname;
				$Selectedtstr='selected';
			}

			$drproumuchkkakuninpickoptvalue =  $Vdrproumuchkkakunin;
			$drproumuchkkakuninpickoptdsp = $Vdrproumuchkkakunin;
			$drproumuchkkakuninpickoption .= '<option value="'.$Vdrproumuchkkakuninname.'"'." $Selectedtstr ".'>'.$Vdrproumuchkkakuninname.'</option>';



		}

		//$sifttypeoption .= '<option value="add">追加</option>';



?>