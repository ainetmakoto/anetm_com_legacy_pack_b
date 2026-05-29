<?PHP

/*
$roumu_roumusinyajikantaisymd;
$roumu_roumusinyajikantais;
$roumu_roumusinyajikantaieymd;
$roumu_roumusinyajikantaie;

$roumu_jikannaikousu;
$roumu_jikannaikyuukeikousu;


$prm_schdule_fromtim        = $rom_schdule_fromtim["$colr"];
$prm_schdule_fromymd        = $rom_schdule_fromymd["$colr"];
$prm_schdule_fromymdfull    = $rom_schdule_fromymdfull["$colr"];
$prm_schdule_totim          = $rom_schdule_totim["$colr"];
$prm_schdule_toymd          = $rom_schdule_toymd["$colr"];
$prm_schdule_toymdfull      = $rom_schdule_toymdfull["$colr"];
$prm_syuttaikin_fromtim     = $rom_syuttaikin_fromtim["$colr"];
$prm_syuttaikin_fromymd     = $rom_syuttaikin_fromymd["$colr"];
$prm_syuttaikin_fromymdfull = $rom_syuttaikin_fromymdfull["$colr"];
$prm_syuttaikin_totim       = $rom_syuttaikin_totim["$colr"];
$prm_syuttaikin_toymd       = $rom_syuttaikin_toymd["$colr"];
$prm_syuttaikin_toymdfull   = $rom_syuttaikin_toymdfull["$colr"];
$prm_syuttaikin_rechit      = $rom_syuttaikin_rechit["$colr"];
*/


	//スケジュールにデータがあるか?
	$val= $prm_schdule_fromtim;

	if ( strlen($prm_schdule_fromtim) >= 5){
		$wwtime=$prm_schdule_fromtim;
	}else{
		$wwtime='--:--';
	}
	$valymd_schdule_fromymd = $prm_schdule_fromymd;
	$valymd_schdule_fromymdfull = $prm_schdule_fromymdfull;
	$valhh_schdule_fromtim= substr($wwtime,0,2);
	$valmm_schdule_fromtim= substr($wwtime,3,2);

	if ( strlen($prm_schdule_totim) >= 5){
		$wwtime=$prm_schdule_totim;
	}else{
		$wwtime='--:--';
	}
	$valymd_schdule_toymd = $prm_schdule_toymd;
	$valymd_schdule_toymdfull = $prm_schdule_toymdfull;
	$valhh_schdule_totim= substr($wwtime,0,2);
	$valmm_schdule_totim= substr($wwtime,3,2);


	if ( strlen($prm_syuttaikin_fromtim) >= 5){
		$wwtime=$prm_syuttaikin_fromtim;
	}else{
		$wwtime='--:--';
	}
	$valymd_syuttaikin_fromymd = $prm_syuttaikin_fromymd;
	$valymd_syuttaikin_fromymdfull = $prm_syuttaikin_fromymdfull;
	$valhh_syuttaikin_fromtim= substr($wwtime,0,2);
	$valmm_syuttaikin_fromtim= substr($wwtime,3,2);

	if ( strlen($prm_syuttaikin_totim) >= 5){
		$wwtime=$prm_syuttaikin_totim;
	}else{
		$wwtime='--:--';
	}
	$valymd_syuttaikin_toymd = $prm_syuttaikin_toymd;
	$valymd_syuttaikin_toymdfull = $prm_syuttaikin_toymdfull;
	$valhh_syuttaikin_totim= substr($wwtime,0,2);
	$valmm_syuttaikin_totim= substr($wwtime,3,2);



	$valhh_fromtim_color='';
	$valmm_fromtim_color='';
	$valhh_totim_color='';
	$valmm_totim_color='';

	//出勤状態の判断 ///////////////////////////////////////////////////

	//出退勤テーブルにあってスケジュールにない
	if ($VVschdule_intRet == 0 && $VVsyuttaikin_intRet > 0){
	//臨時出勤
	//出勤中は緑字
		$valhh_fromtim = $valhh_syuttaikin_fromtim;
		$valmm_fromtim = $valmm_syuttaikin_fromtim;
		$valhh_totim   = $valhh_syuttaikin_totim;
		$valmm_totim   = $valmm_syuttaikin_totim;
	}


	//出退勤テーブルにあるスケジュールにある
	if ($VVschdule_intRet > 0 && $VVsyuttaikin_intRet > 0){
	//出勤中は緑字　で遅刻出勤は右側に赤字！、早出出勤時は右側に青字！

		$valhh_fromtim = $valhh_syuttaikin_fromtim;
		$valmm_fromtim = $valmm_syuttaikin_fromtim;
		$valhh_totim   = $valhh_syuttaikin_totim;
		$valmm_totim   = $valmm_syuttaikin_totim;
	}

	//出退勤テーブルにあるスケジュールにある
	//退勤後は、黒字　で遅刻出勤は右側に赤字！、早出出勤時は右側に青字！




	//出退勤テーブルになくてスケジュールにある
	//予定時刻前は
	//灰色字
	if ($VVschdule_intRet > 0 && $VVsyuttaikin_intRet == 0){
		$valhh_fromtim = $valhh_schdule_fromtim;
		$valmm_fromtim = $valmm_schdule_fromtim;
		$valhh_totim   = $valhh_schdule_totim;
		$valmm_totim   = $valmm_schdule_totim;
	}

	//出退勤テーブルになくてスケジュールにある
	//予定時刻後は
	//遅刻は赤字
	//早出は青字


	//出退勤テーブルになくてスケジュールにもない
	//灰色字で--:--
	if ($VVschdule_intRet == 0 && $VVsyuttaikin_intRet == 0){
		$valhh_fromtim = '--';
		$valmm_fromtim = '--';
		$valhh_totim   = '--';
		$valmm_totim   = '--';
	}







	//勤務工数の計算 ///////////////////////////////////////////////////
	$kinmukousu=0;
	$VVkinmukousu='--';
	if ($prm_syuttaikin_rechit > 0){

		if (strlen( trim($prm_syuttaikin_staymd) )>0 && strlen( trim($prm_syuttaikin_statim) )>0
                     && strlen( trim($prm_syuttaikin_endymd) )>0 && strlen( trim($prm_syuttaikin_endtim) )>0 ){

			/*
			if ($prm_syuttaikin_endtim > $prm_syuttaikin_statim){
			//同日内
				//$kinmukousu = $valhh_syuttaikin_totim - $valhh_syuttaikin_fromtim;
				//$jikansu=(strtotime('2015-01-28 18:00')-strtotime('2015-01-28 10:00'))/(60*60); 
				$kinmukousu=(strtotime($prm_syuttaikin_staymd.' '.$prm_syuttaikin_statim)-strtotime($prm_syuttaikin_endymd.' '.$prm_syuttaikin_endtim))/(60*60); 
			}else{
			//日付をまたがる
				//$kinmukousu = 24 - $valhh_syuttaikin_totim + $valhh_syuttaikin_fromtim;
				$kinmukousu=(strtotime($prm_syuttaikin_staymd.' '.$prm_syuttaikin_statim)-strtotime($prm_syuttaikin_endymd.' '.$prm_syuttaikin_endtim))/(60*60); 
			}
			*/

			$kinmukousu=(strtotime($prm_syuttaikin_endymd.' '.$prm_syuttaikin_endtim)-strtotime($prm_syuttaikin_staymd.' '.$prm_syuttaikin_statim))/(60*60); 
		}

		$kinmukousu = $kinmukousu - $roumu_jikannaikyuukeikousu;
		$VVkinmukousu = $kinmukousu . " h";
	}
	//勤務工数の計算


	//基本給料の計算 ///////////////////////////////////////////////////
	$VVkihonkyu = '';
	$VVkihonkyudsp = '';
	if ($prm_syuttaikin_rechit > 0){
		$VVkihonkyu = $prm_syuttaikin_kihonkyu;
		$VVkihonkyudsp = $VVkihonkyu."円";
	}else{
		//従業員の場合
		if (strlen( trim($prm_jyukihon) )>0){
			$VVkihonkyu = $prm_jyukihon;
			//$VVkihonkyu = $Vwkopjyujikyu * $kinmukousu;
			$VVkihonkyudsp = $VVkihonkyu."円";
		}
		//パートの場合
		if (strlen( trim($prm_patjikyu ) )>0){
			$VVkihonkyu = $prm_patjikyu * $kinmukousu;
			$VVkihonkyudsp = $VVkihonkyu."円";
		}
	}
	//基本給料の計算



	//時間外の計算 ///////////////////////////////////////////////////
	$jikangaikousu=0;
	$VVjikangaikousu='--';
	if ($prm_syuttaikin_rechit > 0){

		if ($kinmukousu > $roumu_jikannaikousu){
			$jikangaikousu = $kinmukousu - $roumu_jikannaikousu;
		}

		$VVjikangaikousu = $jikangaikousu . " h";
	}

	$VVjikangai = '';
	$VVjikangaidsp = '';
	if ($prm_syuttaikin_rechit > 0){
		$VVjikangai = $prm_syuttaikin_jikangai * $jikangaikousu;
		$VVjikangaidsp = $VVjikangai."円";
	}else{
		//従業員の場合
		if (strlen( trim($prm_jyujikangai ) )>0){
			$VVjikangai = $prm_jyujikangai * $jikangaikousu;
			$VVjikangaidsp = $VVjikangai."円";
		}
		//パートの場合
		if (strlen( trim($prm_patjikangai ) )>0){
			$VVjikangai = $prm_patjikangai * $jikangaikousu;
			$VVjikangaidsp = $VVjikangai."円";
		}
	}
	//時間外の計算




	//深夜手当の計算 ///////////////////////////////////////////////////
	$sinyakousu=0;
	$VVsinyakousu='--';
	$VVsinyakousudsp='';
	if ($prm_syuttaikin_rechit > 0){

		//深夜時間帯
		//$roumu_roumusinyajikantais='22:00';
		//$roumu_roumusinyajikantaie='06:00';


		$ssymdtime = $roumu_roumusinyajikantaisymd.' '.$roumu_roumusinyajikantais;
		$seymdtime = $roumu_roumusinyajikantaieymd.' '.$roumu_roumusinyajikantaie;
		$ksymdtime = $valymd_syuttaikin_fromymd.' '.$valhh_syuttaikin_fromtim.':'.$valmm_syuttaikin_fromtim;
		$keymdtime = $valymd_syuttaikin_toymd.' '.$valhh_syuttaikin_totim.':'.$valmm_syuttaikin_totim;



//echo "($roumu_roumusinyajikantaisymd.' '.$roumu_roumusinyajikantais) > ($valymd_syuttaikin_fromymd.' '.$valhh_syuttaikin_fromtim.':'.$valmm_syuttaikin_fromtim) ";



		//勤務の開始時間 18 が深夜時間帯の開始時間 22 より小さく、勤務の終了時間 03(27) が深夜時間帯の開始時間 22 より大きいとき
		//勤務の開始時間 18 が深夜時間帯の終了時間 05(29) より小さく、勤務の終了時間 03(27) が深夜時間帯の終了時間 05(29) より小さいとき
		//深夜時間帯の開始時間 22 から勤務の終了時間 03(27) までが、深夜手当に対応する工数となります
		if ($ssymdtime > $ksymdtime && $ssymdtime < $keymdtime && $seymdtime > $ksymdtime && $seymdtime > $keymdtime ){
		//TYPE A
		//------18----------22------03(27)--05(29)-
		//------KS------------------KE-------------(18-03(27))
		//------------------SS--------------SE-----(22-05(29))
                //                  |-------|


			$sinyakous=(strtotime( $keymdtime )-strtotime( $ssymdtime ))/(60*60); 


		}



		//勤務の開始時間 21 が深夜時間帯の開始時間 22 より小さく、勤務の終了時間 06(30) が深夜時間帯の開始時間 22 より大きいとき
		//勤務の開始時間 21 が深夜時間帯の終了時間 05(29) より小さく、勤務の終了時間 06(30) が深夜時間帯の終了時間 05(29) より大きいとき
		//深夜時間帯の開始時間 22 から深夜時間帯の終了時間 05(29) までが、深夜手当に対応する工数となります
		if ($ssymdtime > $ksymdtime && $ssymdtime < $keymdtime && $seymdtime > $ksymdtime && $seymdtime < $keymdtime ){
		//TYPE D
		//------21---22--------------05(29)--06(30)-
		//------KS---------------------------KE----(21-06(30))
		//-----------SS--------------SE------------(22-05(29))
                //           |---------------|

			$sinyakous=(strtotime( $seymdtime )-strtotime( $ssymdtime ))/(60*60); 

		}


		//勤務の開始時間 00(24) が深夜時間帯の開始時間 22 より小さく、勤務の終了時間 08(33) が深夜時間帯の開始時間 22 より大きいとき
		//勤務の開始時間 00(24) が深夜時間帯の終了時間 05(29) より小さく、勤務の終了時間 08(33) が深夜時間帯の終了時間 05(29) より大きいとき
		//勤務の開始時間 00(24) から深夜時間帯の終了時間 05(29) までが、深夜手当に対応する工数となります
		if ($ssymdtime < $ksymdtime && $ssymdtime < $keymdtime && $seymdtime > $ksymdtime && $seymdtime < $keymdtime ){
		//TYPE E
		//------22---00(24)-----05(29)-------08(33)-
		//-----------KS----------------------KE----(00-08(33))
		//------SS--------------SE-----------------(22-05(29))
		//           |----------|


			$sinyakous=(strtotime( $seymdtime )-strtotime( $ksymdtime ))/(60*60); 

		}




		//if ($kinmukousu > $roumu_jikannaikousu){
		//	$sinyakousu = $kinmukousu - $roumu_jikannaikousu;
		//}


		$VVsinyakousudsp = $sinyakousu . " h";
	}



	$VVsinya = '';
	$VVsinyadsp = '';
	if ($prm_syuttaikin_rechit > 0){
		$VVsinya = $prm_syuttaikin_sinya * $sinyakousu;
		$VVsinyadsp = $VVsinya."円";
	}else{
		//従業員の場合
		if (strlen( trim($prm_jyusinya ) )>0){
			$VVsinya = $prm_jyusinya * $sinyakousu;
			$VVsinyadsp = $VVsinya."円";
		}
		//パートの場合
		if (strlen( trim($prm_patsinya ) )>0){
			$VVsinya = $prm_patsinya * $sinyakousu;
			$VVsinyadsp = $VVsinya."円";
		}
	}
	//深夜手当の計算


?>