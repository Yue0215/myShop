<?php
    namespace Controller\Page;

    use Support\Util;
    use Model\ViewData\NewsViewData;
    use Repository\NewsRepository;

    class NewsPageController{
        private NewsRepository $nr;
        public function __construct(NewsRepository $nr){
            $this->nr= $nr;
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
            $page= 'news_list';
            $data= NewsViewData::newsList($this->nr);
            Util::view($page,$data);
        }
        private function single($id){
            $page= 'single_news';
            $data= NewsViewData::singleNews($this->nr,$id);
            if(empty($data)){
                Util::noPage();
            }else{
                Util::view($page,$data);
            }
        }
    }
?>