<?php
    namespace Model\ViewData;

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
                    $pageContent= $mr->getManagerViewListByConditions(['limit'=>24]);
                    break;
                case 'product':
                    $pageContent= $pr->getListByConditions(['limit'=>40]);
                    break;
                case 'news':
                    $pageContent= $nr->getListByConditions(['limit'=>24]);
                    break;
                case 'order':
                    $pageContent= '';
                    break;
                default:
                    $editPart= 'member';
                    $pageContent= $mr->getManagerViewListByConditions(['limit'=>24]);
            }
            // $members= $mr->getManagerViewListByConditions(['limit'=>24]); //取得所有會員資料
            // $productCards= $pr->getListByConditions(['limit'=>24]);
            // $newsList= $nr->getListByConditions(['limit'=>24]);
            return ['editPart'=>$editPart,'pageContent'=>$pageContent];
        }
    }
?>