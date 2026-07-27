<?php

    use Http\Cookie;
    use Http\Session;
    use Support\Util;
    use Model\News;
    use Model\Product;
    

    function findItemsInfo(Product $products,$pItems){
        $ids= []; //id值陣列
        foreach($pItems as $p){
            $pid= Util::escape($p['id']);
            array_push($ids,$pid);
        }
        $imgInDB= $products->getImgByPids(['product_id','product_option_id','path'],$ids);
        $infoInDB= $products->getOptByPids(['id','product_id','option_name','status','price','stock'],$ids,true);
        return ['imgInDB'=>$imgInDB,'infoInDB'=>$infoInDB];
    }

?>