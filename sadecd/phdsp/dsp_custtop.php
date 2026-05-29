<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //ROM_HOSPTAL_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //ROM_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //ROM_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //ROM_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //ROM_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_SVSTYPE_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //ROM_HOSPTALOP_KHN

$hki=$roumu_khn_id;


require("phdsp/sub_syuttaikinkousuinit.php"); //

//前月の締め
$wkop_staymd=substr(date("Ymd", strtotime("$symd -1 month"  )),0,6).$roumu_simebi; //'20190428';
//当月の締め
$wkop_endymd=substr(date("Ymd", strtotime("$symd -0 month"  )),0,6).$roumu_simebi; //'20190528';

$syosutenketa=2;

$colr=1;

	$PistrKENSAK = "user_khn_id='$CUST_KHN_ID'";
	$PistrKENSAK .= " and sts='10'";
	SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
	//該当なし
	}else{
	//該当あり

		$ref = mysql_fetch_array($sth);
		//$roumu_khn_id = $ref['roumu_khn_id'];
	       	$username = $ref['username'];
	       	$usersuryo = $ref['usersuryo'];
	       	$userimg01 = $ref['userimg01'];

		$loginID             = $ref['loginid'];
		$pass                = $ref['pass'];

		$wkopnamesei = $ref['wkopnamesei'];
		$wkopnamemei = $ref['wkopnamemei'];
		$wkopnameseikana = $ref['wkopnameseikana'];
		$wkopnamemeikana = $ref['wkopnamemeikana'];
		$wkopjtelno = $ref['wkopjtelno'];
		$wkophtelno = $ref['wkophtelno'];
		$wkopemail = $ref['wkopemail'];
		$wkopzip = $ref['wkopzip'];
		$wkopadr1 = $ref['wkopadr1'];
		$wkopadr2 = $ref['wkopadr2'];
		$wkopadr3 = $ref['wkopadr3'];
		$wkopnyusyaymd = $ref['wkopnyusyaymd'];
		$wkoppin = $ref['wkoppin'];
		$wkopkosujyogen = $ref['wkopkosujyogen'];
		$wkopkosujyogentuki = $ref['wkopkosujyogentuki'];
		$wkopkosujyogenweek = $ref['wkopkosujyogenweek'];
		$wkopjyukihon = $ref['wkopjyukihon'];
		$wkopjyujikangai = $ref['wkopjyujikangai'];
		$wkopjyusinya = $ref['wkopjyusinya'];
		$wkopjyujikyu = $ref['wkopjyujikyu'];
		$wkopjyujikangaijikan = $ref['wkopjyujikangaijikan'];
		$wkopjyujikangaikaisu = $ref['wkopjyujikangaikaisu'];
		$wkopjyusinyajikan = $ref['wkopjyusinyajikan'];
		$wkopjyusinyakaisu = $ref['wkopjyusinyakaisu'];
		$wkopkoutuhi = $ref['wkopkoutuhi'];
		$wkopyuukyu = $ref['wkopyuukyu'];
		$wkopyuukyukin = $ref['wkopyuukyukin'];
		$wkopyuukyukinkaisu = $ref['wkopyuukyukinkaisu'];
		$wkopyuukyukinjikan = $ref['wkopyuukyukinjikan'];
		$wkoppatjikyu = $ref['wkoppatjikyu'];
		$wkoppatjikangai = $ref['wkoppatjikangai'];
		$wkoppatsinya = $ref['wkoppatsinya'];
		$wkopmailebairitu = $ref['wkopmailebairitu'];
		$wkoprollscok = $ref['wkoprollscok'];
		$wkoprollscupd = $ref['wkoprollscupd'];
		$wkoprollkintaiupd = $ref['wkoprollkintaiupd'];
		$wkoprolltisoupd = $ref['wkoprolltisoupd'];
		$wkoprollteateupd = $ref['wkoprollteateupd'];
		$wkoprolljyugyoupd = $ref['wkoprolljyugyoupd'];
		$wkoprollooiriupd = $ref['wkoprollooiriupd'];
		$wkoprollkyuryoupd = $ref['wkoprollkyuryoupd'];
		$wkoprollmaileupd = $ref['wkoprollmaileupd'];
		$wkoprollscsyokai = $ref['wkoprollscsyokai'];
		$wkoprollmailesyokai = $ref['wkoprollmailesyokai'];
		$updworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
		$updworkplaceop_opname = $ref['updworkplaceop_opname'];
		$updworkplaceop_ymd = $ref['updworkplaceop_ymd'];
		$updworkplaceop_tim = $ref['updworkplaceop_tim'];

		$maile = $ref['maile'];
		$nextscheduleymdtim = $ref['nextscheduleymdtim'];
		$lastsyuttaikinymdtim = $ref['lastsyuttaikinymdtim'];
		$lastsyuttaikinact = $ref['lastsyuttaikinact'];


		if ($wkoprollscok == "1"){
			$chk_wkoprollscok_sel = 'checked';
		}else{
			$chk_wkoprollscok_sel = '';
		}

		if ($wkoprollscupd == "1"){
			$chk_wkoprollscupd_sel = 'checked';
		}else{
			$chk_wkoprollscupd_sel = '';
		}
		if ($wkoprollkintaiupd == "1"){
			$chk_wkoprollkintaiupd_sel = 'checked';
		}else{
			$chk_wkoprollkintaiupd_sel = '';
		}
		if ($wkoprolltisoupd == "1"){
			$chk_wkoprolltisoupd_sel = 'checked';
		}else{
			$chk_wkoprolltisoupd_sel = '';
		}
		if ($wkoprollteateupd == "1"){
			$chk_wkoprollteateupd_sel = 'checked';
		}else{
			$chk_wkoprollteateupd_sel = '';
		}
		if ($wkoprolljyugyoupd == "1"){
			$chk_wkoprolljyugyoupd_sel = 'checked';
		}else{
			$chk_wkoprolljyugyoupd_sel = '';
		}
		if ($wkoprollooiriupd == "1"){
			$chk_wkoprollooiriupd_sel = 'checked';
		}else{
			$chk_wkoprollooiriupd_sel = '';
		}
		if ($wkoprollkyuryoupd == "1"){
			$chk_wkoprollkyuryoupd_sel = 'checked';
		}else{
			$chk_wkoprollkyuryoupd_sel = '';
		}
		if ($wkoprollmaileupd == "1"){
			$chk_wkoprollmaileupd_sel = 'checked';
		}else{
			$chk_wkoprollmaileupd_sel = '';
		}
		if ($wkoprollscsyokai == "1"){
			$chk_wkoprollscsyokai_sel = 'checked';
		}else{
			$chk_wkoprollscsyokai_sel = '';
		}
		if ($wkoprollmailesyokai == "1"){
			$chk_wkoprollmailesyokai_sel = 'checked';
		}else{
			$chk_wkoprollmailesyokai_sel = '';
		}








		//当月の締め日までの合計工数
             	$rom_sumkousu["$colr"] = 0;
		$PistrSELECT = "sum(kinmukousu) as sumkinmukousu";
	        $PistrKENSAK   = "sts = '10' ";
	        $PistrKENSAK  .= " and roumu_khn_id = '$ROUMU_KHN_ID' ";
	        $PistrKENSAK  .= " and user_khn_id = '$CUST_KHN_ID' ";
	        $PistrKENSAK  .= " and staymd > '$wkop_staymd' ";
	        $PistrKENSAK  .= " and endymd <= '$wkop_endymd' ";
	//echo "PistrKENSAK=$PistrKENSAK";
	//echo "intRet=$intRet";
	//echo "lib";
		SQL_CHK_ROM1020_SELALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		}else{
			$ref = mysql_fetch_array($sth);
			$Vsumkinmukousu = $ref['sumkinmukousu'];
                     	$rom_sumkousu["$colr"] = floor( $Vsumkinmukousu * pow( 10 , $syosutenketa ) ) / pow( 10 , $syosutenketa ) ;
		}

	}






