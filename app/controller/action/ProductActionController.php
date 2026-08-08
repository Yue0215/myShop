<?php
    namespace Controller\Action;
    
    use Model\Product;
    use Model\ViewData\ProductViewData;
    require_once BASE_PATH.'/resource/view/partial/template.php';

    class ProductActionController{
        private Product $products;
        public function __construct(Product $products){
            $this->products= $products;
        }
        public function pageChange(){
            $pageNum= $_GET['page']??1;
            if(!empty($_GET['class'])){
                $data= ProductViewData::classPoducts($this->products,$_GET['class'],$pageNum);
            }else if(!empty($_GET['relevant'])){
                $data= ProductViewData::relevantPoducts($this->products,$_GET['relevant'],$pageNum);
            }else if(!empty($_GET['search'])){
                $data= ProductViewData::searchPoducts($this->products,$_GET['search'],$pageNum);
            }
            items($data);
            showPage($data['pageLink']);
        }

        public function sortByTime(){
            $pageNum= $_GET['page']??1;
            if(!empty($_GET['class'])){
                $data= ProductViewData::classPoducts($this->products,$_GET['class'],$pageNum,'created_time',false);
            }else if(!empty($_GET['relevant'])){
                $data= ProductViewData::relevantPoducts($this->products,$_GET['relevant'],$pageNum,'created_time');
            }else if(!empty($_GET['search'])){
                $data= ProductViewData::searchPoducts($this->products,$_GET['search'],$pageNum,'created_time');
            }
            items($data);
            showPage($data['pageLink']);
        }
        public function sortByPriceLth(){
            $pageNum= $_GET['page']??1;
            if(!empty($_GET['class'])){
                $data= ProductViewData::classPoducts($this->products,$_GET['class'],$pageNum,'price');
            }else if(!empty($_GET['relevant'])){
                $data= ProductViewData::relevantPoducts($this->products,$_GET['relevant'],$pageNum,'price');
            }else if(!empty($_GET['search'])){
                $data= ProductViewData::searchPoducts($this->products,$_GET['search'],$pageNum,'price');
            }
            items($data);
            showPage($data['pageLink']);
        }
    }
?>