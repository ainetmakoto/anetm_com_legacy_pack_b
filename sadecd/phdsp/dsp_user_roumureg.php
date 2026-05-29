<?php

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//$Yoyakuymd = $yymd;

//$Roumu_khn_ID = $hki;

$svstypew=$svstype;
$svstimew=$svstime;

if (strlen($yymd)>0 ){
}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
}



$daystrparam=$yymd;
$daystrnowfull= date("Y/m/d", strtotime("$yymd"  ));

require_once("$PCMOJPATH/phdsp/func_string.php"); //ストリング関数
require("$PCMOJPATH/phdsp/chk_roumulist.php");
require("$PCMOJPATH/phdsp/chk_roumudtl.php");

$calref = 'sc=dsp_user_roumudtl';

require("$PCMOJPATH/phdsp/dsp_head.php");

$svstype=$svstypew;
$svstime=$svstimew;


$defemail='';
if (strlen($sysjumpflg)>0){
	if ($sysjumpflg == "1"){
		$defemail=$centertelemail;
	}
}


	//ここで、勤怠  のサービス IDをチェックする
	//$PistrSVSTIME_KHN_ID=$Svstime_khn_ID;
	//SQL_CHK_ROM1030_SVSTIME_KHN_ID($PiobjRDB_Database);
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$hki."'";
	$PistrKENSAK .= "and svstype_khn_id = '".$svstype."'";
	SQL_CHK_ROM1040_ALLKENSAK($PiobjRDB_Database);
	$sthtype = $sth;
	if ($intRet == 0){
	//
             $svstypename  = "該当なし";
	}else{
	//
             $row = mysql_fetch_array($sthtype);
             $svstypesuryo = $row['svstypesuryo'] ;
             $svstypename  = $row['svstypename'] ;
        }


	//ここで、勤怠  のサービス IDをチェックする
	//$PistrSVSTIME_KHN_ID=$Svstime_khn_ID;
	//SQL_CHK_ROM1030_SVSTIME_KHN_ID($PiobjRDB_Database);
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$hki."'";
	$PistrKENSAK .= "and svstime_khn_id = '".$svstime."'";
	SQL_CHK_ROM1030_ALLKENSAK($PiobjRDB_Database);
	$sthtime = $sth;
	if ($intRet == 0){
	//
             $svstimename  = "該当なし";
             $svstimekbn   = "00" ;
             $svsdtl       = "";
             $svstimeprice = "" ;
             $chkintime    = "00:00" ;
             $chkouttime    = "23:00" ;
	}else{
	//
             $row = mysql_fetch_array($sthtime);
             $svstimename  = $row['svstimename'] ;
             $svstimekbn   = $row['svstimekbn'] ;
             $svstimeprice = $row['svstimeprice'] ;
             $svsdtl       = $row['svsdtl'] ;
             $chkintime    = $row['chkintime'] ;
             $chkouttime    = $row['chkouttime'] ;
        }



//メールアドレスがない場合は、新規に追加へ誘導します 


//ユーザーIDを記憶取得します
//セッションに記憶します

$svstimekbnname = get_1030svstimekbn($svstimekbn);

