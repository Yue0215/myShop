<?php
    namespace Model\ViewData;

    use Model\Member;
    use Model\Product;

    class ManagerViewData{
        public static function manager(Member $member,Product $products){
            $memberInfo= $member->getAllMemberInfo();
            // var_dump($memberInfo);
            // // $info= $member->getInfoByIds(['account','img_path','phone','mail','mail_verify','birthday','address','saved_item','pick_info'],[$user_id])[0];
            // // $savedItem= json_decode( $info['saved_item']??'null' ,true);
            // // $itemNames= array_column($products->getItemsByIds(['id','name'],$savedItem),'name','id');
            // // $itemImgs= array_column($products->getImgByPids(['product_id','path'],$savedItem,getOne:true),'path','product_id');
            // // return ['info'=>$info,'savedItem'=>$savedItem,'itemNames'=>$itemNames,'itemImgs'=>$itemImgs];
            return ['memberInfo'=>$memberInfo];
        }
    }
?>