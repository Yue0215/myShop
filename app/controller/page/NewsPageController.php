<?php
    namespace Controller\Page;

    use Core\Database;
    use Support\Util;
    use Model\News;
    use Model\Product;
    use Model\ViewData\NewsViewData;

    class NewsPageController{
        private News $news;
        public function __construct(News $news){
            $this->news= $news;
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
            $data= NewsViewData::newsList($this->news);
            Util::view($page,$data);
        }
        private function single($id){
            $page= 'single_news';
            $data= NewsViewData::singleNews($this->news,$id);
            if(empty($data)){
                http_response_code(404);
                Util::view('page_not_found',lite_navbar:true);
            }else{
                Util::view($page,$data);
            }
        }
    }
?>