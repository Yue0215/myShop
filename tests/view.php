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
<body id="manager">
<?php
    define('BASE_PATH', dirname(__DIR__)); //目前專案所處資料夾絕對路徑
    const BASE_URL= 'http://localhost/myShop';
    const ASSETS_BASE_PATH= 'http://localhost/myShop/public/assets/';
    require_once BASE_PATH."/vendor/autoload.php";


    use Http\Session;
    use Core\Database;
    use Repository\ProductRepository;
    $pr= new ProductRepository(new Database());
    $pid= 92;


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

    $opt1= new ProductOption();
    $opt1->set('id',1001);
    $opt1->set('name','規格1');
    $opt1->set('status','上架中');
    $opt1->set('size','尺寸1');
    $opt1->set('ingredient','成分1');
    $opt1->set('price',100);
    $opt1->set('stock',0);
    $opt1->set('launchTime',new DateTime());
    $opt1->set('imgs',['img/all_items/日本東洋精糖三溫糖.jpg']);

    $opt2= new ProductOption();
    $opt2->set('id',1002);
    $opt2->set('name','規格2');
    $opt2->set('status','上架中');
    $opt2->set('size','尺寸2');
    $opt2->set('ingredient','成分2');
    $opt2->set('price',120);
    $opt2->set('stock',10);
    $opt2->set('launchTime',new DateTime());
    $opt2->set('imgs',['img/all_items/三能 SN4127 木柄直型羊毛刷.jpg','img/all_items/三能 SN4128 木柄直型羊毛刷.jpg']);

    $opt3= new ProductOption();
    $opt3->set('id',1003);
    $opt3->set('name','規格3');
    $opt3->set('status','上架中');
    $opt3->set('size','尺寸3');
    $opt3->set('ingredient','成分3');
    $opt3->set('price',110);
    $opt3->set('stock',12);
    $opt3->set('launchTime',new DateTime());
    $opt3->set('imgs',['img/all_items/日本東洋精糖上白糖.jpg']);

    // $product->set('productOptions',[$opt1,$opt2,$opt3]);

    $productCard= new ProductCard();
    $productCard->set('id',1);
    $productCard->set('name','麵粉123');
    $productCard->set('status','上架中');
    $productCard->set('imgs',['img/all_items/水手牌特級強力粉(高筋麵粉).jpg','/img/all_items/水手牌法國麵包粉.jpg']);
    $productCard->set('priceRange',[100,120]);
    $productCard->set('productOptions',[$opt1,$opt2,$opt3]);


    $id= $productCard->get('id');
    $name= $productCard->get('name');
    $imgs= $productCard->get('imgs')??[DEFAULT_PRODUCT_IMG];
    $status= $productCard->get('status');
    $borderColor= ($status==='上架中'?' border-primary':' border-secondary');
    $options= $productCard->get('productOptions');
    $priceRange= implode('-',$productCard->get('priceRange'));
    $firstAvailableOpt= $productCard->getFirstAvailableOption();
?>
<div class="row row-cols-4">


<article class="productInfo col align-self-stretch" data-productid="<?=$id?>">
    <div class="position-relative text-center py-2 border border-2 rounded-2<?=$borderColor?>">
        <div class="text-center mb-3 py-1 fw-bold productID"><?=$id?></div>
        <div class="infoBack position-absolute d-flex flex-column flex-xl-row justify-content-center justify-content-xl-around w-100 h-100 align-items-center px-2">
            <!-- 更改/刪除鍵 -->
            <button type="button" class="btn btn-primary fw-bold mb-5 mb-xl-0" data-bs-toggle="modal" data-bs-target="#productInfoDetail" data-productid=<?=$id?>>
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                </svg>
            </button>                                                
            <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#deleteProduct" data-productid=<?=$id?>>
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
                </svg>
            </button>
        </div>
        <img src="<?=ASSETS_BASE_PATH.$imgs[0]?>" class="w-75" alt="商品照片">
        <div class="card-body text-center mt-3">
            <p class="card-text fs-4 fw-bold"><?=$name?></p>
        </div>    
    </div>
</article>


<?php require BASE_PATH.'/resource/view/component/managerView/manageProduct.php';?>
</div>


    <script src="<?=ASSETS_BASE_PATH?>js/bootstrap.bundle.min.js"></script>
    <script type="module" src="<?=ASSETS_BASE_PATH?>js/main.js"></script>
    <script src="<?=ASSETS_BASE_PATH?>js/sweetalert2.all.min.js"></script>
</body>
</html>