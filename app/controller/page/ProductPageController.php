<?php
    namespace Controller\Page;

    use Core\Database;
    use Support\Util;
    use Model\News;
    use Repository\ProductRepository;
    use Model\ViewData\ProductViewData;

    class ProductPageController{
        private ProductRepository $pr;
        public function __construct(ProductRepository $pr){
            $this->pr= $pr;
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
            // 顯示篩選: *價格區間, 類別(相關商品), 運送方式, 關鍵字
            // 排序: *排序(上架時間、價格從高到低、價格從低到高)
            // ?category= /keyword= /relevant= &shippingType= &sort= &min= &max= &page=
            $page= 'products';
            if(isset($_GET['page']) && (!ctype_digit($_GET['page']) || (int)$_GET['page']<1)){
                http_response_code(404);
                Util::view('404',lite_navbar:true);
                exit;
            }
            $pageNum= (int)($_GET['page']??1);
            $conditions= [];
            if(isset($_GET['search'])){
                $conditions['keyword']= $_GET['search'];
            }else if(isset($_GET['relevant'])){
                $conditions['explode']= $_GET['relevant'];
            }else if(isset($_GET['category'])){
                $conditions['category']= $_GET['category'];
            }
            if(isset($_GET['shippingType'])){
                $conditions['shippingType']= $_GET['shippingType'];
            }
            if(isset($_GET['min']) || isset($_GET['max'])){
                $priceRange= [($_GET['min']??0)];
                if(isset($_GET['max'])) $priceRange[]= $_GET['max'];
                $conditions['priceRange']= $priceRange;
            }
            if(isset($_GET['sort'])){
                $conditions['sort']= $_GET['sort'];
            }
            if($pageNum!=1){
                $offset= ($pageNum-1)*PRODUCTS_NUMBER_PER_PAGE;
                $conditions['limit']= [$offset,PRODUCTS_NUMBER_PER_PAGE];
            }else{
                $conditions['limit']= PRODUCTS_NUMBER_PER_PAGE;
            }

            $data= ProductViewData::products($this->pr,$conditions,$pageNum);
            Util::view($page,$data);
        }
        private function single($pid){
            $page= 'single_product';
            $data= ProductViewData::singleProduct($this->pr,$pid);
            Util::view($page,$data);
        }
        public function cart(){
            $page= 'cart';
            $data= ProductViewData::cart($this->products);
            Util::view($page,$data);
        }
    }
?>