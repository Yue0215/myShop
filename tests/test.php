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
    <link rel="stylesheet" href="http://localhost/myShop/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="http://localhost/myShop/public/assets/css/style.css">
    <title>Test</title>
    <link rel="icon" type="image/x-icon" href="http://localhost/myShop/public/assets/img/shop/webIcon.jpg">
</head>
<body>
<script>
  // 清除購物車紀錄
  localStorage.clear();
</script>
<h1>Success!</h1>


<?php
  define('BASE_PATH', dirname(__DIR__)); //目前專案所處資料夾絕對路徑
  require_once BASE_PATH."/vendor/autoload.php";
  use Http\Cookie;
  use Http\Session;
  use Core\Database;
  use Models\Product;
  use Repository\ProductRepository;
  use Fukuball\Jieba\Jieba;
  use Fukuball\Jieba\Finalseg;
  Jieba::init();
  Finalseg::init();
  
  
  const PAGELINKWINDOW= 2;
  session_start();
  function infoReset(){
    $sp= session_get_cookie_params();
    //清除登入資料、收藏商品資料
    Cookie::set(session_name(),'',time()-60,$sp['path'],$sp['domain'],$sp['secure'],$sp['httponly']);
    Cookie::set('savedItems','', time()-60, path:'/', httponly:true);
    Session::clear();
  }
  // infoReset();

  $productRepository= new ProductRepository(new Database());
  // $product= $productRepository->getListByConditions(['status'=>'上架中','category'=>'烘焙用粉','priceRange'=>[100,500],'sort'=>'priceLth']);
  $product= $productRepository->getListByPrice();
  var_dump($product);
  // $arr= ['arrItem1'];
  // echo implode(', ',$arr);

  
?>
  <button class="btn">btn</button>
  <button class="btn btn-primary">btn</button>
  <button class="btn btn-secondary">btn</button>
  <button type="button" class="btn-close" aria-label="Close"></button>

<!--JS-->
  <script>
    // localStorage.clear();
  </script>
  <script src="<?=BASE_URL?>assets/js/bootstrap.bundle.min.js"></script>
  <script type="module" src="<?=BASE_URL?>assets/js/main.js"></script>
  <script src="<?=BASE_URL?>assets/js/sweetalert2.all.min.js"></script>
    
</body>

</html>