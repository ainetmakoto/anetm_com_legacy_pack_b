<?PHP require_once "pageHeadAdmin.php";?>
<?PHP require_once "pageNavigationAdmin.php";?>

<?PHP require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2010.php");?>
<?PHP require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2011.php");?>

<?PHP


	if (strlen(trim($Center_khn_ID)) == 0){
		$Center_khn_ID = $_SESSION['CENTER_KHN_ID'];
	}else if (strlen(trim($Center_khn_ID)) == 10){
		$_SESSION['CENTER_KHN_ID'] = $Center_khn_ID;
//	}else if (strlen(trim($CENTER_KHN_ID)) == 10){
//		$_SESSION['CENTER_KHN_ID'] = $CENTER_KHN_ID;
//		$Center_khn_ID = $_SESSION['CENTER_KHN_ID'];
	}


	$PistrKENSAK = "CENTER_KHN_ID='$Center_khn_ID'";
	$PistrKENSAK .= " and STS='10'";
	SQL_CHK_SPS2010_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
	//該当なし
	}else{
	//該当あり

		$ref = mysql_fetch_array($sth);
	       	$Centername = $ref['centername'];
	       	$Centernamekana = $ref['centernamekana'];
	       	//$Centerop_khn_ID = $ref['CENTEROP_KHN_ID'];
	       	$Center_khn_ID = $ref['center_khn_id'];
	       	$Centerjtelno = $ref['centerjtelno'];
	       	$Centerhtelno = $ref['centerhtelno'];
	       	$Centerzip = $ref['centerzip'];
	       	$Centeradr1 = $ref['centeradr1'];
	       	$Centeradr2 = $ref['centeradr2'];
	       	$Centeradr3 = $ref['centeradr3'];
	       	$Centeremail = $ref['centeremail'];

	}

//echo "CENTER_KHN_ID=".$CENTER_KHN_ID."<br>\n";
//echo "Center_khn_ID=".$Center_khn_ID."<br>\n";
//echo "center_khn_ID=".$center_khn_ID."<br>\n";
//echo "Center_khn_id=".$Center_khn_id."<br>\n";
//echo "center_khn_id=".$center_khn_id."<br>\n";

?>

<!-- Contents Start -->




        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"><?PHP echo $Centername ?> のオペレータ一覧</h1>
                    <?PHP if(strlen($Syorimsg)!=0):?>
                    <div class="alert alert-warning alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?PHP echo $Syorimsg ?>
                    </div> 
                    <?PHP endif;?>                      

                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->


            <div class="form-group">
            <button type="button" class="btn btn-primary" onClick=doIt('dsp_centercenteropreg','')><i class="fa fa-user-plus"></i>本部オペレータ 新規登録</button>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            本部オペレータ 登録・変更画面
                        </div>
                        
                        <div class="panel-body">
                            
                        <p class="form-control-static">「情報変更」クリックで本部の情報を変更できます。</p>

                        <form role="form" action="mmAdmin.php" method=POST name=Form>
                        <input type="hidden" name=AC value="" >
                        <input type="hidden" name=SC value="dsp_centeroplist" >
                        <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >

<?PHP require_once "phdsp/table_centeroplist.php";?>
                        
                        </form>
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
