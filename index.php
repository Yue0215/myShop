<?php
    // if(!isset($_COOKIE["savedItems"])){
    //     setcookie('savedItems','[]', time()+60*60*24*30, path:'/', httponly:true);
    //     setcookie('savedExpires',time()+60*60*24*30, time()+60*60*24*30, path:'/', httponly:true);
    // }
    session_set_cookie_params([
        'lifetime' => 2592000, //30天後過期
        'path'     => '/',
        'httponly' => true, //不能被JS存取
    ]);
    session_start();

    define('BASE_PATH',__DIR__); //目前檔案所處資料夾絕對路徑
    define('BASE_URL','http://localhost/myShop/');

    require_once BASE_PATH."/vendor/autoload.php";
    if(!empty($_GET['request'])){
        require_once BASE_PATH."/src/controller/{$_GET['request']}.php";
    }else{        
        $page= $_GET["page"]??'index';
        if(!in_array($page,['index','news','cart','auth','member','products','single_product'])){
            http_response_code(404);
            echo '頁面不存在';
        }else{
            require_once BASE_PATH.'/view/layout.php';
        }
    }
?>