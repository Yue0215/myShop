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
    use Support\Util;
    $pr= new ProductRepository(new Database());
    $pid= 92;


    class Cart{
        private array $cartItems;
        private int $totalPrice;
        private int $purchasebleItemQuantity;

        public function __construct($cartItems){
            $this->cartItems= $cartItems;
            $this->updateCartInfo();
        }
        public function updateCartInfo(){
            $purchasebleItemQuantity= 0;
            $totalPrice= 0;
            foreach($this->cartItems as $pid=>$cartItem){
                $selectedOptions= $cartItem->get('selectedOptions');
                $purchasebleItemQuantity+= count($selectedOptions);
                $totalPrice+= $cartItem->getSelectedPrice();
            }
            $this->purchasebleItemQuantity= $purchasebleItemQuantity;
            $this->totalPrice= $totalPrice;
        }

        public function getCartItems(){
            return $this->cartItems;
        }
        public function getPurchasebleItemQuantity(){
            return $this->purchasebleItemQuantity;
        }
        public function getCartItem($id){
            return $this->cartItems[$id];
        }
        public function getCartPrice(){
            return $this->totalPrice;
        }
        public function addNew($pid,$info){
            $this->cartItems[$pid]= $info;
            $this->updateCartInfo();
        }
        public function changeOption(){

        }
        public function addOption(){

        }
        public function editQuantity(){

        }

    }

    class CartItem{
        private int $id;
        private string $name;
        private array $selectedOptions; //[oid=>quantity]
        private array $availableOptionInfo; //規格id=>['name'=>,'price'=>,'stock'=>,'img'=>]

        public function __construct($data){
            $this->id= $data['id'];
            $this->name= $data['name'];
            $this->selectedOptions= $data['selectedOptions'];
            $this->availableOptionInfo= $data['availableOptionInfo']; 
        }
        public function get($attr){
            if(is_array($this->$attr)) return $this->$attr ?? [];
            return $this->$attr ?? null;
        }
        public function getOptionQuantity($option){
            return $this->selectedOptions[$option] ?? null;
        }
        public function getSelectedPrice(){
            $totalPrice= 0;
            foreach($this->selectedOptions as $oid=>$quantity){
                $totalPrice+= $this->availableOptionInfo[$oid]['price']*$quantity;
            }
            return $totalPrice;
        }
        public function changeOption(){

        }
        public function addOption(){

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

    

    $data1= ['id'=>90, 'name'=>'焙蒂絲 簡易計時器', 'selectedOptions'=>[126=>1], 'availableOptionInfo'=>[126=>['name'=>'簡易計時器', 'price'=> 100, 'stock'=>150, 'img'=>'img/all_items/焙蒂絲 簡易計時器.jpg']] ];
    $data2= ['id'=>53, 'name'=>'三能 活動凸點蛋糕模(陽極)', 'selectedOptions'=>[58=> 4], 'availableOptionInfo'=>[57=>['name'=>'SN5026(6吋)', 'price'=>220, 'stock'=>300, 'img'=>'img/all_items/三能 活動凸點蛋糕模(陽極).jpg'], 58=>['name'=>'SN5036(7吋) ', 'price'=>271, 'stock'=>150, 'img'=>'img/all_items/三能 活動凸點蛋糕模(陽極).jpg'], 59=>['name'=>'SN5046(8吋) ', 'price'=>329, 'stock'=>150, 'img'=>'img/all_items/三能 活動凸點蛋糕模(陽極).jpg']]];

    $cartItem1= new CartItem($data1);
    $cartItem2= new CartItem($data2);

    $cart= new Cart([$cartItem1,$cartItem2]);


    $cartItems= $cart->getCartItems();
    $totalPrice= $cart->getCartPrice();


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

    // // $product->set('productOptions',[$opt1,$opt2,$opt3]);

    // $productCard= new ProductCard();
    // $productCard->set('id',1);
    // $productCard->set('name','麵粉123');
    // $productCard->set('status','上架中');
    // $productCard->set('imgs',['img/all_items/水手牌特級強力粉(高筋麵粉).jpg','/img/all_items/水手牌法國麵包粉.jpg']);
    // $productCard->set('priceRange',[100,120]);
    // $productCard->set('productOptions',[$opt1,$opt2,$opt3]);


    // $id= $productCard->get('id');
    // $name= $productCard->get('name');
    // $imgs= $productCard->get('imgs')??[DEFAULT_PRODUCT_IMG];
    // $status= $productCard->get('status');
    // $borderColor= ($status==='上架中'?' border-primary':' border-secondary');
    // $options= $productCard->get('productOptions');
    // $priceRange= implode('-',$productCard->get('priceRange'));
    // $firstAvailableOpt= $productCard->getFirstAvailableOption();
?>


<?php require 'tem.php';?>


    <script src="<?=ASSETS_BASE_PATH?>js/bootstrap.bundle.min.js"></script>
    <script type="module" src="<?=ASSETS_BASE_PATH?>js/main.js"></script>
    <script src="<?=ASSETS_BASE_PATH?>js/sweetalert2.all.min.js"></script>
</body>
</html>