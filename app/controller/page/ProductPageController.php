<?php
    namespace Controller\Page;

    use Core\Database;
    use Support\Util;
    use Model\News;
    use Model\Product;
    use Model\ViewData\ProductViewData;

    class ProductPageController{
        private Product $products;
        public function __construct(Product $products){
            $this->products= $products;
        }
        public function index(){
            $index= $_GET['index']??null;
            if(!isset($index) || !ctype_digit($index)){
                $this->list();
            }else{
                $this->single($index);
            }
        }
        private function list(){
            // $class,$page=1,$sort=null,$stb=true
            $page= 'products';
            $pageNum= $_GET['page']??1;
            $param= [];
            $pageInfo= ['page','sort'];
            foreach($pageInfo as $p){
                if(isset($_GET[$p])) $param[$p]= $_GET[$p];
            }
            if(!empty($_GET['class'])){
                $param['class']= $_GET['class'];
                $data= ProductViewData::classPoducts($this->products,$param);
            }else if(!empty($_GET['relevant'])){
                $param['relevant']= $_GET['relevant'];
                $data= ProductViewData::relevantPoducts($this->products,$param);
            }else if(!empty($_GET['search'])){
                $param['search']= $_GET['search'];
                $data= ProductViewData::searchPoducts($this->products,$param);
            }
            // switch($type){
            //     case 'class':
            //         ProductViewData::classPoducts($this->products,)
            //         break;
            //     case 'search':
            //         break;
            //     case 'relevant':
            //         break;
            //     case 'priceRange':
            //         break;
            //     default:
            //         ProductViewData::products($this->products);
            // }


            // $data= ProductViewData::products($this->products);
            Util::view($page,$data);
        }
        private function single($pid){
            $page= 'single_product';
            $data= ProductViewData::singleProduct($this->products,$pid);
            Util::view($page,$data);
        }
        public function cart(){
            $page= 'cart';
            $data= ProductViewData::cart($this->products);
            Util::view($page,$data);
        }
    }
?>