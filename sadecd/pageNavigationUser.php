        <!-- Navigation -->
        <nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>

<!-- 20171128 -->                

<!--
                <a class="navbar-brand" href="mm.php?SC=dsp_custtop&<?PHP echo $linkdelimiter;?>"><img src="<?PHP print 'upimg/' . '0000000001' .'/' .$roumu_khn_id .'/'. trim($login_roumupict)  ;?>" height="40"><span class="brand-title-branch"><i class="fa fa-tags fa-fw"></i><?PHP print $login_roumuname;?>お客様ルーム</span><span class="brand-title-branch"><i class="fa fa-tags fa-fw"></i>email:<?PHP print  $login_roumuemail;?></span></a>
-->
<!-- 20181128 -->                
<?PHP
	if (strlen($login_roumuurl1)>5) {
?>
<!--
                <a  href="<?PHP echo $login_roumuurl1;?>" target="_blank"><img src="img/page/logo.png"><img src="<?PHP print 'upimg/' . '0000000001' .'/' .$roumu_khn_id .'/'. trim($login_roumupict)  ;?>" height="40"><?PHP print $login_roumuname;?>社員スタッフルーム</a>
-->
                <a  href="<?PHP echo $login_roumuurl1;?>" target="_blank"><img src="<?PHP print 'upimg/' . '0000000001' .'/' .$roumu_khn_id .'/'. trim($login_roumupict)  ;?>" height="40"><?PHP print $login_roumuname;?>社員スタッフルーム</a>
<?PHP
	}else{
?>
<!--
                <a  href="mmUser.php?SC=dsp_custtop&<?PHP echo $linkdelimiter;?>" target="_blank"><img src="img/page/logo.png"><img src="<?PHP print 'upimg/' . '0000000001' .'/' .$roumu_khn_id .'/'. trim($login_roumupict)  ;?>" height="40"><?PHP print $login_roumuname;?>社員スタッフ</a>
-->
                <a  href="mmUser.php?SC=dsp_custtop&<?PHP echo $linkdelimiter;?>" target="_blank"><img src="<?PHP print 'upimg/' . '0000000001' .'/' .$roumu_khn_id .'/'. trim($login_roumupict)  ;?>" height="40"><?PHP print $login_roumuname;?>社員スタッフ</a>
<?PHP
	}
?>

            </div>
            <!-- /.navbar-header -->

            <ul class="nav navbar-top-links navbar-right">

<!-- 20171130 -->                
<!--
                <li><a href="mmUser.php?SC=dsp_helplistyoyaku&helprepflg=0&<?PHP echo $linkdelimiter;?>" class="text-primary"><i class="fa fa-meh-o fa-fw fa-lg"></i>未回答 <span class="badge badge-primary"><?PHP print $NOTIFI_C1_MIKAI;?></span></a></li>
                <li><a href="mmUser.php?SC=dsp_helplistyoyaku&helprepflg=1&<?PHP echo $linkdelimiter;?>" class="text-success"><i class="fa fa-smile-o fa-fw fa-lg"></i>空き <span class="badge badge-success"><?PHP print $NOTIFI_C1_HATARAKERU;?></span></a></li>
                <li><a href="mmUser.php?SC=dsp_helplistyoyaku&helprepflg=2&<?PHP echo $linkdelimiter;?>" class="text-danger"><i class="fa fa-frown-o fa-fw fa-lg"></i>本日予約 <span class="badge badge-danger"><?PHP print $NOTIFI_C1_HATARAKENAI;?></span></a></li>
-->
<!-- 20171130 -->                

                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-user fa-fw"></i> <?PHP print $admin_name;?> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="userlogout.php?action=logout&<?PHP echo $linkdelimiter;?>"><i class="fa fa-sign-out fa-fw"></i> Logout</a></li>
                    </ul>
                    <!-- /.dropdown-user -->
                </li>
                <!-- /.dropdown -->
            </ul>
            <!-- /.navbar-top-links -->

            <div class="navbar-default sidebar" role="navigation">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                    
                        <li><a href="mmUser.php?SC=dsp_custtop&<?PHP echo $linkdelimiter;?>"><i class="fa fa-home fa-fw"></i>社員スタッフTOP</a></li>


                        <li><a href="mmUser.php?SC=dsp_userschdulelist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>スケジュール確認</a></li>
                        <li><a href="mmUser.php?SC=dsp_usermaile&cs=<?PHP echo $CUST_KHN_ID;?>&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>マイル</a></li>

                        <li><a href="mmUser.php?SC=dsp_usermailesyohinhassoulist&cs=<?PHP echo $CUST_KHN_ID;?>&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>交換商品</a></li>
