<?php
    namespace Model\ViewData;

    use Http\Cookie;
    use Model\News;
    use Model\Product;
    require_once 'common.php';

    class HomeViewData{
        public static function home(News $news,Product $products){
            $nItems= $news->getNewsByStatus(['首頁與專頁顯示']);
            $pItems= $products->getAll(['id','name'], sort:'updated_time', stb:false, limit:12);
            $pInfo= findItemsInfo($products,$pItems);
            $savedItems= Cookie::get('savedItems')??[];
            return array_merge(['nItems'=>$nItems,'pItems'=>$pItems,'savedItems'=>$savedItems],$pInfo);
        }
    }
?>