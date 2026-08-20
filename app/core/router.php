<?php
    use Core\Container;
    use Support\Util;
    use Controller\Action\AuthActionController;
    use Controller\Action\CartActionController;
    use Controller\Action\SaveActionController;
    use Controller\Action\ProductActionController;
    use Controller\Action\ManagerActionController;
    use Controller\Action\MemberActionController;

    use Controller\Page\HomePageController;
    use Controller\Page\AuthPageController;
    use Controller\Page\ProductPageController;
    use Controller\Page\NewsPageController;
    use Controller\Page\StaticPageController;

    preg_match("/\/myShop(\/\w+?)((\/|\?).+?)?$/",$_SERVER['REQUEST_URI'],$matches);
    // echo $_SERVER['REQUEST_URI'];
    $request= $matches[1]??'';
    // $request= str_replace('/myShop','',$_SERVER['REQUEST_URI']);
    // echo $request;
    // echo $_GET['index']??'null';
    $page = [
        '/home' => ['controller'=>HomePageController::class, 'method'=>'index'],
        '/products' => ['controller'=>ProductPageController::class, 'method'=>'index'],
        '/auth' => ['controller'=>AuthPageController::class, 'method'=>'auth'],
        '/member' => ['controller'=>AuthPageController::class, 'method'=>'member'],
        '/manager' => ['controller'=>AuthPageController::class, 'method'=>'auth'],
        '/cart' => ['controller'=>ProductPageController::class, 'method'=>'cart'],
        '/news' => ['controller'=>NewsPageController::class, 'method'=>'index'],
        '/shopping_notes' => ['controller'=>StaticPageController::class, 'method'=>'shoppingNotes'],
        '/about_us' => ['controller'=>StaticPageController::class, 'method'=>'aboutUs'],
        // '/login' => AuthController::class

    ];
    // $dynamicPage = [
    //     '/news/{id}' => ['controller'=>NewsPageController::class, 'method'=>'single'],
    // ]
    $action=[
        'auth' => AuthActionController::class,
        'cart' => CartActionController::class,
        'save' => SaveActionController::class,
        'products' => ProductActionController::class,
        'manager' => ManagerActionController::class,
        'member' => MemberActionController::class,
        // 'itemFilter' => ItemSortActionController::class,
    ];

    $container= new Container();
    $requestParam= $_GET['request']??null;

    if(isset($requestParam) && isset($action[$requestParam])){
        // $route= $action[$requestParam];
        // echo "controller: {$action[$requestParam]}";
        $controller= $container->get($action[$requestParam]);
        $param= json_decode(file_get_contents('php://input'), true);
        $method= $param['type'];
        $controller->$method($param);
        // require_once BASE_PATH.'/app/controller/action/'.$_GET['request'].'ActionController.php';
    }else if(isset($page[$request])){
        $route= $page[$request];
        $controller= $container->get($route['controller']);
        $controller->{$route['method']}();
    }else{
        Util::noPage();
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