/*
			//5011.php"); //ヘルパー
			$V5011Cnt=0;
			$PistrSELECT = " COUNT(*) AS C1";
			$PistrKENSAK = "OFFICE_KHN_ID='$Office_khn_ID'";
			$PistrKENSAK .= " and STS ='10'";
			SQL_CHK_SPS5011_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
				$ref = mysql_fetch_array($sth);
	       			$V5011Cnt = $ref['C1'];
			}
			//3011.php"); //顧客数
			$V3011Cnt=0;
			$PistrSELECT = " COUNT(*) AS C1";
			$PistrKENSAK = "OFFICE_KHN_ID='$Office_khn_ID'";
			$PistrKENSAK .= " and STS ='10'";
			SQL_CHK_SPS3011_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
				$ref = mysql_fetch_array($sth);
	       			$V3011Cnt = $ref['C1'];
			}
			//8010.php"); //端末数
			$V8010Cnt=0;
			$PistrSELECT = " COUNT(*) AS C1";
			$PistrKENSAK = "OFFICE_KHN_ID='$Office_khn_ID'";
			$PistrKENSAK .= " and STS ='10'";
			SQL_CHK_SPS8010_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
				$ref = mysql_fetch_array($sth);
	       			$V8010Cnt = $ref['C1'];
			}
			////6010.php"); //スケジュール数
			$V6010Cnt=0;
			$PistrSELECT = " COUNT(*) AS C1";
			$PistrKENSAK = "OFFICE_KHN_ID='$Office_khn_ID'";
			$PistrKENSAK .= " and STS in ('10','20','40','50','60','65')";
			SQL_CHK_SPS6010_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
				$ref = mysql_fetch_array($sth);
	       			$V6010CntSc = $ref['C1'];
			}
			////6010.php"); //介護予約数
			$V6010Cnt=0;
			$PistrSELECT = " COUNT(*) AS C1";
			$PistrKENSAK = "OFFICE_KHN_ID='$Office_khn_ID'";
			$PistrKENSAK .= " and STS in ('10','20','40')";
			SQL_CHK_SPS6010_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
				$ref = mysql_fetch_array($sth);
	       			$V6010CntYo = $ref['C1'];
			}

*/



