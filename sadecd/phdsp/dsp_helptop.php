<?PHP require_once "pageHead.php";?>
<?PHP require_once "pageNavigation.php";?>

<?PHP


require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

$hki=$roumu_khn_id;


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


$calref1="SC=dsp_roumureservlist";
$calref2="SC=dsp_roumusumreservlist";

$calnam1="SC=dsp_roumureservlist";
$calnam2="SC=dsp_roumusumreservlist";

?>


        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">トップ画面</h1><font color="#ff0000"><?PHP echo $Syorimsg ?></font>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->



            <div class="row">


                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-calendar fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?PHP echo $V6010CntSc ?></div>
                                    <div>電気機器台帳管理</div>
                                </div>
                            </div>
                        </div>
                        <a href="mm.php?SC=dsp_syuyodaityo">
                            <div class="panel-footer">
                                <span class="pull-left">電気機器台帳管理</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>


                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-users fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?PHP echo $V5011Cnt ?></div>
                                    <div>プルーフリスト</div>
                                </div>
                            </div>
                        </div>
                        <a href="mm.php?SC=dsp_xx">
                            <div class="panel-footer">
                                <span class="pull-left">プルーフリスト</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>


                
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-yellow">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-users fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?PHP echo $V3011Cnt ?></div>
                                    <div>マスタメンテナンス</div>
                                </div>
                            </div>
                        </div>
                        <a href="mm.php?SC=dsp_xx">
                            <div class="panel-footer">
                                <span class="pull-left">マスタメンテナンス</span>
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

<?PHP require_once "pageFoot.php";?>
