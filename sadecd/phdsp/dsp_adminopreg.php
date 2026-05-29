<?PHP require_once "pageHeadAdmin.php";?>
<?PHP require_once "pageNavigationAdmin.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS1011.php");

       	$Adminname = '';
       	$Admin_khn_ID = '';
	$LoginID = '';
	$Pass = '';

	if (strlen($AC) == 10){
		$Admin_khn_ID=$AC;

		$PistrKENSAK = "ADMIN_KHN_ID='$Admin_khn_ID'";
		$PistrKENSAK .= " and STS='10'";
		SQL_CHK_SPS1011_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
		       	$Adminname = $ref['ADMINNAME'];
		       	$Admin_khn_ID = $ref['ADMIN_KHN_ID'];

			$LoginID = $ref['LOGINID'];
			$Pass = $ref['PASS'];

		}
	}




?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"><i class="fa fa-user"></i>管理者の登録・変更</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            下記のフォームをご入力の上、「登録」ボタンを押してください。
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mmAdmin.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_adminoplist" >
 
                       <input type="hidden" name=ADMIN_KHN_ID value="<?PHP echo $Admin_khn_ID ?>" >

                                <div class="col-xs-6">

                                        <div class="form-group">
                                            <label>管理者名</label>
                                            <input class="form-control" placeholder="山田 太郎" name="Adminname"  value="<?PHP echo $Adminname ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>ログインＩＤ</label>
                                            <input class="form-control" placeholder="yamada" name="Loginid"  value="<?PHP echo $LoginID ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>パスワード</label>
                                            <input class="form-control" placeholder="password1234" name="Pass"  value="<?PHP echo $Pass ?>">
                                        </div>

                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_adminopregok','AINS')><i class="fa fa-save fa-lg"></i>登録</button>

                                </div>


                       </form>


                            </div>
                            <!-- /.row (nested) -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->

<?PHP require_once "phdsp/dsp_forml.php";?>

    <!-- Custom Theme JavaScript Futta -->
    <script src="js/scripts-futta.js"></script>

<!-- Contents End -->

<!-- futta -->

<?PHP require_once "pageFoot.php";?>
