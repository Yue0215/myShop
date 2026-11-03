<?php
    namespace Model\ViewData;

    use Repository\NewsRepository;
    class NewsViewData{
        public static function newsList(NewsRepository $nr){
            $newsList= $nr->getListByConditions(['status'=>['NEWS_PAGE','HOME_AND_NEWS_PAGE']]);
            return ['newsList'=>$newsList];
        }

        public static function singleNews(NewsRepository $nr,$id){
            $news= $nr->getNewsByConditions(['id'=>$id,'status'=>['NEWS_PAGE','HOME_AND_NEWS_PAGE']]);
            return (empty($news)?[]:['news'=>$news]);
        }
    }
?>
