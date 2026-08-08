<?php
    namespace Model\ViewData;

    use Http\Cookie;
    use Http\Session;
    use Model\Product;
    require_once 'common.php';

    class ProductViewData{
        private static function calculatePage($goal,$total){
            if($goal==1 && $total==1){
                return [['type'=>'page','value'=>1,'active'=>true]];
            }
            $nowPages= [];
            $pageLink= [];
            if($goal==1){
                self::addPage(1,true,$nowPages,$pageLink,$total);
            }else{
                $pageLink[]= ['type'=>'control','view'=>'&laquo;','action'=>'Previous','value'=>$goal-1];
                self::addPage(1,false,$nowPages,$pageLink,$total);
            }
            if(($goal-1)-1>PAGE_LINK_WINDOW){
                $pageLink[]= ['type'=>'control','view'=>'...','action'=>'Jump'];
            }
            for($i=-PAGE_LINK_WINDOW;$i<=PAGE_LINK_WINDOW;$i++){
                if($i==0){
                    self::addPage($goal+$i,true,$nowPages,$pageLink,$total);
                }else{
                    self::addPage($goal+$i,false,$nowPages,$pageLink,$total);
                }
            }
            if($total-($goal+1)>PAGE_LINK_WINDOW){
                $pageLink[]= ['type'=>'control','view'=>'...','action'=>'Jump'];
            }
            if($goal!=$total){
                self::addPage($total,false,$nowPages,$pageLink,$total);
                $pageLink[]= ['type'=>'control','view'=>'&raquo;','action'=>'Next','value'=>$goal+1];
            }
            return $pageLink;
        }
        private static function addPage($page,$isActive,&$nowPages,&$pageLink,$bound){
            if(isset($nowPages[$page]) || $page<1 || $page>$bound) return;
            $pageLink[]= ['type'=>'page','value'=>$page,'active'=>$isActive];
            $nowPages[$page]= true;
        }

        public static function classPoducts(Product $products,$class,$page=1,$sort=null,$stb=true){
            $sort?:'id';
            $stb= $stb??true;
            $page= (int)$page;
            $pItems= $products->getItemsByClass(['id','name'],[$class],sort:$sort,stb:$stb,offset:($page-1)*20,limit:20);
            $pInfo= findItemsInfo($products,$pItems);
            $total= ceil(count($products->getItemsByClass(['id'],[$class]))/20);
            $pageLink= self::calculatePage($page,$total);
            $savedItems= Cookie::get('savedItems')??[];
            return array_merge(['title'=>$class,'pItems'=>$pItems,'savedItems'=>$savedItems,'pageLink'=>$pageLink],$pInfo);
        }

        public static function relevantPoducts(Product $products,$item,$page=1,$sort=null){
            $sort?:'id';    
            $page= (int)$page;
            $relevantProduct= $products->getItemsByIds(['name','class'],[$item])[0];
            $class= '全部商品';
            if(str_contains($relevantProduct['class'],',')){
                $classes= explode(',',$relevantProduct['class']);
                $class= array_filter($classes,fn($c)=>in_array($c,ITEM_CLASS));
            }else{
                if(in_array($relevantProduct['class'],ITEM_CLASS)) $class= $relevantProduct['class'];
            }
            $total= ceil(count($products->getItemsByClass(['id','name'],[$class]))/20);
            $pItems= array_filter($products->getItemsByClass(['id','name'],[$class],sort:$sort,offset:($page-1)*20,limit:20), fn($i)=>$i['id']!=$item);
            $pInfo= findItemsInfo($products,$pItems);
            $savedItems= Cookie::get('savedItems')??[];
            $pageLink= self::calculatePage($page,$total);
            return array_merge(['title'=>"{$relevantProduct['name']}相關商品",'pItems'=>$pItems,'savedItems'=>$savedItems,'pageLink'=>$pageLink],$pInfo);
        }
        public static function searchPoducts(Product $products,$search,$page=1,$sort=null){
            $sort?:'id';
            $page= (int)$page;
            $pItems= $products->getItemsByNameSearch(['id','name'],$search,sort:$sort,offset:($page-1)*20,limit:20);
            $total= ceil(count($products->getItemsByNameSearch(['id'],$search))/20);
            $pInfo= findItemsInfo($products,$pItems);
            $savedItems= Cookie::get('savedItems')??[];
            $pageLink= self::calculatePage($page,$total);
            return array_merge(['title'=>"搜尋商品: $search",'search'=>$search,'pItems'=>$pItems,'savedItems'=>$savedItems,'pageLink'=>$pageLink],$pInfo);
        }


        public static function singleProduct(Product $product,$pid){
            $info= ($product->getItemsByIds(['name','class','deliver','origin','manufacturer','description'], [$pid]));
            if(empty($info)){
                return [];
            }else{
                $info= $info[0];
                $optionInfo= ($product->getOptByPids(['id','option_name','status','size','ingredient','price','stock'],[$pid]));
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
                $pInfo= findItemsInfo($product,$relevant);
                return array_merge(['pid'=>$pid,'info'=>$info,'optionInfo'=>$optionInfo,'savedItems'=>$savedItems,'imgs'=>$imgs,'relevant'=>$relevant,'pItems'=>$relevant],$pInfo);
            }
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
            $option= $products->getOptByPids(['id','product_id','option_name','status','price','stock'],$ids,true);
            //取得資料庫商品照資訊
            $imgInDB= array_column($products->getImgByPids(['product_option_id','path'],$ids,true),null,'product_option_id');
            $totalPrice= Session::get('totalPrice');
            return ['items'=>$items,'ids'=>$ids,'name'=>$name,'option'=>$option,'imgInDB'=>$imgInDB,'totalPrice'=>$totalPrice];
        }
    }
?>