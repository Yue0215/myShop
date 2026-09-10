<?php
    namespace Model\ViewData;

    use Model\Member;
    use Model\Product;

    use Repository\MemberRepository;
    use Repository\ProductRepository;
    use Repository\CartRepository;

    class MemberViewData{
        // public static function member($user_id,Member $member,Product $products){
        //     $info= $member->getInfoByIds(['account','img_path','phone','mail','mail_verify','birthday','address','saved_item','pick_info'],[$user_id])[0];
        //     $savedItem= json_decode( $info['saved_item']??null ,true);
        //     if($savedItem!=null){
        //         $itemNames= array_column($products->getItemsByIds(['id','name'],$savedItem),'name','id');
        //         $itemImgs= array_column($products->getImgByPids(['product_id','path'],$savedItem,getOne:true),'path','product_id');
        //         return ['info'=>$info,'savedItem'=>$savedItem,'itemNames'=>$itemNames,'itemImgs'=>$itemImgs];
        //     }
        //     return ['info'=>$info,'savedItem'=>$savedItem];
        // }

        public static function member($user_id, MemberRepository $mr, ProductRepository $pr, CartRepository $cr){
            $member= $mr->getById($user_id);
            // if(!$member->get('isActive')) return ; //帳號已停權
            $savedItems= $pr->getListByIds($member->get('savedItems'));
            $cart= $cr->getCart($member->get('cart'));
            return ['member'=>$member,'savedItems'=>$savedItems,'cart'=>$cart];
        }
    }
?>