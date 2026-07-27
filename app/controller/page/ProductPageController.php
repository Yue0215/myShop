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
            $page= 'products';
            $pageNum= $_GET['page']??1;
            if(!empty($_GET['class'])){
                $data= ProductViewData::classPoducts($this->products,$_GET['class'],$pageNum);
            }else if(!empty($_GET['relevant'])){
                $data= ProductViewData::relevantPoducts($this->products,$_GET['relevant'],$pageNum);
            }else if(!empty($_GET['search'])){
                $data= ProductViewData::searchPoducts($this->products,$_GET['search'],$pageNum);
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