<?php
    use Core\Container;
    // use Core\AuthProcessing;
    use Http\Session;
    use Support\Util;

    use Service\AuthProcessing;
    use Controller\Action\AuthActionController;
    use Controller\Action\CartActionController;
    use Controller\Action\SaveActionController;
    use Controller\Action\ManagerActionController;
    use Controller\Action\MemberActionController;

    use Controller\Page\HomePageController;
    use Controller\Page\AuthPageController;
    use Controller\Page\systemManagementPageController;
    use Controller\Page\ProductPageController;
    use Controller\Page\CartPageController;
    use Controller\Page\NewsPageController;
    use Controller\Page\StaticPageController;
    

    preg_match("/\/myShop(\/\w+?)((\/|\?).+?)?$/",$_SERVER['REQUEST_URI'],$matches);
    // echo "url= {$_SERVER['REQUEST_URI']}";
    $request= $matches[1]??'';
    // $request= str_replace('/myShop','',$_SERVER['REQUEST_URI']);
    // echo $request;
    // echo $_GET['index']??'null';
    $page = [
        '/home' => ['controller'=>HomePageController::class, 'method'=>'index', 'needAuth'=>false],
        '/products' => ['controller'=>ProductPageController::class, 'method'=>'index', 'needAuth'=>false],
        '/auth' => ['controller'=>AuthPageController::class, 'method'=>'auth', 'needAuth'=>false],
        '/member' => ['controller'=>AuthPageController::class, 'method'=>'member', 'needAuth'=>true],
        '/manager' => ['controller'=>AuthPageController::class, 'method'=>'manager', 'needAuth'=>true],
        '/system_management' => ['controller'=>systemManagementPageController::class, 'method'=>'systemManagement', 'needAuth'=>true],
        '/cart' => ['controller'=>CartPageController::class, 'method'=>'index', 'needAuth'=>false],
        '/order_check' => ['controller'=>CartPageController::class, 'method'=>'orderCheck', 'needAuth'=>true],
        '/news' => ['controller'=>NewsPageController::class, 'method'=>'index', 'needAuth'=>false],
        '/shopping_notes' => ['controller'=>StaticPageController::class, 'method'=>'shoppingNotes', 'needAuth'=>false],
        '/about_us' => ['controller'=>StaticPageController::class, 'method'=>'aboutUs', 'needAuth'=>false],
        // '/login' => AuthController::class

    ];
    $action=[
        'auth' => ['controller'=> AuthActionController::class, 'needAuth'=>false],
        'cart' => ['controller'=> CartActionController::class, 'needAuth'=>false],
        'save' => ['controller'=> SaveActionController::class, 'needAuth'=>false],
        'manager' => ['controller'=> ManagerActionController::class, 'needAuth'=>true],
        'member' => ['controller'=> MemberActionController::class, 'needAuth'=>true],
    ];

    $container= new Container();
    $requestParam= $_GET['request']??null;

    //邏輯處理
    if(isset($requestParam) && isset($action[$requestParam])){
        // echo "controller: {$action[$requestParam]";
        //操作是否需要權限
        if($action[$requestParam]['needAuth'] && !AuthProcessing::check()){
            // Session::close();
            return json_encode(['status'=>false]); 
            exit;
        }
        $controller= $container->get($action[$requestParam]['controller']);
        if(str_contains($_SERVER['CONTENT_TYPE'],'multipart/form-data')){
            $method= $_POST['type'];
            $controller->$method();
        }else{
            $param= json_decode(file_get_contents('php://input'), true);
            $method= $param['type'];
            // echo "type= $method";
            $controller->$method($param);
        }
        // require_once BASE_PATH.'/app/controller/action/'.$_GET['request'].'ActionController.php';
    
    //頁面    
    }else if(isset($page[$request])){
        //頁面是否需要權限
        if($page[$request]['needAuth'] && !AuthProcessing::check()){
            // Session::close();
            header("Location: auth",true);
            exit;
        }else if($request==='/auth' && AuthProcessing::check()){
            if(AuthProcessing::isManager()){
                header("Location: manager",true);
            }else if(AuthProcessing::isMember()){
                header("Location: member",true);
            }
            
            exit;
        }
        Session::close(); //頁面不會更改Session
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