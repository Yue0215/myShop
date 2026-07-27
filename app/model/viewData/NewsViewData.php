<?php
    namespace Model\ViewData;

    use Model\News;
    
    class NewsViewData{
        public static function newsList(News $news){
            $items= $news->getNewsByStatus(['專頁顯示','首頁與專頁顯示']);
            return ['items'=>$items];
        }

        public static function singleNews(News $news,$id){
            $item= $news->getNewsById($id);
            if(empty($item)){
                return [];
            }else{
                return ['item'=>$item[0]];
            }
        }
    }
?>
