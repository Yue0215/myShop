<?php
    define('BASE_PATH', dirname(__DIR__)); //目前專案所處資料夾絕對路徑
    require_once BASE_PATH."/vendor/autoload.php";

    use Core\Util;
    use Core\Database;
    
    use Http\Session;
    session_set_cookie_params([
        'lifetime' => 2592000, //30天後過期
        'path'     => '/',
        'httponly' => true, //不能被JS存取
    ]);
    $t0 = microtime(true);

    session_start();    
    // 設定訪客資料過期時間
    if(Session::get('timeout')===null) Session::set('timeout',time()+60*60*24*30);
    
    require_once BASE_PATH."/app/config/app.php";
    require_once BASE_PATH."/bootstrap/errorLog.php";
    require_once BASE_PATH."/app/core/router.php";
    
?>