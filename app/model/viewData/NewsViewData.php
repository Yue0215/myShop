<?php
    namespace Model\ViewData;

    use Repository\NewsRepository;
    class NewsViewData{
        public static function newsList(NewsRepository $nr){
            $newsList= $nr->getListByConditions(['status'=>['專頁顯示','首頁與專頁顯示']]);
            return ['newsList'=>$newsList];
        }

        public static function singleNews(NewsRepository $nr,$id){
            $news= $nr->getNewsByConditions(['id'=>$id,'status'=>['專頁顯示','首頁與專頁顯示']]);
            return (empty($news)?[]:['news'=>$news]);
        }
    }
?>
