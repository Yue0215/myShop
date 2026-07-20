<?php
    namespace Model;

    use Support\Util;
    use Model\News;
    use Model\Product;
    class ViewData{
        public static function index(News $news,Product $products){
            $nItems= $news->getNewsByState(['首頁與專頁顯示']);
            $pItems= $products->getAll(['id','name'], sort:'updated_time', stb:false, limit:12);
            $ids= []; //id值陣列
            foreach($pItems as $p){
                $pid= Util::escape($p['id']);
                array_push($ids,$pid);
            }
            $imgInDB= $products->getImgByPids(['product_id','product_option_id','path'],$ids);
            $infoInDB= $products->getOptByPids(['id','product_id','option_name','state','price','stock'],$ids,true);
            return ['nItems'=>$nItems,'pItems'=>$pItems,'infoInDB'=>$infoInDB,'imgInDB'=>$imgInDB];
        }
        public static function member($user_id,Member $member,Product $products){
            $info= $member->getInfoByIds(['account','img_path','phone','mail','mail_verify','birthday','address','saved_item','pick_info'],[$user_id]);
            $savedItem= json_decode( $info[0]['saved_item']??'null' ,true);
            $itemNames= array_column($products->getItemsByIds(['id','name'],$savedItem),'name','id');
            $itemImgs= array_column($products->getImgByPids(['product_id','path'],$savedItem,getOne:true),'path','product_id');
            return ['info'=>$info,'savedItem'=>$savedItem,'itemNames'=>$itemNames,'itemImgs'=>$itemImgs];
        }
    }
?>