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
<body id='home'>
<script>
  // 清除購物車紀錄
  localStorage.clear();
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
  // use Repository\ProductRepository;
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
  infoReset();





  class Product{
    private int $id;
    private string $name;
    private string $searchWords;
    private string $status;
    private string $category;
    private string $shippingType;
    private string $origin;
    private string $manufacturer;
    private string $description;
    private array $imgs;
    private array $productOptions;

    public function get($attr){
        if(is_array($this->$attr)) return $this->$attr ?? [];
        return $this->$attr ?: null;
    }
    public function set($attr,$value){
        $this->$attr= $value;
    }
    public function getFirstAvailableOption(){
        foreach($this->productOptions as $option){
            if($option->get('stock')>0) return $option->get('id');
        }
        return null;
    }
  }


  class ProductCard{
    private int $id;
    private string $name;
    private string $status;
    private array $imgs;
    private array $priceRange;
    private array $productOptions;

    public function get($attr){
        if(is_array($this->$attr)) return $this->$attr ?? [];
        return $this->$attr ?: null;
    }
    public function set($attr,$value){
        $this->$attr= $value;
    }
    public function getFirstAvailableOption(){
        foreach($this->productOptions as $option){
            if($option->get('stock')>0) return $option->get('id');
        }
        return null;
    }
  }
  class ProductOption{
    public int $id;
    public string $name;
    public string $status;
    public string $size;
    public string $ingredient;
    public int $price;
    public int $stock;
    public \DateTime $launchTime;
    public array $imgs;

    public function get($attr){
        if(is_array($this->$attr)) return $this->$attr ?? [];
        return $this->$attr ?: null;
    }
    public function set($attr,$value){
        $this->$attr= $value;
    }
  }
  
  // $product= new Product();
  // $product->set('id',1);
  // $product->set('name','麵粉123');
  // $product->set('status','上架中');
  // $product->set('imgs',['img/all_items/水手牌特級強力粉(高筋麵粉).jpg','/img/all_items/水手牌法國麵包粉.jpg']);
  // $product->set('searchWords','麵粉');
  // $product->set('category','烘焙用粉');
  // $product->set('shippingType','一般配送');
  // $product->set('origin','台灣');
  // $product->set('manufacturer','製造商1');
  // $product->set('description','產品說明');

  // $opt1= new ProductOption();
  // $opt1->set('id',1001);
  // $opt1->set('name','規格1');
  // $opt1->set('status','上架中');
  // $opt1->set('size','尺寸1');
  // $opt1->set('ingredient','成分1');
  // $opt1->set('price',100);
  // $opt1->set('stock',0);
  // $opt1->set('launchTime',new DateTime());
  // $opt1->set('imgs',['img/all_items/日本東洋精糖三溫糖.jpg']);

  // $opt2= new ProductOption();
  // $opt2->set('id',1002);
  // $opt2->set('name','規格2');
  // $opt2->set('status','上架中');
  // $opt2->set('size','尺寸2');
  // $opt2->set('ingredient','成分2');
  // $opt2->set('price',120);
  // $opt2->set('stock',10);
  // $opt2->set('launchTime',new DateTime());
  // $opt2->set('imgs',['img/all_items/三能 SN4127 木柄直型羊毛刷.jpg','img/all_items/三能 SN4128 木柄直型羊毛刷.jpg']);

  // $opt3= new ProductOption();
  // $opt3->set('id',1003);
  // $opt3->set('name','規格3');
  // $opt3->set('status','上架中');
  // $opt3->set('size','尺寸3');
  // $opt3->set('ingredient','成分3');
  // $opt3->set('price',110);
  // $opt3->set('stock',12);
  // $opt3->set('launchTime',new DateTime());
  // $opt3->set('imgs',['img/all_items/日本東洋精糖上白糖.jpg']);

  // $product->set('productOptions',[$opt1,$opt2,$opt3]);

  // $relevantProduct= new ProductCard();
  // $relevantProduct->set('id',1);
  // $relevantProduct->set('name','麵粉123');
  // $relevantProduct->set('status','上架中');
  // $relevantProduct->set('imgs',['img/all_items/水手牌特級強力粉(高筋麵粉).jpg','/img/all_items/水手牌法國麵包粉.jpg']);
  // $relevantProduct->set('priceRange',[100,120]);
  // $relevantProduct->set('productOptions',[$opt1,$opt2,$opt3]);

  // $relevantProducts[]= $relevantProduct;
  $savedItems= [12,23];
?>
<!-- <div class="container">
  <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 mt-2 mb-5"> -->

  <!-- <?php //require_once BASE_PATH."/resource/view/single_product.php"; ?> -->

  <!-- </div>
</div> -->



  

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