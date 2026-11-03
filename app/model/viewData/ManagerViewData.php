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
        public static function memberManagement(MemberRepository $mr,$conditions){
            $pageContent= $mr->getManagerViewListByConditions($conditions);
            return ['editPart'=>'member','pageContent'=>$pageContent];
        }
        public static function productManagement(ProductRepository $pr,$conditions){
            $pageContent= $pr->getListByConditions($conditions);
            return ['editPart'=>'product','pageContent'=>$pageContent];
        }
        public static function newsManagement(NewsRepository $nr,$conditions){
            $pageContent= $nr->getListByConditions($conditions);
            return ['editPart'=>'news','pageContent'=>$pageContent];
        }
        public static function orderManagement($editPart,MemberRepository $mr,ProductRepository $pr,NewsRepository $nr){
            $pageContent= '';
            return ['editPart'=>'order','pageContent'=>$pageContent];
        }
    }
?>