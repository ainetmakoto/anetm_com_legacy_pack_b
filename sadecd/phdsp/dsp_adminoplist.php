<?PHP require_once "pageHeadAdmin.php";?>
<?PHP require_once "pageNavigationAdmin.php";?>

<?PHP require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS1011.php");?>



<!-- Contents Start -->




        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"><i class="fa fa-users"></i>管理者一覧</h1>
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
            <button type="button" class="btn btn-primary" onClick=doIt('dsp_adminopreg','')><i class="fa fa-user-plus"></i>管理者 新規登録</button>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        
                        <div class="panel-heading">
                            管理者 登録変更画面
                        </div>
                        
                        <div class="panel-body">
                            
                            <p class="form-control-static">管理画面へログインできるユーザー（管理者）一覧です。「情報変更」クリックで管理者の情報を変更できます。</p>

                            <form role="form" action="mmAdmin.php" method=POST name=Form>
                            <input type="hidden" name=AC value="" >
                            <input type="hidden" name=SC value="dsp_adminoplist" >
                            <input type="hidden" name=ADMIN_KHN_ID value="" >

<?PHP require_once "phdsp/table_adminoplist.php";?>
                            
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
