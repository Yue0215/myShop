<?php
    namespace Model\ViewData;

    use Repository\MemberRepository;
    use Repository\ProductRepository;

    class ManagerViewData{
        public static function manager(MemberRepository $mr,ProductRepository $pr){
            $members= $mr->getListByConditions([]); //取得所有會員資料
            $products= $pr->getListByConditions([]);
            return ['members'=>$members,'products'=>$products];
        }
    }
?>