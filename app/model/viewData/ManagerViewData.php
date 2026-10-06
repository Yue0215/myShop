<?php
    namespace Model\ViewData;

    use Repository\MemberRepository;
    use Repository\ProductRepository;
    use Repository\NewsRepository;

    class ManagerViewData{
        public static function manager($editPart,MemberRepository $mr,ProductRepository $pr,NewsRepository $nr){
            $members= $mr->getManagerViewListByConditions(['limit'=>24]); //取得所有會員資料
            $productCards= $pr->getListByConditions(['limit'=>24]);
            $newsList= $nr->getListByConditions(['limit'=>24]);
            return ['members'=>$members,'productCards'=>$productCards,'newsList'=>$newsList];
        }
    }
?>