?>


   
    <!-- ROUMU-LIST -->
    <?php
    while( $row = mysql_fetch_array( $sth_roumulist) ){
        print'
    <section>
    	<article>
        	<div id="h_title"><h1>' . $row[roumuname] . '</h1><h2>[' . $row[roumuarea] . ']</h2><br clear="all"></div>
			<div id="ph_detailss">
				<div id="ph_rooms" style="background-image:url(upimg/' . $row[center_khn_id] .'/'. $row[roumu_khn_id] .'/' . $row[roumupict] . '); background-size:auto 100%; background-position:center;">
				</div>
				<div id="ph_texts">
					<div id="ph_pnames">'  . $svsdtl . '</div>
					<br>
					<div id="ph_price" style="text-align:right">'.$svstimeprice.' 円</div>
				</div><br clear="all">
				<p style="text-align:center"><span style="color:#920783">選択プラン：</span>' . $svstimekbnname . ' :  [ ' . $svstypename . ' ]</p>
				<p style="text-align:center"><span style="color:#920783">ご予約日時：</span>' . $daystrnowfull . '</p>
			</div>
			<div id="kugiri">
			予約情報入力
			</div>';
			?>
            <form role="form" action="m.php" method=POST name=Form>
            <input type="hidden" name=AC value="" >
            <input type="hidden" name=SC value="dsp_user_roumuregok" >
    
            <input type="hidden" name=hki value="<?PHP echo $hki ?>" >
            <input type="hidden" name=yymd value="<?PHP echo $yymd ?>" >
            <input type="hidden" name=svstype value="<?PHP echo $svstype ?>" >
            <input type="hidden" name=svstime value="<?PHP echo $svstime ?>" >
            <?php
            $selchklistflg=0;	//選択肢の幅が時間帯で変化するのでチェックする 20180218
         	?>
			<div id="ph_detailss">
			<p><span class="formin">必須</span>メールアドレス</p>
			<p align="center"><input type="text" placeholder="メールアドレス(半角)"  size="30" name="email" value="<?php echo $defemail ?>" id="tx" style="font-size: 14px;"   ></p>
			<p><span class="formin">必須</span>お名前</p>
			<p align="center"><input type="text" placeholder="氏名(全角)"  size="30" name="hname" value="" id="tx" style="font-size: 14px;"   ></p>
			<p><span class="formin">必須</span>チェックイン時刻</p>
			<p align="center">
            <select name="strtime">
                 <?php
             //$hh=99;
             $starttime_option ='';
	     $hcnt=0;
	     $Chkyymd= date("Ymd", strtotime("+0 day"  ));
	     $Chksubyymd= date("Ymd", strtotime("-1 day"  )); //前日なら
	     $hci=substr($chkintime,0,2)+100;
	     $hco=substr($chkouttime,0,2)+100;
	     $hh=substr($chkintime,0,2)+100; //チェックイン時刻から開始
	     $nowh = date ("H") + 100;  //現在時刻
             $yokuday=0;

	     if ($yymd > $Chkyymd){
	     //未来
	             while(1){
	                 $hcnt=$hcnt+1;
	                 //if ($chkintime <= (substr($hh,1,2)).":00"){
	                 //    $starttime_option .= '<option value="' . (substr($hh,1,2)).":00" . '">' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
	                 //}
	                 if($hci>$hco){
				if($yokuday==0){
		                 	$starttime_option .= '<option value="' . (substr($hh,1,2)).":00" . '">' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
					$selchklistflg=1;	//選択肢の幅が時間帯で変化するのでチェックする 20180218

	                        }else{
			                 if ($hh>$hco){
			                     break;
			                 }
		                 	$starttime_option .= '<option value="Y' . (substr($hh,1,2)).":00" . '">翌日' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
					$selchklistflg=1;	//選択肢の幅が時間帯で変化するのでチェックする 20180218
	                        }
	                 }else{
		                 if ($hh>$hco){
		                     break;
		                 }
	                 	$starttime_option .= '<option value="' . (substr($hh,1,2)).":00" . '">' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
				$selchklistflg=1;	//選択肢の幅が時間帯で変化するのでチェックする 20180218
	                 }

	                 $hh = $hh+1;
	                 if ($hh>123){
	                     $hh=100;
	                     $yokuday=1;
	                 }

	                 if ($hcnt>23){
	                     break;
	                 }
	             }
	     }else if ($yymd < $Chkyymd){
	     //過去

	             while(1){
	                 $hcnt=$hcnt+1;
	                 //if ($chkintime <= (substr($hh,1,2)).":00"){
	                 //    $starttime_option .= '<option value="' . (substr($hh,1,2)).":00" . '">' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
	                 //}
			
	                 if($hci>$hco){
				if($yokuday==0){
					//if ($hh>$nowh){
			                // 	$starttime_option .= '<option value="' . (substr($hh,1,2)).":00" . '">' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
					//}
	                        }else{
			                 if ($hh>$hco){
			                     break;
			                 }
					if ($hh>$nowh){
			                 	$starttime_option .= '<option value="Y' . (substr($hh,1,2)).":00" . '">翌日' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
						$selchklistflg=1;	//選択肢の幅が時間帯で変化するのでチェックする 20180218
					}
	                        }
	                 }else{
		                 if ($hh>$hco){
		                     break;
		                 }
				if ($hh>$nowh){
		                 	$starttime_option .= '<option value="' . (substr($hh,1,2)).":00" . '">' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
					$selchklistflg=1;	//選択肢の幅が時間帯で変化するのでチェックする 20180218
				}
	                 }

	                 $hh = $hh+1;
	                 if ($hh>123){
	                     $hh=100;
	                     $yokuday=1;
	                 }

	                 if ($hcnt>23){
	                     break;
	                 }
	             }

	     }else{
	     //当日
		
		     
	             while(1){
	                 $hcnt=$hcnt+1;
	                 //if ($chkintime <= (substr($hh,1,2)).":00"){
	                 //    $starttime_option .= '<option value="' . (substr($hh,1,2)).":00" . '">' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
	                 //}
			
	                 if($hci>$hco){
				if($yokuday==0){
					if ($hh>$nowh){
			                 	$starttime_option .= '<option value="' . (substr($hh,1,2)).":00" . '">' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
						$selchklistflg=1;	//選択肢の幅が時間帯で変化するのでチェックする 20180218
					}
	                        }else{
			                 if ($hh>$hco){
			                     break;
			                 }
					//if ($hh>$nowh){
			                 	$starttime_option .= '<option value="Y' . (substr($hh,1,2)).":00" . '">翌日' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
						$selchklistflg=1;	//選択肢の幅が時間帯で変化するのでチェックする 20180218
					//}
	                        }
	                 }else{
		                 if ($hh>$hco){
		                     break;
		                 }
				if ($hh>$nowh){
		                 	$starttime_option .= '<option value="' . (substr($hh,1,2)).":00" . '">' . (substr($hh,1,2)) .":00" . $row[chkintime] . '</option>';
					$selchklistflg=1;	//選択肢の幅が時間帯で変化するのでチェックする 20180218
				}
	                 }

	                 $hh = $hh+1;
	                 if ($hh>123){
	                     $hh=100;
	                     $yokuday=1;
	                 }

	                 if ($hcnt>23){
	                     break;
	                 }
	             }
	     }

                 echo $starttime_option;
                 ?>
            </select>
            </p>
		
			
			


           

<br>

     <!--       <button type="button" class="btn btn-info" onClick=doIt('dsp_user_roumuregok','AINS') ><i class="fa fa-save fa-lg"></i><?php echo $daystrnowfull ?> 予約する</button> -->

<?php
//選択肢の幅が時間帯で変化するのでチェックする 20180218
if ($selchklistflg == 1){ ?>

            <p align="center"><input type="button" value="<?php echo $daystrnowfull ?> で予約確定する" onClick=doChk();  id="bkbt"></p>

<?php }else{ ?>

            <p align="center" style="font-color:#ff0000;">古い画面がオープンされています。トップページからやり直してください。</p>

<?php } ?>

        </form>

    <?php    
        print'

            </div>'
    ;
    }
    ?>
    <!-- TYPE-LIST -->




<!--                <div id="h_yoyaku"><a href="m.php?sc=dsp_user_roumudtl&hki=' . $row[roumu_khn_id]  . '&yymd=' . $yymd . '"  target="_blank">(' . $daystrnowfull . ')で予約する</a></div>
-->

</p>



</div><!--container_end-->

    <script src="js/scripts-futta.js"></script>



<script type="text/javascript">

	function doChk(){

		var str_obj = new String(document.Form.hname.value);
		str_obj = str_obj.trim();

		if (str_obj.length==0){
			alert("お名前を入力してください");
			return false;
		}

		if (document.Form.email.value.match(/\s/)){
			alert("e-mailアドレスに空白が混じっています。");
			return false;
		}

		//if (!document.Form.email.value.match(/^[A-Za-z0-9]+[\w-]+@[\w\.-]+\.\w{2,}$/)){
		if (!document.Form.email.value.match(/^[A-Za-z0-9]+[\w-\.]+@[\w\.-]+\.\w{2,}$/)){
			alert("e-mailアドレスをご確認ください。");
			return false;
		}else{
			document.Form.submit();
		}
	}

</script>

<?php

require("$PCMOJPATH/phdsp/dsp_futta.php");
?>
