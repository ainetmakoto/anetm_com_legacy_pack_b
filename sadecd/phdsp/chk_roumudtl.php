<?php

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLSPS2010.php"); //SPS_CENTER_KHN

        if (strlen($hki)>0){
            //将来数が増えた場合は、このページ表示中のリストの分だけで検索するようにする 
            $PistrKENSAK = "sts = '10' ";
            $PistrKENSAK .= " and roumu_khn_id = '$hki' ";
        }else if (strlen($roumukensak)>0){
            //将来数が増えた場合は、このページ表示中のリストの分だけで検索するようにする 
            $PistrKENSAK = "sts = '10' ";
            $PistrKENSAK .= " and ".$roumukensak;
        }else if (strlen($roumugpskensak)>0){
            //将来数が増えた場合は、このページ表示中のリストの分だけで検索するようにする 
            $PistrKENSAK = "sts = '10' ";
            $PistrKENSAK .= " and ".$roumugpskensak;
        }else{
            //将来数が増えた場合は、このページ表示中のリストの分だけで検索するようにする 
            $PistrKENSAK = "sts = '10' ";
        }

	//SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
        if (strlen($selecttype) > 0){
             $PistrSELECT = $selecttype;
             SQL_CHK_ROM1010_SELALLKENSAK($PiobjRDB_Database);
             $PistrSELECT = "";
        }else{
             SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
        }

	$sthd = $sth;
	if ($intRet == 0){
	//
	}else{
	//

             while( $row = mysql_fetch_array( $sthd) ){
                 $Vhki=$row['roumu_khn_id'] ;

                 $roumuname=$row['roumuname'] .'[' . $row[roumuarea] . ']';
                 $roumuadr='〒' . $row[roumuzip] . ' ' . $row[roumuadr1]  ;
                 $roumutelno='TEL : ' . $row[roumujtelno] ;
                 $roumuemail= trim($row[roumuemail]) ;

                 $roumunotitelno= trim($row[roumutelno]) ;
                 $roumunotifaxno= trim($row[roumufaxno]) ;

                 $center_khn_id= $row[center_khn_id] ;





		$PistrKENSAK = "center_khn_id='$center_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS2010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		       	$centername = '';
		       	$centernamekana = '';
		       	$center_khn_id = '';
		       	$centerjtelno = '';
		       	$centerhtelno = '';
		       	$centerzip = '';
		       	$centeradr1 = '';
		       	$centeradr2 = '';
		       	$centeradr3 = '';
		       	$centeremail = '';
		       	$centersitename = '';
		       	$centersitedir  = '';
		       	$centertelemail = '';
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
		       	$centername = $ref['centername'];
		       	$centernamekana = $ref['centernamekana'];
		       	//$centerop_khn_id = $ref['centerop_khn_id'];
		       	$center_khn_id = $ref['center_khn_id'];
		       	$centerjtelno = $ref['centerjtelno'];
		       	$centerhtelno = $ref['centerhtelno'];
		       	$centerzip = $ref['centerzip'];
		       	$centeradr1 = $ref['centeradr1'];
		       	$centeradr2 = $ref['centeradr2'];
		       	$centeradr3 = $ref['centeradr3'];
		       	$centeremail = $ref['centeremail'];
		       	$centersitename  = $ref['centersitename'];
		       	$centersitedir   = $ref['centersitedir'];
		       	$centertelemail  = $ref['centertelemail'];


		}

		$PCSSL_10 = str_replace("roumu", $centersitedir, $PCSSL_10); //urlconvert 20180731 makorin





                 $hkioption["$Vhki"]='';

                 //さらに部屋のタイプでの空き部屋を検索します
        	$PistrKENSAK = "sts = '10' ";
        	$PistrKENSAK .= " and roumu_khn_id = '$Vhki' ";
        	SQL_CHK_ROM1040_ALLKENSAK($PiobjRDB_Database);
        	$sth4 = $sth;
        	if ($intRet == 0){
        	//
                     $hkioption["$Vhki"]='該当なし';
                     $hkipricepage["$Vhki"]='#';  // 別途料金ページを作成する
        	}else{
        	//
                     $htl_reserv["$Vhki"] = 0;
                     $htl_suryo["$Vhki"] = 0;
                     $htl_akir["$Vhki"] = 0;
                     $htl_akim["$Vhki"] = '該当なし';
                     $hkipricepage["$Vhki"]='#';  // 別途料金ページを作成する

                     while( $row2 = mysql_fetch_array( $sth4) ){
                         $hkisub       = $row2['roumu_khn_id'] ;
                         $svstype      = $row2['svstype_khn_id'] ;
                         $svstypesuryo = $row2['svstypesuryo'] ;
                         $svstypename  = $row2['svstypename'] ;
                         
                         //このサービスタイプの部屋の数と空き部屋の数を調べます
                         //$option["$hki_$svstype"] = $svstypename;
                         $svstype_suryo["$Vhki_$svstype"] = $svstypesuryo;
                         $svstype_name["$Vhki_$svstype"] = $svstypename;


                         //さらに部屋のタイプでの空き部屋を検索します
                	 //$PistrKENSAK = "sts = '10' ";
                	 $PistrKENSAK = "sts in ( '10','15','17','20','22','50' )";
                	 $PistrKENSAK .= " and roumu_khn_id = '$Vhki' ";
                	 $PistrKENSAK .= " and svstype_khn_id = '$svstype' ";

                         if (strlen($yymd)>0){
                             $PistrKENSAK .= " and strymd = '$yymd' ";
                         }else{
                             //デフォルトは当日 
                             $PistrKENSAK .= " and strymd = '" . date("Ymd", strtotime("+0 day"  )) . "' ";
                         }

                	 SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
                	 $sth2 = $sth;
                         $svstype_reserv["$Vhki_$svstype"] = $intRet;


                         $svstype_akir["$Vhki_$svstype"] = $svstype_reserv["$Vhki_$svstype"] / $svstype_suryo["$Vhki_$svstype"];
			/*
			 if ($svstype_akir["$Vhki_$svstype"] > 0.9){
                             $svstype_akim["$Vhki_$svstype"] = "×満";
                         }else if ($svstype_akir["$Vhki_$svstype"] > 0.7){
                             $svstype_akim["$Vhki_$svstype"] = "△空";
                         }else if ($svstype_akir["$Vhki_$svstype"] > 0.5){
                             $svstype_akim["$Vhki_$svstype"] = "△空";
                         }else if ($svstype_akir["$Vhki_$svstype"] > 0.3){
                             $svstype_akim["$Vhki_$svstype"] = "〇空";
                         }else {
                             $svstype_akim["$Vhki_$svstype"] = "◎空";
                         }
			*/
			 if ($svstype_akir["$Vhki_$svstype"] > 0.9){
                             $svstype_akim["$Vhki_$svstype"] = "×満";
                         }else if ($svstype_akir["$Vhki_$svstype"] > 0.7){
                             $svstype_akim["$Vhki_$svstype"] = "△空";
                         }else if ($svstype_akir["$Vhki_$svstype"] > 0.5){
                             $svstype_akim["$Vhki_$svstype"] = "△空";
                         }else {
                             $svstype_akim["$Vhki_$svstype"] = "〇空";
                         }

                         $hkioption["$Vhki"] .= $svstype_akim["$Vhki_$svstype"].":".$svstype_name["$Vhki_$svstype"]."<br>";


                         $htl_reserv["$Vhki"] = $htl_reserv["$Vhki"] + $svstype_reserv["$Vhki_$svstype"];
                         $htl_suryo["$Vhki"] = $htl_suryo["$Vhki"] + $svstypesuryo;
                         $htl_akir["$Vhki"] = 0;
                         $htl_akim["$Vhki"] = 0;

                         $htl_akir["$Vhki"] = $htl_reserv["$Vhki"] / $htl_suryo["$Vhki"];
			/*
			 if ($htl_akir["$Vhki"] > 0.9){
                             $htl_akim["$Vhki"] = "×満";
                         }else if ($htl_akir["$Vhki"] > 0.7){
                             $htl_akim["$Vhki"] = "△空";
                         }else if ($htl_akir["$Vhki"] > 0.5){
                             $htl_akim["$Vhki"] = "△空";
                         }else if ($htl_akir["$Vhki"] > 0.3){
                             $htl_akim["$Vhki"] = "〇空";
                         }else {
                             $htl_akim["$Vhki"] = "◎空";
                         }
			*/
			 if ($htl_akir["$Vhki"] > 0.9){
                             $htl_akim["$Vhki"] = "×満";
                         }else if ($htl_akir["$Vhki"] > 0.7){
                             $htl_akim["$Vhki"] = "△空";
                         }else if ($htl_akir["$Vhki"] > 0.5){
                             $htl_akim["$Vhki"] = "△空";
                         }else {
                             $htl_akim["$Vhki"] = "〇空";
                         }

                     }


                 }

             }

	}

?>