<?PHP

    while( $ref = mysql_fetch_array( $recset) ){


	$displatflg = 1;  //1:表示する 0:表示しない
	$dtlhtml='';
	$dtlgenteihtml='';
	$dtlfromhtml='';
	$dtlfuttahtml='';
	$submittag='';
	$submitdivtag='';
	$submitdivdefjavaf = '';
	$dtlroomhtmlstyle=''; //部屋用スタイル

	$Vroumu_khn_id   = $ref['roumu_khn_id'];
        $Vsvstime_khn_id = $ref['svstime_khn_id'];

        $Vsvstimename    = $ref['svstimename'];

       	$Vsvstimeprice = $ref['svstimeprice'];
       	$Vsvstimekbn   = $ref['svstimekbn'];
       	$Vsvstype_khn_id = $ref['svstype_khn_id'];
       	$Vsvsdtl = $ref['svsdtl'];
       	$Vchkintime = $ref['chkintime'];
       	$Vchkouttime = $ref['chkouttime'];

        $Vsvstime_sts    = $ref['sts'];
        $Vsvstime_nkyymd = $ref['nkyymd'];
        $Vsvstime_nkytim = $ref['nkytim'];
        $Vsvstime_trkymd = $ref['trkymd'];
        $Vsvstime_trktim = $ref['trktim'];


       	$Vmodesel        = $ref['modesel'];
       	$Vprnwsun        = $ref['prnwsun'];
       	$Vprnwmon        = $ref['prnwmon'];
       	$Vprnwtue        = $ref['prnwtue'];
       	$Vprnwwed        = $ref['prnwwed'];
       	$Vprnwthu        = $ref['prnwthu'];
       	$Vprnwfri        = $ref['prnwfri'];
       	$Vprnwsat        = $ref['prnwsat'];
       	$Vprnstrymd      = $ref['prnstrymd'];
       	$Vprnendymd      = $ref['prnendymd'];


       	$Vmodesuryo      = $ref['modesuryo'];
       	$Vsvstimesuryo   = $ref['svstimesuryo'];


       	$Vprnholiday      = $ref['prnholiday'];

        $Vsvstime_nkydatetime = $Vsvstime_nkyymd.$Vsvstime_nkytim;
        $Vsvstime_trkdatetime = $Vsvstime_trkymd.$Vsvstime_trktim;


	if (strlen($Vsvstime_nkydatetime)>=14){
		$Vsvstime_nkydatetime_y = substr($Vsvstime_nkydatetime,0,4);
		$Vsvstime_nkydatetime_m = substr($Vsvstime_nkydatetime,4,2);
		$Vsvstime_nkydatetime_d = substr($Vsvstime_nkydatetime,6,2);
		$Vsvstime_nkydatetime_hh = substr($Vsvstime_nkydatetime,8,2);
		$Vsvstime_nkydatetime_mm = substr($Vsvstime_nkydatetime,11,2);
		$Vsvstime_nkydatetime_ss = substr($Vsvstime_nkydatetime,14,2);
		//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
		$Vsvstime_nkydatetime = $Vsvstime_nkydatetime_y."/".$Vsvstime_nkydatetime_m."/".$Vsvstime_nkydatetime_d." ".$Vsvstime_nkydatetime_hh.":".$Vsvstime_nkydatetime_mm;
	}else{
		$Vsvstime_nkydatetime = "0000/00/00 00:00";
	}

	if (strlen($Vsvstime_trkdatetime)>=14){
		$Vsvstime_trkdatetime_y = substr($Vsvstime_trkdatetime,0,4);
		$Vsvstime_trkdatetime_m = substr($Vsvstime_trkdatetime,4,2);
		$Vsvstime_trkdatetime_d = substr($Vsvstime_trkdatetime,6,2);
		$Vsvstime_trkdatetime_hh = substr($Vsvstime_trkdatetime,8,2);
		$Vsvstime_trkdatetime_mm = substr($Vsvstime_trkdatetime,11,2);
		$Vsvstime_trkdatetime_ss = substr($Vsvstime_trkdatetime,14,2);
		//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
		$Vsvstime_trkdatetime = $Vsvstime_trkdatetime_y."/".$Vsvstime_trkdatetime_m."/".$Vsvstime_trkdatetime_d." ".$Vsvstime_trkdatetime_hh.":".$Vsvstime_trkdatetime_mm;
	}else{
		$Vsvstime_trkdatetime = "0000/00/00 00:00";
	}

	$PistrKENSAK = "svstype_khn_id='$Vsvstype_khn_id'";
	$PistrKENSAK .= " and sts='10'";
	SQL_CHK_ROM1040_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
	//該当なし
	       	$Vsvstypename = '';
	       	$Vsvstypesuryo = '';
	       	$Vsvstypeimg01   = '';
	}else{
	//該当あり
		$ref = mysql_fetch_array($sth);
		//$roumu_khn_id = $ref['roumu_khn_id'];
	       	$Vsvstypename = $ref['svstypename'];
	       	$Vsvstypesuryo = $ref['svstypesuryo'];
	       	$Vsvstypeimg01 = $ref['svstypeimg01'];

	}
	$Vsvstimekbnname=get_1030svstimekbn($Vsvstimekbn);

	$Tsvstimename=COV_TAGSTR($Vsvstimename);
	$Tsvstypename=COV_TAGSTR($Vsvstypename);
	$Tsvstimekbnname=COV_TAGSTR($Vsvstimekbnname);

	$Tsvsdtl=COV_TAGSTR($Vsvsdtl);


	$dspflg=0;


	if ($Vmodesel == "1"){
	//曜日指定
		if ($daystrnoww == "0" && $Vprnwsun == "1"){
			$dspflg=1;
		}
		if ($daystrnoww == "1" && $Vprnwmon == "1"){
			$dspflg=1;
		}
		if ($daystrnoww == "2" && $Vprnwtue == "1"){
			$dspflg=1;
		}
		if ($daystrnoww == "3" && $Vprnwwed == "1"){
			$dspflg=1;
		}
		if ($daystrnoww == "4" && $Vprnwthu == "1"){
			$dspflg=1;
		}
		if ($daystrnoww == "5" && $Vprnwfri == "1"){
			$dspflg=1;
		}
		if ($daystrnoww == "6" && $Vprnwsat == "1"){
			$dspflg=1;
		}
	}else if ($Vmodesel == "2"){
	//期間指定
		$ChkVprnstrymd=str_replace( "/" , "" ,$Vprnstrymd);
		$ChkVprnendymd=str_replace( "/",  "" ,$Vprnendymd);
//echo $yymd.":".$ChkVprnstrymd.":".$ChkVprnendymd."<br>";
		if ($ChkVprnstrymd <= $yymd && $ChkVprnendymd >= $yymd){
			$dspflg=1;
		}

	//20180722 Add
	}else if ($Vmodesel == "3"){
	//期間指定と曜日指定
		$ChkVprnstrymd=str_replace( "/" , "" ,$Vprnstrymd);
		$ChkVprnendymd=str_replace( "/",  "" ,$Vprnendymd);
//echo $yymd.":".$ChkVprnstrymd.":".$ChkVprnendymd."<br>";
		if ($ChkVprnstrymd <= $yymd && $ChkVprnendymd >= $yymd){
			if ($daystrnoww == "0" && $Vprnwsun == "1"){
				$dspflg=1;
			}
			if ($daystrnoww == "1" && $Vprnwmon == "1"){
				$dspflg=1;
			}
			if ($daystrnoww == "2" && $Vprnwtue == "1"){
				$dspflg=1;
			}
			if ($daystrnoww == "3" && $Vprnwwed == "1"){
				$dspflg=1;
			}
			if ($daystrnoww == "4" && $Vprnwthu == "1"){
				$dspflg=1;
			}
			if ($daystrnoww == "5" && $Vprnwfri == "1"){
				$dspflg=1;
			}
			if ($daystrnoww == "6" && $Vprnwsat == "1"){
				$dspflg=1;
			}
		}
	//20180722 Add


	}else{
	//全期間
		$dspflg=1;
	}