<br>

                        <li><a href="mmUser.php?SC=dsp_user_rmtchklist&cs=<?PHP echo $CUST_KHN_ID;?>&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>部屋チェック</a></li>
<!--

<?PHP 
if ($WKOPROLLKINTAIUPD == "1" || $WKOPROLLTISOUPD == "1"  || $WKOPROLLOOIRIUPD == "1"   ){
?>

                        <li><a href="mmUser.php?SC=dsp_user_roumusyuttaikinlist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>出退勤</a></li>
<?PHP 
}
?>

<?PHP 
if ($WKOPROLLSCOK == "1" || $WKOPROLLSCSYOKAI == "1"   ){
?>
                        <li><a href="mmUser.php?SC=dsp_user_roumuschdulelist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>スケジュール</a></li>
<?PHP 
}
?>


-->

<!--                        
			<li><a href="mmUser.php?SC=dsp_user_roumuworkplaceoplist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>従業員</a></li>
-->


<!--                        

<?PHP 
if ($WKOPROLLJYUGYOUPD == "1"  ){
?>
                        <li><a href="mmUser.php?SC=dsp_user_roumuuserlist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>従業員</a></li>

<?PHP 
}
?>

<?PHP 
if ($WKOPROLLSCOK == "1"  ){
?>
                        

                        <li><a href="mmUser.php?SC=dsp_user_roumusifttypelist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>シフトタイプ</a></li>


<?PHP 
}
?>

<?PHP 
if ($WKOPROLLSCOK == "1"  ){
?>
                        <li><a href="mmUser.php?SC=dsp_user_roumumailelist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>マイルレベル</a></li>

<?PHP 
}
?>

<?PHP 
if ($WKOPROLLSCOK == "1"  ){
?>
                        <li><a href="mmUser.php?SC=dsp_user_roumumailesyohinlist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>マイル商品</a></li>

<?PHP 
}
?>

<?PHP 
if ($WKOPROLLSCOK == "1"  ){
?>
                        <li><a href="mmUser.php?SC=dsp_user_roumumailezanlist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>マイル残高</a></li>

<?PHP 
}
?>

<?PHP 
if ($WKOPROLLSCOK == "1"  ){
?>
                        <li><a href="mmUser.php?SC=dsp_user_roumumailerirekilist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>マイル履歴</a></li>

<?PHP 
}
?>

<?PHP 
if ($WKOPROLLSCOK == "1"  ){
?>
                        <li><a href="mmUser.php?SC=dsp_user_roumuwkoprolllist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>アクセスレベル</a></li>

<?PHP 
}
?>

<?PHP 
if ($WKOPROLLSCOK == "1"  ){
?>
                        <li><a href="mmUser.php?SC=dsp_user_roumuooirilist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>大入り</a></li>

<?PHP 
}
?>

<?PHP 
if ($WKOPROLLSCOK == "1"  ){
?>
                        <li><a href="mmUser.php?SC=dsp_user_roumukyuryolist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>給料</a></li>

<?PHP 
}
?>

<?PHP 
if ($WKOPROLLSCOK == "1"  ){
?>
                        <li><a href="mmUser.php?SC=dsp_user_roumutokubetulist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>特別手当</a></li>

<?PHP 
}
?>

<?PHP 
if ($WKOPROLLSCOK == "1"  ){
?>
                        <li><a href="mmUser.php?SC=dsp_user_roumukoutuhilist&<?PHP echo $linkdelimiter;?>"><i class="fa fa-user fa-fw"></i>交通費</a></li>
<?PHP 
}
?>

-->

                        
                    </ul>
                </div>
                <!-- /.sidebar-collapse -->
            </div>
            <!-- /.navbar-static-side -->
        </nav>
