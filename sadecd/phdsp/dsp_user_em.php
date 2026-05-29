<?php

//一時退避
$BAK_PC_RDB_Databasedirname=$PC_RDB_Databasedirname;


require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once("$PCMOJPATH/phdsp/func_string.php"); //ストリング関数

if (strlen($yymd)>0 ){
}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
}

$daystrparam=$yymd;
$daystrnowfull= date("Y/m/d", strtotime("$yymd"  ));


require("$PCMOJPATH/phdsp/chk_roumulist.php");
require("$PCMOJPATH/phdsp/chk_roumudtl.php");

$calref = 'sc=dsp_user_em';

require("$PCMOJPATH/phdsp/dsp_head.php");

$User_khn_ID=$ck;
$Reserv_khn_ID=$ckres;

$ChkEmailsts = 0;

////////// ここから20180313

             //$PistrKENSAK = "sts = '20' ";
	     $PistrKENSAK = "sts in ( '10','15','17','20','22','50' )";
             $PistrKENSAK .= "and reserv_khn_id = '".$Reserv_khn_ID."'";
             SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
             if ($intRet == 0){
        	//
                     $outval  = 0;
		     $Vreservorder='予約はキャンセルされたか終了しています';


             }else{
        	//

                     $outval  = 10;

                        $ref = mysql_fetch_array($sth);
       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vreserv_khn_id = $ref['reserv_khn_id'];
       			$Vuser_khn_id   = $ref['user_khn_id'];
       			$Vstrymd   = $ref['strymd'];
                        $Vnkyymd = $ref['nkyymd'];
                        $Vnkytim = $ref['nkytim'];



		       	$Vreservorder = $ref['reservorder'];
		       	$Vreservcmnt = $ref['reservcmnt'];
		       	$Vuser_khn_id = $ref['user_khn_id'];
		       	$Vsvstime_khn_id = $ref['svstime_khn_id'];
		       	$Vsvstype_khn_id = $ref['svstype_khn_id'];
		       	$Vreservlat = $ref['reservlat'];
		       	$Vreservlon = $ref['reservlon'];
		       	$Vreservacc = $ref['reservacc'];
		       	$Vstrymd = $ref['strymd'];
		       	$Vstrtim = $ref['strtim'];
		       	$Vendymd = $ref['endymd'];
		       	$Vendtim = $ref['endtim'];

                        $Vreserv_sts    = $ref['sts'];
                        $Vreserv_nkyymd = $ref['nkyymd'];
                        $Vreserv_nkytim = $ref['nkytim'];
                        $Vreserv_trkymd = $ref['trkymd'];
                        $Vreserv_trktim = $ref['trktim'];

		       	$Vreserv_strymd = $ref['strymd'];
		       	$Vreserv_strtim = $ref['strtim'];
		       	$Vreserv_endymd = $ref['endymd'];
		       	$Vreserv_endtim = $ref['endtim'];

                        $Vreserv_nkydatetime = $Vreserv_nkyymd.$Vreserv_nkytim;
                        $Vreserv_trkdatetime = $Vreserv_trkymd.$Vreserv_trktim;

                        $Vreserv_strdatetime = $Vreserv_strymd.$Vreserv_strtim;
                        $Vreserv_enddatetime = $Vreserv_endymd.$Vreserv_endtim;

			if (strlen($Vreserv_nkydatetime)>=14){
				$Vreserv_nkydatetime_y = substr($Vreserv_nkydatetime,0,4);
				$Vreserv_nkydatetime_m = substr($Vreserv_nkydatetime,4,2);
				$Vreserv_nkydatetime_d = substr($Vreserv_nkydatetime,6,2);
				$Vreserv_nkydatetime_hh = substr($Vreserv_nkydatetime,8,2);
				$Vreserv_nkydatetime_mm = substr($Vreserv_nkydatetime,11,2);
				$Vreserv_nkydatetime_ss = substr($Vreserv_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vreserv_nkydatetime = $Vreserv_nkydatetime_y."/".$Vreserv_nkydatetime_m."/".$Vreserv_nkydatetime_d." ".$Vreserv_nkydatetime_hh.":".$Vreserv_nkydatetime_mm;
			}else{
				$Vreserv_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vreserv_trkdatetime)>=14){
				$Vreserv_trkdatetime_y = substr($Vreserv_trkdatetime,0,4);
				$Vreserv_trkdatetime_m = substr($Vreserv_trkdatetime,4,2);
				$Vreserv_trkdatetime_d = substr($Vreserv_trkdatetime,6,2);
				$Vreserv_trkdatetime_hh = substr($Vreserv_trkdatetime,8,2);
				$Vreserv_trkdatetime_mm = substr($Vreserv_trkdatetime,11,2);
				$Vreserv_trkdatetime_ss = substr($Vreserv_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vreserv_trkdatetime = $Vreserv_trkdatetime_y."/".$Vreserv_trkdatetime_m."/".$Vreserv_trkdatetime_d." ".$Vreserv_trkdatetime_hh.":".$Vreserv_trkdatetime_mm;
			}else{
				$Vreserv_trkdatetime = "0000/00/00 00:00";
			}

			$Vreserv_strdatetimeyoku='';
			if (strlen($Vreserv_strdatetime)>=12){
				$Vreserv_strdatetime_y = substr($Vreserv_strdatetime,0,4);
				$Vreserv_strdatetime_m = substr($Vreserv_strdatetime,4,2);
				$Vreserv_strdatetime_d = substr($Vreserv_strdatetime,6,2);
				$Vreserv_strdatetime_hh = substr($Vreserv_strdatetime,8,2);
				$Vreserv_strdatetime_mm = substr($Vreserv_strdatetime,11,2);
				//$Vreserv_strdatetime_ss = substr($Vreserv_strdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vreserv_strdatetime = $Vreserv_strdatetime_y."/".$Vreserv_strdatetime_m."/".$Vreserv_strdatetime_d." ".$Vreserv_strdatetime_hh.":".$Vreserv_strdatetime_mm;

				if($Vreserv_strdatetime_hh>23){
		                       $targetTime = strtotime(substr($Vreserv_strymd,0,4).'-'.substr($Vreserv_strymd,4,2).'-'.substr($Vreserv_strymd,6,2).' 00:00:00');
		                       $goraitenyoyakuday = date("Y/m/d", strtotime("+1 day"  ,$targetTime  ));

					$yokuday='翌日';
					$Vreserv_strdatetime_hh=$Vreserv_strdatetime_hh-24;
					$Vreserv_strdatetimeyoku = '(★翌'.$goraitenyoyakuday."の".$Vreserv_strdatetime_hh.":".$Vreserv_strdatetime_mm.')';
				}

			}else{
				$Vreserv_strdatetime = "0000/00/00 00:00";
			}

			if (strlen($Vreserv_enddatetime)>=12){
				$Vreserv_enddatetime_y = substr($Vreserv_enddatetime,0,4);
				$Vreserv_enddatetime_m = substr($Vreserv_enddatetime,4,2);
				$Vreserv_enddatetime_d = substr($Vreserv_enddatetime,6,2);
				$Vreserv_enddatetime_hh = substr($Vreserv_enddatetime,8,2);
				$Vreserv_enddatetime_mm = substr($Vreserv_enddatetime,11,2);
				//$Vreserv_enddatetime_ss = substr($Vreserv_enddatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vreserv_enddatetime = $Vreserv_enddatetime_y."/".$Vreserv_enddatetime_m."/".$Vreserv_enddatetime_d." ".$Vreserv_enddatetime_hh.":".$Vreserv_enddatetime_mm;
			}else{
				$Vreserv_enddatetime = "0000/00/00 00:00";
			}

			//$Vreservstsname=get_1020sts($Vreserv_sts);

			//$Treservorder=COV_TAGSTR($Vreservorder);
			//$Treservstsname=COV_TAGSTR($Vreservstsname);



			//ここで、勤怠  のサービス IDをチェックする
			$PistrORDERBY  = "";
			$PistrKENSAK = "sts = '10' ";
			$PistrKENSAK .= "and roumu_khn_id = '".$Vroumu_khn_id."'";
			SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
			$sthtype = $sth;
			if ($intRet == 0){
			//
				$Vroumuname= "該当なし";
				$Vroumuadr="";
				$Vroumutelno="";
		                $Vroumuemail= "" ;
			}else{
			//
				$row = mysql_fetch_array($sthtype);
				$Vroumuname=$row['roumuname'] .'[' . $row[roumuarea] . ']';
				$Vroumuadr='〒' . $row[roumuzip] . ' ' . $row[roumuadr1]  ;
				$Vroumutelno='TEL : ' . $row[roumujtelno] ;
		                $Vroumuemail= trim($row[roumuemail]) ;
		        }


			//ここで、勤怠  のサービス IDをチェックする
			$PistrORDERBY  = "";
			$PistrKENSAK = "sts = '10' ";
			$PistrKENSAK .= "and roumu_khn_id = '".$Vroumu_khn_id."'";
			$PistrKENSAK .= "and svstype_khn_id = '".$Vsvstype_khn_id."'";
			SQL_CHK_ROM1040_ALLKENSAK($PiobjRDB_Database);
			$sthtype = $sth;
			if ($intRet == 0){
			//
		             $Vsvstypename  = "該当なし";
			}else{
			//
		             $row = mysql_fetch_array($sthtype);
		             $Vsvstypesuryo = $row['svstypesuryo'] ;
		             $Vsvstypename  = $row['svstypename'] ;
		        }


			//ここで、勤怠  のサービス IDをチェックする
			$PistrORDERBY  = "";
			$PistrKENSAK = "sts = '10' ";
			$PistrKENSAK .= "and roumu_khn_id = '".$Vroumu_khn_id."'";
			$PistrKENSAK .= "and svstime_khn_id = '".$Vsvstime_khn_id."'";
			SQL_CHK_ROM1030_ALLKENSAK($PiobjRDB_Database);
			$sthtime = $sth;
			if ($intRet == 0){
			//
		             $Vsvstimename  = "該当なし";
		             $Vsvstimekbn   = "00" ;
		             $Vsvsdtl       = "";
		             $Vsvstimeprice = "" ;
		             $Vchkintime    = "00:00" ;
		             $Vchkouttime   = "23:00" ;
			}else{
			//
		             $row = mysql_fetch_array($sthtime);
		             $Vsvstimename  = $row['svstimename'] ;
		             $Vsvstimekbn   = $row['svstimekbn'] ;
		             $Vsvstimeprice = $row['svstimeprice'] ;
		             $Vsvsdtl       = $row['svsdtl'] ;
		             $Vchkintime    = $row['chkintime'] ;
		             $Vchkouttime   = $row['chkouttime'] ;
		        }


			$Vsvstimekbnname = get_1030svstimekbn($Vsvstimekbn);

			/////
		       $strtime = $Vstrtim;
			$strtimes = substr($strtime,0,2);
		       $roumu_khn_ID = $Vroumu_khn_id;
		       $svstype_khn_ID = $Vsvstype_khn_id;
		       $svstime_khn_ID = $Vsvstime_khn_id;
		       $strymd = $Vstrymd;
	               $yokuday=0; //当日
			if ($strtimes > "24") {
	               //翌日
				$strtime = substr( ($strtimes - 24 + 100) ,1,2).':00';
				//echo " strtimes=".$strtimes." strtime=".$strtime."\n";

	                       $yokuday=1;
	                       $targetTime = strtotime(substr($strymd,0,4).'-'.substr($strymd,4,2).'-'.substr($strymd,6,2).' 00:00:00');
	                       $goraitenyoyakuday = date("Y/m/d", strtotime("+1 day"  ,$targetTime  ));
	                       $strtimem = 'ご来店予約日の★翌日'.$goraitenyoyakuday.'の'.substr($strtime,1,5); //お客様メール案内は翌日表記にしてあげる
	                       $strtime = substr((substr($strtime,1,2)+124),1,2).':00'; //DB記録は24時間法で翌日以降は24-
			}else{
	                       $strtimem = 'ご来店予約日の'.substr($strtime,0,5); //お客様メール案内時刻
	                       $goraitenyoyakuday = date("Y/m/d", strtotime("$yymd"  ));
			}
		       $strtim = $strtime;
		       $endymd = $Strymd;
		       $endtim = '23:00';
			/////

		/*
			////////////////
		       //$user_khn_ID = $userid;
		       $roumu_khn_ID = $Vroumu_khn_id;
		       $svstype_khn_ID = $Vsvstype_khn_id;
		       $svstime_khn_ID = $Vsvstime_khn_id;
		       $strymd = $Vstrymd;
	               $yokuday=0; //当日
	               if(strlen($strtime)>5){
	               //翌日
	                       $yokuday=1;
	                       $targetTime = strtotime(substr($yymd,0,4).'-'.substr($yymd,4,2).'-'.substr($yymd,6,2).' 00:00:00');
	                       $goraitenyoyakuday = date("Y/m/d", strtotime("+1 day"  ,$targetTime  ));
	                       $strtimem = 'ご来店予約日の★翌日'.$goraitenyoyakuday.'の'.substr($strtime,1,5); //お客様メール案内は翌日表記にしてあげる
	                       $strtime = substr((substr($strtime,1,2)+124),1,2).':00'; //DB記録は24時間法で翌日以降は24-
	               }else{
	                       $strtimem = 'ご来店予約日の'.substr($strtime,0,5); //お客様メール案内時刻
	                       $goraitenyoyakuday = date("Y/m/d", strtotime("$yymd"  ));
	               }
		       $strtim = $strtime;
		       $endymd = $Strymd;
		       $endtim = '23:00';
			////////////////

		*/



			//ユーザー向けにメールを配信する
			$PistrKENSAK = "sts = '10' ";
			$PistrKENSAK .= "and user_khn_id = '".$Vuser_khn_id."'";
			SQL_CHK_ROM1050_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 0){
			}else{
				$row = mysql_fetch_array($sth);
				$username  = "お客様";
				$userid  = $row['user_khn_id'] ;
				$userpass  = $row['userpass'] ;
				$useremail = $row['useremail'] ;
				$userrank  = $row['userrank'] ;
				$emailsts  = $row['emailsts'] ;

				/*
				     if ($emailsts == 10){
		                     }else{

					 $Emailsts=10;
			                 $PistrUSER_KHN_ID = $userid;
			                 SQL_UPD_ROM1050_EMAILSTS($PiobjRDB_Database);
				         
		                     }
				*/


			        $RndoderID= mt_rand(0, 65536);
			        $RndoderID=$RndoderID+100000;
			        //８文字マックスだった $Pass=$Trkymd.$hour.$min.$sec.$RndoderID.'fp';
			        //$reservorder=$RndoderID."-".$min.$Trkymd."-".$sec.$hour;
				$reservorder=$Vreservorder;


				//$enchourl=$PCSSL_10."/m.php?sc=dsp_user_em_entyo&ck=$userid&xd=$RndoderID&ems=$min$hour$sec&resv=$reservorder";
				//$canurl=$PCSSL_10."/m.php?sc=dsp_user_em_cancel&ck=$userid&xd=$RndoderID&ems=$min$hour$sec&resv=$reservorder";

				$daystrnowfull= date("Y/m/d", strtotime("$Vstrymd"  ));


				//$useremail    =
				//$url          = $PCSSL_10."/m.php?sc=dsp_user_em_entyo&ck=$userid&xd=$RndoderID&ems=$min$hour$sec&resv=$reservorder";
				$canurl       = $PCSSL_10."/m.php?sc=dsp_user_em_can&ck=$Vreserv_khn_id&xd=$RndoderID&ems=$min$hour$sec&resv=$reservorder";
				$user_khn_id  = $userid;
				//$userpass     =
				//$useremail    =
				//$reservorder  =
				//$daystrnowfull=
				//$strtimem     =
				$svstimename  = $Vsvstimename;
				$svstypename  = $Vsvstypename;
				//$useremail    =
				$roumuname    = $Vroumuname;
				$roumuadr     = $Vroumuadr;
				$roumutelno   = $Vroumutelno;
				//$now          =
				$svstimekbnname=$Vsvstimekbnname;
				$svstimeprice = $Vsvstimeprice;
				$chkintime    = $Vchkintime;
				$chkouttime   = $Vchkouttime;

				$yoyakuymdtime = $Vreserv_nkydatetime;

				//require_once("./phmail/mail_roumuemailchkinentyo.php");
				//mail_roumuemailchkinentyo($useremail,"hname",$url,$canurl,$user_khn_id,$userpass,$useremail,$reservorder,$daystrnowfull,$strtimem,$svstimename,$svstypename,$useremail,$roumuname,$roumuadr,$roumutelno,$now,$svstimekbnname,$svstimeprice,$chkintime,$chkouttime,$yoyakuymdtime);
				//if (strlen($Vroumuemail)>3){
				////勤怠あてにもメールを飛ばす
				//	mail_roumuemailchkinentyo($Vroumuemail,"hname",$url,$canurl,$user_khn_id,$userpass,$useremail,$reservorder,$daystrnowfull,$strtimem,$svstimename,$svstypename,$useremail,$roumuname,$roumuadr,$roumutelno,$now,$svstimekbnname,$svstimeprice,$chkintime,$chkouttime,$yoyakuymdtime);
				//}
			}


			$PistrRESERV_KHN_ID = $Vreserv_khn_id;

	                //$Sts=15;
			//SQL_UPD_ROM1020_STS($PiobjRDB_Database);
	        	//echo 'お客様延長'."reserv_khn_id: ".$Vreserv_khn_id." ($Vnkyymd $Vnkytim)$Vstrymd:$Vuser_khn_id<br>\n";


             }

