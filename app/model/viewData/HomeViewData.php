<?php
    namespace Model\ViewData;

    use Http\Cookie;
    // use Model\News;
    // use Models\Product;
    use Repository\ProductRepository;
    require_once 'common.php';

    class HomeViewData{
        // public static function home(News $news,Product $products){
        //     $nItems= $news->getNewsByStatus(['首頁與專頁顯示']);
        //     $pItems= $products->getAll(['id','name'], sort:'po.launch_time', stb:false, limit:12);
        //     $group= [];
        //     foreach($pItems as $p){
        //         $id= $p['id'];
        //         $group[$id][]= $p;
        //     }
        //     // var_dump($group); 
        //     // $pInfo= findItemsInfo($products,$pItems);
        //     $savedItems= Cookie::get('savedItems')??[];
        //     // return array_merge(['nItems'=>$nItems,'pItems'=>$pItems,'savedItems'=>$savedItems],$pInfo);
        //     return ['nItems'=>$nItems,'pItems'=>array_values($group),'savedItems'=>$savedItems];
        // }
        public static function home(ProductRepository $pr){
            // $nItems= $news->getNewsByStatus(['首頁與專頁顯示']);
            // $pItems= $products->getAll(['id','name'], sort:'po.launch_time', stb:false, limit:12);
            // $group= [];
            // foreach($pItems as $p){
            //     $id= $p['id'];
            //     $group[$id][]= $p;
            // }
            $productCards= $pr->getListByNewest(12);
            $savedItems= Cookie::get('savedItems')??[];
            // return array_merge(['nItems'=>$nItems,'pItems'=>$pItems,'savedItems'=>$savedItems],$pInfo);
            return ['productCards'=>$productCards,'savedItems'=>$savedItems];
        }
    }
?>