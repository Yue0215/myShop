<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- google字體 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+JP:wght@300;400;500;600;700&family=Yusei+Magic&family=Zen+Maru+Gothic:wght@300;400;500;700&family=Zen+Old+Mincho&display=swap" rel="stylesheet">
    <!--CSS-->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Test</title>
    <link rel="icon" type="image/x-icon" href="assets/img/shop/webIcon.jpg">
</head>
<body>
    
<h1>Success!</h1>


<?php
  use Http\Cookie;
  use Http\Session;
  use Core\Database;
  use Model\Member;
  define('BASE_PATH', dirname(__DIR__)); //目前專案所處資料夾絕對路徑
  require_once BASE_PATH."/vendor/autoload.php";
  
  // $need= new ReflectionClass(Member::class);
  // $param= ($need->getConstructor())->getParameters();
  // foreach($param as $p){
  //   var_dump($p->getType());
  // }
  // $container= new Container();
  // $test= $container->get(Member::class);
  // $test= new ReflectionClass(Test::class);
  // echo count(($test->getConstructor())->getParameters());
  // $test->init();

  // echo 'base url='.BASE_URL;
  // echo (empty(' ')?'true':'false');
  class Container{
    private $instace= [];
    public function get($class){
      if(isset($this->instance[$class])){
        return $this->instance[$class];
      }else{
        return $this->build($class);
      }
    }
    // public function get($class){
    //   $rf= new ReflectionClass($class);
    //   $constructor= $rf->getConstructor();
    //   if($constructor){
    //     $param= $constructor->getParameters();
    //     if(count($param)===0){
    //       $obj= new $class();
    //       $this->dependency[$class]= $obj;
    //       return $obj;
    //     }else{
    //       $need= [];
    //       foreach($param as $p){
    //         try{
    //           $type= ($p->getType())->getName();
    //           if(!isset($this->dependency[$type])){
    //             $this->get(($p->getType())->getName());
    //           }
    //           $need[]= $this->dependency[$type];
    //         }catch(Exception $e){
    //           $e->getMessage();             
    //         }
    //       }
    //       $obj= new $class(...$need);
    //       $this->dependency[$class]= $obj; 
    //       $need= [];
    //       return $obj;
    //     }
    //   }else{
    //     $obj= new $class();
    //     $this->dependency[$class]= $obj;
    //     return $obj;
    //   }
    // }
    private function build($class){
      $rf= new ReflectionClass($class);
      $constructor= $rf->getConstructor();
      if(!isset($constructor) || empty($constructor->getParameters())){
        return new $class();
      }else{
        $dependency= $this->findDependency($constructor);
        return new $class(...$dependency);
      }
    }
    private function findDependency($constructor){
      $dependency= [];
      $param= $constructor->getParameters();
      foreach($param as $p){
        $type= ($p->getType())->getName();
        $dependency[]= $this->get($type);
      }
      return $dependency;
    }
  }


  class Test{
    public function __construct(){
      echo 'initialize successful';
    }
    function init(){
      echo 'hello';
    }
  }

  function infoReset(){
    $sp= session_get_cookie_params();
    //清除登入資料、收藏商品資料
    Cookie::set(session_name(),'',time()-60,$sp['path'],$sp['domain'],$sp['secure'],$sp['httponly']);
    Cookie::set('savedItems','', time()-60, path:'/', httponly:true);
    Session::clear();
  }
  // infoReset();
  var_dump(json_decode('null'));
?>
<!--JS-->
    <script src="<?=BASE_URL?>assets/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="<?=BASE_URL?>assets/js/main.js"></script>
    <script src="<?=BASE_URL?>assets/js/sweetalert2.all.min.js"></script>
    <script>
      // 清除購物車紀錄
      localStorage.clear();
    </script>
</body>

</html>