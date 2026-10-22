<?php
    namespace Model\ViewData;

    use Support\Util;
    use Repository\MemberRepository;
    use Repository\ProductRepository;
    use Repository\NewsRepository;

    class ManagerViewData{
        public static function manager(MemberRepository $mr){
            return [];
        }
        public static function systemManagement($editPart,MemberRepository $mr,ProductRepository $pr,NewsRepository $nr){
            $pageContent= '';
            
            switch($editPart){
                case 'member':
                    $conditions= [];
                    if(isset($_GET['status'])){
                        $conditions['status']= explode(',',$_GET['status']);
                    }
                    if(isset($_GET['sortby'])){
                        $conditions['sortby']= $_GET['sortby'];
                    }
                    $conditions['limit']= 24;
                    $pageContent= $mr->getManagerViewListByConditions($conditions);
                    break;
                case 'product':
                    if(isset($_GET['category'])){
                        $conditions['category']= $_GET['category'];
                    }
                    if(isset($_GET['shippingType'])){
                        $conditions['shippingType']= $_GET['shippingType'];
                    }
                    if(isset($_GET['min']) || isset($_GET['max'])){
                        $priceRange= [($_GET['min']??0)];
                        if(isset($_GET['max'])) $priceRange[]= $_GET['max'];
                        $conditions['priceRange']= $priceRange;
                    }
                    if(isset($_GET['sortby'])){
                        $conditions['sortby']= $_GET['sortby'];
                    }
                    $conditions['limit']= 40;
                    $pageContent= $pr->getListByConditions($conditions);
                    break;
                case 'news':
                    // if(isset($_GET['category'])){
                    //     $conditions['category']= $_GET['category'];
                    // }
                    // if(isset($_GET['shippingType'])){
                    //     $conditions['shippingType']= $_GET['shippingType'];
                    // }
                    // if(isset($_GET['min']) || isset($_GET['max'])){
                    //     $priceRange= [($_GET['min']??0)];
                    //     if(isset($_GET['max'])) $priceRange[]= $_GET['max'];
                    //     $conditions['priceRange']= $priceRange;
                    // }
                    if(isset($_GET['sortby'])){
                        $conditions['sortby']= $_GET['sortby'];
                    }
                    $conditions['limit']= 24;
                    $pageContent= $nr->getListByConditions($conditions);
                    break;
                case 'order':
                    $pageContent= '';
                    break;
            }
            // $members= $mr->getManagerViewListByConditions(['limit'=>24]); //取得所有會員資料
            // $productCards= $pr->getListByConditions(['limit'=>24]);
            // $newsList= $nr->getListByConditions(['limit'=>24]);
            return ['editPart'=>$editPart,'pageContent'=>$pageContent];
        }
    }
?>