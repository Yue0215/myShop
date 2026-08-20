<?php
    namespace Model\ViewData;

    use Http\Cookie;
    use Http\Session;
    use Repository\ProductRepository;
    use Model\Product;
    use Support\Util;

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
                $pageLink[]= ['type'=>'show','view'=>'...'];
            }
            for($i=-PAGE_LINK_WINDOW;$i<=PAGE_LINK_WINDOW;$i++){
                if($i==0){
                    self::addPage($goal+$i,true,$nowPages,$pageLink,$total);
                }else{
                    self::addPage($goal+$i,false,$nowPages,$pageLink,$total);
                }
            }
            if($total-($goal+1)>PAGE_LINK_WINDOW){
                $pageLink[]= ['type'=>'show','view'=>'...'];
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

        public static function products(ProductRepository $pr,$conditions,$page){
            $total= ceil($pr->countByConditions($conditions)/PRODUCTS_NUMBER_PER_PAGE);
            
            if($page>$total && $total!=0) Util::noPage();

            $title= '';
            if(isset($conditions['category'])){
                $title= $conditions['category'];
            }else if(isset($conditions['relevant'])){
                $title= '相關商品';
            }else if(isset($conditions['searchWords'])){
                $title= "搜尋商品: {$conditions['searchWords']}";
            }else{
                $title= '全部商品';
            }
            if($total==0) return ['title'=>$title];
            $page= ($page<=$total?$page:1);
            $pageLink= self::calculatePage($page,$total);
            $productCards= [];            
            $productCards= $pr->getListByConditions($conditions);
            $savedItems= Cookie::get('savedItems')??[];
            return ['title'=>$title,'productCards'=>$productCards,'savedItems'=>$savedItems,'pageLink'=>$pageLink];
        }

        public static function singleProduct(ProductRepository $pr,$pid){
            $product= $pr->getById($pid);
            if($product->get('status')!=='上架中') Util::noPage();
            
            $relevantProducts= $pr->getListByConditions(['relevant'=>$pid,'status'=>'上架中']);
            $savedItems= Cookie::get('savedItems')??[];
            return ['product'=>$product,'relevantProducts'=>$relevantProducts,'savedItems'=>$savedItems];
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