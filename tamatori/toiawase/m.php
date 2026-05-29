<?php
//
//	メイン
//
////////////////////////////////////////////////////
//セッション
//        require_once("Common.php");
        session_start();
//セッション

//メインのルーチン
// 文字セットの定義
define("CHARSET", "UTF-8");

$debug_sql='';

//$testflg=1;  //テスト
$testflg=0;  //本番

// ヘッダー送信
header("Content-Type: text/html; charset=".CHARSET);


//言語設定、内部エンコーディングを指定する
mb_language("Japanese");
mb_internal_encoding ("UTF-8");

//echo "test 1\n";

//定数と参照ライブラリ、フォーム変数の読み込み
require_once("./dom01.php");

//echo "test 2\n";

require_once("./head.php");

//echo "test 3\n";

//サブページの呼び出し
if (strlen($SC)){
	if (file_exists ( "./phdsp/".$SC.".php" )){
		require("./phdsp/".$SC.".php");
	}else{
		echo "<a href=\"".$PCSSL_10."\" >".$PCSSL_10."(1)</a>"."\n";
	}
}else if (strlen($sc)){
	if (file_exists ( "./phdsp/".$sc.".php" )){
		require("./phdsp/".$sc.".php");
	}else{
		echo "<a href=\"".$PCSSL_10."\" >".$PCSSL_10."(2)</a>"."\n";
	}
}else{
	echo "<a href=\"".$PCSSL_10."\" >".$PCSSL_10."(0)</a>"."\n";
}


?>