<?php
    namespace Controller\Page;

    use Core\Database;
    use Support\Util;
    use Model\News;
    use Model\Product;
    use Model\ViewData;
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
            $data= ViewData::products($this->products);
            Util::view($page,$data);
        }
        private function single($pid){
            $page= 'single_product';
            $data= ViewData::singleProduct($this->products,$pid);
            Util::view($page,$data);
        }
        public function cart(){
            $page= 'cart';
            $data= ViewData::cart($this->products);
            Util::view($page,$data);
        }
    }
?>