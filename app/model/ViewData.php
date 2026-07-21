<?php
    namespace Model;

    use Http\Cookie;
    use Http\Session;
    use Support\Util;
    use Model\News;
    use Model\Product;

    class ViewData{
        private static function findItemsInfo(Product $products,$pItems){
            $ids= []; //id值陣列
            foreach($pItems as $p){
                $pid= Util::escape($p['id']);
                array_push($ids,$pid);
            }
            $imgInDB= $products->getImgByPids(['product_id','product_option_id','path'],$ids);
            $infoInDB= $products->getOptByPids(['id','product_id','option_name','state','price','stock'],$ids,true);
            return ['imgInDB'=>$imgInDB,'infoInDB'=>$infoInDB];
        }
        public static function home(News $news,Product $products){
            $nItems= $news->getNewsByState(['首頁與專頁顯示']);
            $pItems= $products->getAll(['id','name'], sort:'updated_time', stb:false, limit:12);
            $pInfo= self::findItemsInfo($products,$pItems);
            $savedItems= Cookie::get('savedItems')??[];
            return array_merge(['nItems'=>$nItems,'pItems'=>$pItems,'savedItems'=>$savedItems],$pInfo);
        }

        public static function member($user_id,Member $member,Product $products){
            $info= $member->getInfoByIds(['account','img_path','phone','mail','mail_verify','birthday','address','saved_item','pick_info'],[$user_id])[0];
            $savedItem= json_decode( $info['saved_item']??'null' ,true);
            $itemNames= array_column($products->getItemsByIds(['id','name'],$savedItem),'name','id');
            $itemImgs= array_column($products->getImgByPids(['product_id','path'],$savedItem,getOne:true),'path','product_id');
            return ['info'=>$info,'savedItem'=>$savedItem,'itemNames'=>$itemNames,'itemImgs'=>$itemImgs];
        }

        public static function cart(Product $products){
            $items= []; //目前購物車商品(選項ID=>商品ID)
            $cart= Session::get('cartItems')??[];
            if(!isset($cart) || empty($cart)) return [];
            foreach($cart as $c){
                [$pid,$oid]= explode(',',$c['item']);
                $items[$oid]= ['pid'=>$pid,'quantity'=>$c['quantity']];
            }
            $ids= array_column(array_values($items),'pid');
            // 購物車商品名稱
            $name= array_column($products->getItemsByIds(['id','name'],$ids),'name','id');
            //與購物車商品選項屬於同一商品的資訊
            $option= $products->getOptByPids(['id','product_id','option_name','state','price','stock'],$ids,true);
            //取得資料庫商品照資訊
            $imgInDB= array_column($products->getImgByPids(['product_option_id','path'],$ids,true),null,'product_option_id');
            $totalPrice= Session::get('totalPrice');
            return ['items'=>$items,'ids'=>$ids,'name'=>$name,'option'=>$option,'imgInDB'=>$imgInDB,'totalPrice'=>$totalPrice];
        }

        public static function newsList(News $news){
            $items= $news->getNewsByState(['專頁顯示','首頁與專頁顯示']);
            return ['items'=>$items];
        }

        public static function singleNews(News $news,$id){
            $item= $news->getNewsById($id);
            if(empty($item)){
                return [];
            }else{
                return ['item'=>$item[0]];
            }
        }

        public static function singleProduct(Product $product,$pid){
            $info= ($product->getItemsByIds(['name','class','deliver','origin','manufacturer','description'], [$pid]));
            if(empty($info)){
                return [];
            }else{
                $info= $info[0];
                $optionInfo= ($product->getOptByPids(['id','option_name','state','size','ingredient','price','stock'],[$pid]));
                $savedItems= Cookie::get('savedItems')??[];
                $imgs= $product->getImgByPids(['product_option_id','path'],[$pid]);
                $relevant= [];
                if(str_contains($info['class'],',')){
                    $class= explode(',',$info['class']);
                    $relevant= $product->getItemsByClass(['id','name'],$class, limit:9);
                }else{
                    $relevant= $product->getItemsByClass(['id','name'],[$info['class']], limit:9);
                }
                $relevant= array_filter($relevant,fn($i)=>$i['id']!=$pid);
                if(count($relevant)>8) $relevant= array_slice($relevant,0,8);
                $pInfo= self::findItemsInfo($product,$relevant);
                return array_merge(['pid'=>$pid,'info'=>$info,'optionInfo'=>$optionInfo,'savedItems'=>$savedItems,'imgs'=>$imgs,'relevant'=>$relevant,'pItems'=>$relevant],$pInfo);
            }
        }
        
    }
?>