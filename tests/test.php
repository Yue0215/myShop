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
<body id='cart'>
<script>
  // 清除購物車紀錄
  // localStorage.clear();
</script>


<?php
  define('BASE_PATH', dirname(__DIR__)); //目前專案所處資料夾絕對路徑
  const BASE_URL= 'http://localhost/myShop';
  const ASSETS_BASE_PATH= 'http://localhost/myShop/public/assets/';
  require_once BASE_PATH."/vendor/autoload.php";

  use Http\Cookie;
  use Http\Session;
  use Core\Database;
  // use Models\Product;
  use Repository\ProductRepository;
  // use Fukuball\Jieba\Jieba;
  // use Fukuball\Jieba\Finalseg;
  // Jieba::init();
  // Finalseg::init();
  
  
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


  // class CartItem{
  //   private int $productId;
  //   private string $name;
  //   private array $optionId;
  //   private array $quantity;

  //   private array $availableOptions; //所有規格id陣列
  //   private array $availableOptionInfo; //規格id=>['name'=>,'price'=>,'img'=>]

  //   public function __construct($data){
  //       $this->productId= $data['productId'];
  //       $this->name= $data['name'];
  //       $this->optionId= $data['optionId'];
  //       $this->quantity= $data['quantity'];
  //       $this->availableOptions= $data['availableOptions'];
  //       $this->availableOptionInfo= $data['availableOptionInfo']; 
  //   }
  //   public function get($attr){
  //       if(is_array($this->$attr)) return $this->$attr ?? [];
  //       return $this->$attr ?? null;
  //   }
  // }
  // $cartItem= new CartItem([
  //   'productId'=> 1,
  //   'name'=> '麵粉123',
  //   'optionId'=> [12],
  //   'quantity'=> [12=>2],
  //   'availableOptions'=> [11,12,13],
  //   'availableOptionInfo'=> [
  //     11=>['name'=>'規格1','price'=>100,'stock'=>10,'img'=>'img/all_items/T世家 伯爵紅茶粉.jpg'],
  //     12=>['name'=>'規格2','price'=>110,'stock'=>20,'img'=>'img/all_items/T世家 凍頂烏龍茶粉.jpg'],
  //     13=>['name'=>'規格3','price'=>120,'stock'=>30,'img'=>'img/all_items/T世家 鐵觀音茶粉.jpg']
  //   ]
  // ]);
?>
<main class="container my-3">
    <div class="mx-0 my-3 pt-3">
        <h1 class="fw-bold mx-3">購物車</h1>
        <div class="mx-3 titleAnimation cartTitle"></div>
    </div>
    <div class="row row-cols-1 g-3 content">

  <?php 
    // require_once BASE_PATH.'/resource/view/component/cartItemUnit.php';

    echo 'Session= ';
    print_r($_SESSION);

    $arr= [];
    var_dump(str_repeat('s',count($arr)));

  ?>

</div>
</main>



  

  <!-- <button class="btn">btn</button>
  <button class="btn btn-primary">btn</button>
  <button class="btn btn-secondary">btn</button>
  <button type="button" class="btn-close" aria-label="Close"></button> -->

<!--JS-->
  <script>
    // localStorage.clear();
  </script>
  <script src="<?=BASE_URL?>/public/assets/js/bootstrap.bundle.min.js"></script>
  <script type="module" src="<?=BASE_URL?>/public/assets/js/main.js"></script>
  <script src="<?=BASE_URL?>/public/assets/js/sweetalert2.all.min.js"></script>
    
</body>

</html>