<?php
    
    use Core\Container;
    use Controller\PageController\HomeController;
    use Controller\PageController\AuthController;

    $request= str_replace('/myShop','',$_SERVER['REQUEST_URI']);
    // echo $_SERVER['REQUEST_URI'];
    $routes = [
        '/index' => ['controller'=>HomeController::class, 'method'=>'index'],
        '/products' => ['controller'=>ProductController::class, 'method'=>'set'],
        '/auth' => ['controller'=>AuthController::class, 'method'=>'auth'],
        '/member' => ['controller'=>AuthController::class, 'method'=>'member']
        // '/cart' => CartController::class,
        // '/login' => AuthController::class

    ];
    if(isset($_GET['request'])){
        require_once BASE_PATH.'/app/controller/logic_controller/'.$_GET['request'].'.php';
    }else{
        $container= new Container();
        if(isset($routes[$request])){
            $route= $routes[$request];
            $controller= $container->get($route['controller']);
            $controller->{$route['method']}();
        }else{
            echo '頁面不存在';
            http_response_code(404);
            
            // 5秒後重導向首頁
        }
    }
    
    

    // 邏輯處理
    // if(!empty($_GET['request'])){
    //     require_once BASE_PATH."/src/controller/{$_GET['request']}.php";
    // }else{
    // // 頁面
    //     $page= $_GET["page"]??'';
    //     if($page=='test'){
    //         require_once BASE_PATH.'/tests/test.php';
    //     }else if(in_array($page,WEB_NEED_AUTH_PAGE)){
    //         require_once BASE_PATH.'/app/middleware/auth.php';
    //     }else if(in_array($page,WEB_PAGE)){
    //         require_once BASE_PATH.'/app/controller/page_controller.php';
    //     }else{
    //         http_response_code(404);
    //         echo '頁面不存在';
    //     }
    // }

?>