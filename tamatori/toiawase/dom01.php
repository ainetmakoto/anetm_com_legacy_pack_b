<?php

//環境設定
//$PCMOJPATH="/home/homepage/public_html/kdts";
$PCMOJPATH="/home/tamatori/www";




//環境変数
//$CALDOMAIN=$ENV{"HTTP_HOST"};

//ここだけ
//$CALDOMAIN='www.godock';
//$SSLCALDOMAIN='www.godock';
$CALDOMAIN='tamatori.sakura.ne.jp';
$SSLCALDOMAIN='tamatori.sakura.ne.jp';


//本番環境ＣＧＩルート
$PCSSL_10 = "https://$SSLCALDOMAIN/tamatori/toiawase";	//ＳＳＬ
$PCSSL_20 = "https://$CALDOMAIN/tamatori/toiawase";	//通常

//ホーム本番環境
$PCHOME_10 = "https://$CALDOMAIN/tamatori/toiawase/";

////イメージファイルの格納場所
//$PCIMAGFILE = "http://$CALDOMAIN/images";
$PCIMAGFILE = './images';

//MySQLパス(docin.php に記述)
//MySQL テンポラリパス（アプリ独自）
$bakuppath = "$PCMOJPATH/CT/";


//メール設定
//$sendmail = '/usr/lib/sendmail';
$sendmail = '/usr/sbin/sendmail';

//トランザクションの有無
//$PC_db_traflg=0;	//トランザクション機能なし
$PC_db_traflg=1;	//トランザクション機能あり	

//Smatyの有無
$PC_SmatyOnflg=0;	//Smaty機能なし
//$PC_SmatyOnflg=1;	//Smaty機能あり	


//サービスネーム
$PC_SERVICE_NAME='RNK';

//サービス公開アドレス
$PC_SERVICE_OPENEMAIL='reg@tamatori.sakura.ne.jp';

//サービス非公開アドレス（返信を受け付けないアドレス）
$PC_SERVICE_CLOSEEMAIL='reg@tamatori.sakura.ne.jp';

//サービス非公開アドレス（エラー処理アドレス）
$PC_SERVICE_ERREMAIL='emailerr@tamatori.sakura.ne.jp';


//どうも、5.1.0からデフォルトタイムゾーンを設定しないといけないみたい
//設定は、date_default_timezone_set関数で定義するか、php.iniで設定するかです。
//注意: PHP 5.1.0 以降（日付/時刻 関数が書き直されてから）、
//タイムゾーンを 正しく設定せずに日付/時刻関数をコールすると E_NOTICE が発生し、
//またシステムの設定や TZ 環境変数を 使用すると E_STRICT が発生するようになりました。
date_default_timezone_set('Asia/Tokyo');

//デバッグ時は、Onにします
//ini_set('display_errors', 'On');
//デバッグしないときは、上記 ini_set('display_errors', 'On') をコメントにする事！

?>