////////// ここまで20180313




             $PistrKENSAK = "sts = '10' ";
             $PistrKENSAK .= "and user_khn_id = '".$User_khn_ID."'";
             SQL_CHK_ROM1050_ALLKENSAK($PiobjRDB_Database);
             if ($intRet == 0){
        	//
                     $username  = "該当なし";
                     echo "エラーです。(ercode:220)<br>";
                     exit;

             }else{
        	//
                     $row = mysql_fetch_array($sth);
                     $username  = "お客様";
                     $userid  = $row['user_khn_id'] ;
                     $userpass  = $row['userpass'] ;
                     $userrank  = $row['userrank'] ;
                     $emailsts  = $row['emailsts'] ;
		     $useremail = $row['useremail'] ;

		     $ChkEmailsts = $emailsts;

		     if ($emailsts == 10){
                     }else{

			 $Emailsts=10;
	                 $PistrUSER_KHN_ID = $userid;
	                 SQL_UPD_ROM1050_EMAILSTS($PiobjRDB_Database);
		         
                     }

		     $ChkUseremail =  strtolower(trim($useremail));

             }










/////////////////////////////////////////////////////////////////////////////////////


require_once("$PCALLSRCMOJPATH/phdsp/lib_dsp_user_em.php"); 


/////////////////////////////////////////////////////////////////////////////////////


//復元
$PC_RDB_Databasedirname=$BAK_PC_RDB_Databasedirname;
$PC_strDatabase=$PC_RDB_Databasedirname;
//データベースパスワード、接続モジュールのロード
require("$PCSQLPATH/$PC_RDB_Databasedirname/mysqlhead.php");
//データベースへの接続
$PiobjRDB_Database=dbcon($PC_strRDB_Database,$PC_strRDB_hostname,$PC_strRDB_User,$PC_strRDB_Password);


/////////////////////////////////////////////////////////////////////////////////////






?>


   
    <?php
        print'
    <section>
    	<article>
	';

	if ($ChkEmailsts == 10){
        //
             print '<br>
			<div id="id_view">すでに確認済みです（有効）</div>
			<br>';
        }else{
        //
             print '<br>
			<div id="id_view">確認ができました。<br>';
             print 'ご協力ありがとうございました。</div>
			 <br>
			<div id="id_view">
			あなたのIDは<br>' .$Vreservorder .'
			</div>';
        }


        print'

            </div>
        </article>
    </section>'
    ;
    ?>



</p>



</div><!--container_end-->

    <script src="js/scripts-futta.js"></script>

<?php

require("$PCMOJPATH/phdsp/dsp_futta.php");
?>
