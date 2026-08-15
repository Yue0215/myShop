<?php
    namespace Controller\Page;

    use Core\Database;
    use Support\Util;
    use Model\News;
    use Repository\ProductRepository;
    use Model\ViewData\HomeViewData;
    
    class HomePageController{
        private News $news;
        private ProductRepository $pr;
        public function __construct(News $news, ProductRepository $pr){
            $this->news= $news;
            $this->pr= $pr;
        }
        public function index(){
            $page= 'home';
            // $data= HomeViewData::home($this->news,$this->products);
            $data= HomeViewData::home($this->pr);
            Util::view($page,$data);
        }
    }
?>