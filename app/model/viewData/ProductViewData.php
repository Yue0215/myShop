<?php
    namespace Model\ViewData;

    use Http\Cookie;
    use Http\Session;
    use Repository\ProductRepository;
    use Model\Product;
    use Support\Util;
    // require_once 'common.php';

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
            if($page>$total){
                http_response_code(404);
                Util::view('404',lite_navbar:true);
                exit;
            } 
            $page= ($page<=$total?$page:1);
            $pageLink= self::calculatePage($page,$total);
            $title= '';
            $productCards= [];
            if(isset($conditions['category'])){
                $title= $conditions['category'];
                $productCards= $pr->getListByConditions($conditions);
            }else if(isset($conditions['explode'])){
                $title= '相關商品';
                $productCards= $pr->getListByRelevant($conditions['explode']);
            }else if(isset($conditions['keyword'])){
                $title= "搜尋商品: {$conditions['keyword']}";
                $productCards= $pr->getListByConditions($conditions);
            }else{
                $title= '全部商品';
                $productCards= $pr->getListByConditions($conditions);
            }
            
            $savedItems= Cookie::get('savedItems')??[];
            return ['title'=>$title,'productCards'=>$productCards,'savedItems'=>$savedItems,'pageLink'=>$pageLink];
        }
        // public static function classPoducts(Product $products,$class,$page=1,$sort=null,$stb=true){
        //     $sort?:'id';
        //     $stb= $stb??true;
        //     $page= (int)$page;
        //     $pItems= $products->getItemsByClass(['id','name'],[$class],sort:$sort,stb:$stb,offset:($page-1)*20,limit:20);
        //     $pInfo= findItemsInfo($products,$pItems);
        //     $total= ceil(count($products->getItemsByClass(['id'],[$class]))/20);
        //     $pageLink= self::calculatePage($page,$total);
        //     $savedItems= Cookie::get('savedItems')??[];
        //     return array_merge(['title'=>$class,'pItems'=>$pItems,'savedItems'=>$savedItems,'pageLink'=>$pageLink],$pInfo);
        // }

        // public static function relevantPoducts(Product $products,$item,$page=1,$sort=null){
        //     $sort?:'id';    
        //     $page= (int)$page;
        //     $relevantProduct= $products->getItemsByIds(['name','class'],[$item])[0];
        //     $class= '全部商品';
        //     if(str_contains($relevantProduct['class'],',')){
        //         $classes= explode(',',$relevantProduct['class']);
        //         $class= array_filter($classes,fn($c)=>in_array($c,ITEM_CLASS));
        //     }else{
        //         if(in_array($relevantProduct['class'],ITEM_CLASS)) $class= $relevantProduct['class'];
        //     }
        //     $total= ceil(count($products->getItemsByClass(['id','name'],[$class]))/20);
        //     $pItems= array_filter($products->getItemsByClass(['id','name'],[$class],sort:$sort,offset:($page-1)*20,limit:20), fn($i)=>$i['id']!=$item);
        //     $pInfo= findItemsInfo($products,$pItems);
        //     $savedItems= Cookie::get('savedItems')??[];
        //     $pageLink= self::calculatePage($page,$total);
        //     return array_merge(['title'=>"{$relevantProduct['name']}相關商品",'pItems'=>$pItems,'savedItems'=>$savedItems,'pageLink'=>$pageLink],$pInfo);
        // }
        // public static function searchPoducts(Product $products,$search,$page=1,$sort=null){
        //     $sort?:'id';
        //     $page= (int)$page;
        //     $pItems= $products->getItemsByNameSearch(['id','name'],$search,sort:$sort,offset:($page-1)*20,limit:20);
        //     $total= ceil(count($products->getItemsByNameSearch(['id'],$search))/20);
        //     $pInfo= findItemsInfo($products,$pItems);
        //     $savedItems= Cookie::get('savedItems')??[];
        //     $pageLink= self::calculatePage($page,$total);
        //     return array_merge(['title'=>"搜尋商品: $search",'search'=>$search,'pItems'=>$pItems,'savedItems'=>$savedItems,'pageLink'=>$pageLink],$pInfo);
        // }


        public static function singleProduct(ProductRepository $pr,$pid){
            $product= $pr->getById($pid);
            $relevantProducts= $pr->getListByConditions(['category'=>$product->get('category'),'explode'=>$pid]);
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