//限定の場合は表示を外す
	if ($Vprnholiday == "1"){
	//「祝日」だけに適用する
		$PistrKENSAK = "holidayymd = '$yymd'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_GGL1300_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
			$dspflg=0;
		}

	}else if ($Vprnholiday == "2"){
	//「祝日の前日」だけに適用する
		$PistrKENSAK = "holidayzenymd = '$yymd'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_GGL1300_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
			$dspflg=0;
		}

	}else if ($Vprnholiday == "3"){
	//「祝日と祝日の前日」だけに適用する
		$PistrKENSAK = "(holidayymd = '$yymd' or holidayzenymd = '$yymd')";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_GGL1300_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
			$dspflg=0;
		}

	}else if ($Vprnholiday == "4"){
	//「祝日を除く」だけに適用する
		$PistrKENSAK = "holidayymd = '$yymd'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_GGL1300_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		}else{
			$dspflg=0;
		}

	}else if ($Vprnholiday == "5"){
	//「祝日の前日を除く」だけに適用する
		$PistrKENSAK = "holidayzenymd = '$yymd'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_GGL1300_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		}else{
			$dspflg=0;
		}

	}else if ($Vprnholiday == "6"){
	//「祝日を除くと祝日の前日を除く」だけに適用する
		$PistrKENSAK = "(holidayymd = '$yymd' or holidayzenymd = '$yymd')";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_GGL1300_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		}else{
			$dspflg=0;
		}

	}else {
	//関係なく全期間に適用する(無条件)
	}


	if ($Vmodesuryo == "1"){
	//サービス限定数量指定あり
                         //さらに部屋のタイプでの空き部屋を検索します
		$PistrORDERBY = "";
                $PistrKENSAK = "sts = '10' ";
                $PistrKENSAK .= " and roumu_khn_id = '$Vroumu_khn_id' ";
                $PistrKENSAK .= " and svstype_khn_id = '$Vsvstype_khn_id' ";
                $PistrKENSAK .= " and svstime_khn_id = '$Vsvstime_khn_id' ";

                if (strlen($yymd)>0){
                       $PistrKENSAK .= " and strymd = '$yymd' ";
                }else{
                      //デフォルトは当日 
                       $PistrKENSAK .= " and strymd = '" . date("Ymd", strtotime("+0 day"  )) . "' ";
                }

                SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
                $PistrKENSAK = "";
                $sth2 = $sth;
                $svstimesuryo_reserv = $intRet;
	}else{
	//サービス数制限なし
	}


	$dtlfromhtml = '
        <form  action="m.php" method=POST name="Form'.$Vsvstime_khn_id.'" >
        <input type="hidden" name=AC value="" >
        <input type="hidden" name=SC value="dsp_user_roumureg" >

        <input type="hidden" name=hki value="'.$hki.'" >
        <input type="hidden" name=yymd value="'.$yymd.'" >
        <input type="hidden" name=svstype value="'.$Vsvstype_khn_id.'" >

        <input type="hidden" name=svstime value="'.$Vsvstime_khn_id.'" >
	';


             $svskey = $hki."_".$Vsvstype_khn_id;
             $svstype = $Vsvstype_khn_id;


             if ($Vchkintime > $Vchkouttime){
                 $yoku='★翌日';
             }else{
                 $yoku='';
             }


	//20180125 Start
	if ($svstype_reserv["$Vhki_$svstype"] >= $svstype_suryo["$Vhki_$svstype"] ){
		$submittag =  '<font color=#ff0000>満室です。</font>';
		$displatflg = 0;  //1:表示する 0:表示しない
		$submitdivdefjavaf = '<script language=JavaScript>';
		$submitdivdefjavaf .= 'function sbcForm'.$Vsvstime_khn_id.'() {';
		$submitdivdefjavaf .= '} ';
		$submitdivdefjavaf .= '</script>';
	}else{
		//$submittag =  '<p align="right"><input type="submit" value="予約手続き" id="bkbt""></p>';
		$submittag =  '<p align="right"><input type="submit" name="btForm'.$Vsvstime_khn_id.'" value="予約手続き" id="btidForm'.$Vsvstime_khn_id.'"></p>';
		$submitdivtag=' onclick="sbcForm'.$Vsvstime_khn_id.'();" ';
		$submitdivdefjavaf = '<script language=JavaScript>'."\n";
		$submitdivdefjavaf .= 'function sbcForm'.$Vsvstime_khn_id.'() {';
		//$submitdivdefjavaf .= 'alert("DIV がクリックされました"); ';
		//$submitdivdefjavaf .= 'document.Form'.$Vsvstime_khn_id.'.submit(); ';

		$submitdivdefjavaf .= 'var clickMebtidForm'.$Vsvstime_khn_id.' = document.getElementById("btidForm'.$Vsvstime_khn_id.'");'."\n";

		//$submitdivdefjavaf .= 'clickMebtidForm'.$Vsvstime_khn_id.'.onclick();';

		$submitdivdefjavaf .= 'if( /*@cc_on ! @*/ false )'."\n";
		$submitdivdefjavaf .= '{'."\n";
		$submitdivdefjavaf .= '  // IEの場合'."\n";
		$submitdivdefjavaf .= '  clickMebtidForm'.$Vsvstime_khn_id.'.fireEvent("onclick"); //これでclickイベントが発火する'."\n";
		$submitdivdefjavaf .= '}'."\n";
		$submitdivdefjavaf .= 'else'."\n";
		$submitdivdefjavaf .= '{'."\n";
		$submitdivdefjavaf .= '  // それ以外の場合'."\n";
		$submitdivdefjavaf .= '  var event = document.createEvent( "MouseEvents" ); // イベントオブジェクトを作成'."\n";
		$submitdivdefjavaf .= '  event.initEvent("click", false, true); // イベントの内容を設定'."\n";
		$submitdivdefjavaf .= '  clickMebtidForm'.$Vsvstime_khn_id.'.dispatchEvent(event); // イベントを発火させる'."\n";
		$submitdivdefjavaf .= '}'."\n";

		$submitdivdefjavaf .= '} '."\n";
		$submitdivdefjavaf .= '</script>'."\n";


	}
	//時間チェックは当日のみ
	$Chkyymd= date("Ymd", strtotime("+0 day"  ));
	if ($yymd == $Chkyymd){
		//日付と時刻の取得
		$Chktime = date ("H:i");
		if ($Vchkintime > $Vchkouttime){
                        //当日の予約は未来となるため売り止めなし（前日のチェックに判定をずらした）
			//if ($Chktime <= $Vchkintime){
			//	if ($Chktime >= $Vchkouttime){
			//		$submittag =  '<font color=#ff0000>'.'★' . $daystrnowfull .' のこのプランは、売り止めに先ほどなりました。'.'</font>';
			//	}
			//}
		}else{
			if ($Chktime >= $Vchkouttime){
				$submittag =  '<font color=#ff0000>売り止め</font>';
				$displatflg = 0;  //1:表示する 0:表示しない
			}
		}
	}else if ($yymd > $Chkyymd){
		//未来の日付なら時刻関係なし
	}else{
		//過去の日付は前日なら時刻で判断する
		$Chksubyymd= date("Ymd", strtotime("-1 day"  )); //前日なら
		if ($yymd == $Chksubyymd){
			//日付と時刻の取得
			$Chktime = date ("H:i");
			if ($Vchkintime > $Vchkouttime){
				if ($Chktime >= $Vchkouttime){
					$submittag =  '<font color=#ff0000>売り止め</font>';
					$displatflg = 0;  //1:表示する 0:表示しない
				}
			}else{
				$submittag =  '<font color=#ff0000>売り止め</font>';
				$displatflg = 0;  //1:表示する 0:表示しない
			}
		}else{
			$submittag =  '<font color=#ff0000>売り止め</font>';
			$displatflg = 0;  //1:表示する 0:表示しない
		}
	}
	//20180125 End

	if ($Vmodesuryo == "1"){
	//サービス限定数量指定あり
		if ($svstimesuryo_reserv >= $Vsvstimesuryo){
			$submittag =  '<font color=#ff0000>売り止め</font>';
			$displatflg = 0;  //1:表示する 0:表示しない
		}
	}

	//固定ロジックになっているが、部屋タイプと紐づける画像ファイル名の情報がないため、ここはDB化が実際には必要です
	///////////////////////////////
	//if サンプルロジック
	//20180311 サンプルスタイル追加
	/*
	$roompat = 0;	//初期値スタイルなし

	$roompat = 2;	//ベーシック表示テスト
	if ($roompat == 1){
	//スタンダード
		$dtlroomhtmlstyle='style="background-image:url(upimg/' . '0000000001' .'/' .$hki .'/standard.jpg' .'); background-size:auto 100%; background-position:center;"'; //部屋用スタイル
	}else if ($roompat == 2){
	//ベーシック
		$dtlroomhtmlstyle='style="background-image:url(upimg/' . '0000000001' .'/' .$hki .'/basic.jpg' .'); background-size:auto 100%; background-position:center;"'; //部屋用スタイル
	}else if ($roompat == 3){
	//スペシャル
		$dtlroomhtmlstyle='style="background-image:url(upimg/' . '0000000001' .'/' .$hki .'/special.jpg' .'); background-size:auto 100%; background-position:center;"'; //部屋用スタイル
	}else{
		$dtlroomhtmlstyle=''; //部屋用スタイル
	}
	*/
	if (strlen(trim($Vsvstypeimg01)) > 1){
	//スタンダード
		$dtlroomhtmlstyle='style="background-image:url(upimg/' . $center_khn_id .'/' .$hki .'/' .$Vsvstypeimg01 .'); background-size:auto 100%; background-position:center;"'; //部屋用スタイル
	}else{
		$dtlroomhtmlstyle=''; //部屋用スタイル
	}

	//20180311 サンプルスタイル追加
	//if サンプルロジック
	///////////////////////////////
	
	


        $dtlhtml = '
    <!-- PLAN-LIST -->
    <section>
    	<article>
            <div id="container" ' . $submitdivtag . ' >
                <div class="clearfix">
                
                <div id="ph_details">
                	

					<div id="ph_room" ' . $dtlroomhtmlstyle . '></div>

					<div id="ph_text">
						<div id="ph_pname">'.$Tsvsdtl.'</div>
						<div id="ph_chkin"><strong>'.$Tsvstypename.'</strong> <br>チェックイン'.$Vchkintime.'～'.$yoku.$Vchkouttime.'</div>
						<div id="ph_half">
							<!--div id="ph_add">現在の空き室状況<font color=#FF0000><b>' . get_roumuplanakimark($svstype_reserv["$Vhki_$svstype"],$svstype_suryo["$Vhki_$svstype"]) . '</b></font></div-->
							<div id="ph_price">'.$Vsvstimeprice.'円</div>
						</div>
						<div id="ph_half">
							<div id="ph_price">
								<div id="ph_booking">';
								if ($Vmodesuryo == "1"){
								//サービス限定数量指定あり
								$dtlgenteihtml = '
								<span style="font-size:10px;">★限定:'.$svstimesuryo_reserv.'/'.$Vsvstimesuryo.'</span><br>
								';
								}
								
								if ($dspflg == 1){
								//表示する
								}else{
								//表示しない
								$submittag =  '<font color=#ff0000>'.'★' . $daystrnowfull .' のこのプランは、期間限定です。'.'</font>';
								$displatflg = 0;  //1:表示する 0:表示しない
								}
								
								
								
								$dtlfuttahtml='    </form>
								</div>
							</div>
						</div><br clear="all">
					</div><br clear="all">
					
	            </div>
	        </article>
	    </section>
		
	    <!-- PLAN-LIST -->
	    '
	    ;


	if ($displatflg == 1){
	//1:表示する 0:表示しない
		echo $submitdivdefjavaf;
		echo $dtlfromhtml;
		echo $dtlhtml;
		echo $dtlgenteihtml;
		echo $submittag;
		echo $dtlfuttahtml;
	}else{
	//表示しない

	}

    }
					'</div>
					
                    
            ';

	
//echo "console.info($('form').get(0).submit);";
//echo "console.info($('Form'.$Vsvstype_khn_id.'.).get(0).submit);";


?>