$Usermsg = "";

if ($hour >= '18' || $hour <=' 04' ){
	$Usermsg .= "こんばんは！\n";
}else if ($hour >= '04' && $hour <=' 10' ){
	$Usermsg .= "おはよう！\n";
}else{
	$Usermsg .= "こんにちは！\n";
}

$Usermsg .= "<b>$admin_name</b>さん\n";
$Usermsg .= " 今月は<b>".$rom_sumkousu["$colr"] ."</b>時間\n";
$Usermsg .= " / 現在マイル<b>".$maile."</b>mail\n";

$Usermsg .= " / <b>".$lastsyuttaikinact."</b>\n";


$calref1="SC=dsp_roumureservlist";
$calref2="SC=dsp_roumusumreservlist";

$calnam1="SC=dsp_roumureservlist";
$calnam2="SC=dsp_roumusumreservlist";

?>


        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="page-header"><?PHP echo $Usermsg ?></h3><font color="#ff0000"><?PHP echo $Syorimsg ?></font>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            
            <div class="row">
            

                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-primary">
                        <a href="mmUser.php?SC=dsp_userschdulelist&cs=<?PHP echo $CUST_KHN_ID;?>&<?PHP echo $linkdelimiter;?>">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-calendar fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?PHP echo $V6010CntSc ?></div>
                                    <div>スケジュール</div>
                                </div>
                            </div>
                        </div>
                        </a>
                        <a href="mmUser.php?SC=dsp_userschdulelist&cs=<?PHP echo $CUST_KHN_ID;?>&<?PHP echo $linkdelimiter;?>">
                            <div class="panel-footer">
                                <span class="pull-left">次回出勤はコチラ！</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>




                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-green">
                        <a href="mmUser.php?SC=dsp_usermaile&cs=<?PHP echo $CUST_KHN_ID;?>&<?PHP echo $linkdelimiter;?>">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-users fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?PHP echo $V6010CntSc ?></div>
                                    <div>マイル</div>
                                </div>
                            </div>
                        </div>
                        </a>
                        <a href="mmUser.php?SC=dsp_usermaile&cs=<?PHP echo $CUST_KHN_ID;?>&<?PHP echo $linkdelimiter;?>">
                            <div class="panel-footer">
                                <span class="pull-left">商品交換はコチラ！</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>




                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-yellow">
                        <a href="mmUser.php?SC=dsp_usermailesyohinhassoulist&cs=<?PHP echo $CUST_KHN_ID;?>&<?PHP echo $linkdelimiter;?>">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-users fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?PHP echo $V6010CntSc ?></div>
                                    <div>交換商品</div>
                                </div>
                            </div>
                        </div>
                        </a>
                        <a href="mmUser.php?SC=dsp_usermailesyohinhassoulist&cs=<?PHP echo $CUST_KHN_ID;?>&<?PHP echo $linkdelimiter;?>">
                            <div class="panel-footer">
                                <span class="pull-left">申請商品はコチラ！</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>

                    
                    
            </div>
            <!-- /.row1 -->






            <div class="row">
            

                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-red">
                        <a href="mmUser.php?SC=dsp_user_rmtchklist&cs=<?PHP echo $CUST_KHN_ID;?>&<?PHP echo $linkdelimiter;?>">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-calendar fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?PHP echo $V6010CntSc ?></div>
                                    <div>チェック</div>
                                </div>
                            </div>
                        </div>
                        </a>
                        <a href="mmUser.php?SC=dsp_user_rmtchklist&cs=<?PHP echo $CUST_KHN_ID;?>&<?PHP echo $linkdelimiter;?>">
                            <div class="panel-footer">
                                <span class="pull-left">部屋のチェックはコチラ！</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>





                    
                    
            </div>
            <!-- /.row1 -->



            
        </div>
        <!-- /#page-wrapper -->









            

















    </div>
    <!-- /#wrapper -->

<?PHP require_once "phdsp/dsp_forml.php";?>

    <!-- Custom Theme JavaScript Futta -->
    <script src="js/scripts-futta.js"></script>

<!-- Contents End -->

<!-- futta -->

<?PHP require_once "pageFootUser.php";?>
