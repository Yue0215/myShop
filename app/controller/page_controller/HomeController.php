<?php
    namespace Controller\PageController;

    use Core\Database;
    use Support\Util;
    use Model\News;
    use Model\Product;
    use Model\ViewData;
    class HomeController{
        private News $news;
        private Product $products;
        public function __construct(News $news, Product $products){
            $this->news= $news;
            $this->products= $products;
        }
        public function index(){
            $page= 'index';
            $data= ViewData::index($this->news,$this->products);
            Util::view($page,$data);
        }
    }
?>