<?php
    namespace Controller\Page;

    use Core\Database;
    use Support\Util;
    use Model\News;
    use Model\Product;
    use Model\ViewData\HomeViewData;
    
    class HomePageController{
        private News $news;
        private Product $products;
        public function __construct(News $news, Product $products){
            $this->news= $news;
            $this->products= $products;
        }
        public function index(){
            $page= 'home';
            $data= HomeViewData::home($this->news,$this->products);
            Util::view($page,$data);
        }
    }
?>