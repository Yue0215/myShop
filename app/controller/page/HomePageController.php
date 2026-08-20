<?php
    namespace Controller\Page;

    use Core\Database;
    use Support\Util;
    use Repository\NewsRepository;
    use Repository\ProductRepository;
    use Model\ViewData\HomeViewData;
    
    class HomePageController{
        private NewsRepository $nr;
        private ProductRepository $pr;
        public function __construct(NewsRepository $nr, ProductRepository $pr){
            $this->nr= $nr;
            $this->pr= $pr;
        }
        public function index(){
            $page= 'home';
            $data= HomeViewData::home($this->nr,$this->pr);
            Util::view($page,$data);
        }
    }
?>