<?php
        
    use Src\Core\Database;
    use Src\Http\Cookie;
    use Src\Http\Session;
    use Src\Model\Product;
    require_once BASE_PATH."/view/partial/template.php";

    function calculatePage($goal,$total){
        if($goal===1 && $total===1){
        return [['type'=>'page','value'=>1,'active'=>true]];
        }
        $nowPages= [];
        $pageLink= [];
        if($goal===1){
            addPage(1,true,$nowPages,$pageLink,$total);
        }else{
            $pageLink[]= ['type'=>'control','view'=>'&laquo;','action'=>'Previous','goal'=>$goal-1];
            addPage(1,false,$nowPages,$pageLink,$total);
        }
        if(($goal-1)-1>PAGE_LINK_WINDOW){
            $pageLink[]= ['type'=>'control','view'=>'...','action'=>'Jump'];
        }
        for($i=-PAGE_LINK_WINDOW;$i<=PAGE_LINK_WINDOW;$i++){
            if($i==0){
                addPage($goal+$i,true,$nowPages,$pageLink,$total);
            }else{
                addPage($goal+$i,false,$nowPages,$pageLink,$total);
            }
        }
        if($total-($goal+1)>PAGE_LINK_WINDOW){
            $pageLink[]= ['type'=>'control','view'=>'...','action'=>'Jump'];
        }
        if($goal!==$total){
            addPage($total,false,$nowPages,$pageLink,$total);
            $pageLink[]= ['type'=>'control','view'=>'&raquo;','action'=>'Next','goal'=>$goal+1];
        }
        return $pageLink;
    }

    function addPage($page,$isActive,&$nowPages,&$pageLink,$bound){
        if(isset($nowPages[$page]) || $page<1 || $page>$bound) return;
        $pageLink[]= ['type'=>'page','value'=>$page,'active'=>$isActive];
        $nowPages[$page]= true;
    }
    function showPage($pageLink){
        echo "<nav class='my-3' aria-label='Page navigation'>
                <ul class='pagination pagination-md justify-content-center'>";
        foreach($pageLink as $p){
            switch($p['type']){
                case 'page':
                    $isActive= ($p['active']?' active':'');
                    echo "<li class='page-item$isActive'>
                            <button type='button' class='page-link' data-action='pageChange'>{$p['value']}</button>
                            </li>";
                    break;
                case 'control':
                    $goal= (isset($p['value'])?"data-action='{$p['goal']}'":'');
                    echo "<li class='page-item'>
                            <button type='button' class='page-link' data-action='pageChange' $goal aria-label='{$p['action']}'>
                            <span aria-hidden='true'>{$p['view']}</span>
                            </button>
                        </li>";
                    break;
                default:
            }        
        }
        echo "</ul>
            </nav>";
        
    }


    if(!empty($_GET['filter'])){
        $json= json_decode(file_get_contents('php://input'),true);
        if(empty($json['type']) || empty($json['value'])) exit();
        $product= new Product(new Database());
        switch($_GET['filter']){
                case 'time':
                    if($json["type"]=="search"){
                        $pids= $product->getItemsByNameSearch(['id'],$json['value']);
                        $sortedPid= $product->getOptByPids(['product_id'],$pids,distinct:true,sort:'price',stb:false,limit:20);
                        items($product,$product->getItemsByIds(['id','name'],$sortedPid));
                    }else if($json["type"]=="class"){
                        $pids= array_column($product->getItemsByClass(['id'],[$json['value']]),'id');
                        $sortedPid= array_column($product->getOptByPids(['product_id'],$pids,group:'product_id',sort:'MAX(updated_time)',stb:false,limit:20),'product_id');
                        items($product,$product->getItemsByIds(['id','name'],$sortedPid));
                    }
                    break;
                case 'priceLth':
                    if($json["type"]=="search"){

                    }else if($json["type"]=="class"){
                        $pids= array_column($product->getItemsByClass(['id'],[$json['value']]),'id');
                        $sortedPid= array_column($product->getOptByPids(['product_id'],$pids,group:'product_id',sort:'MIN(price)',limit:20),'product_id');
                        items($product,$product->getItemsByIds(['id','name'],$sortedPid));
                    }
                    break;
                case 'priceHtl':
                    if($json["type"]=="search"){

                    }else if($json["type"]=="class"){
                        $pids= array_column($product->getItemsByClass(['id'],[$json['value']]),'id');
                        $sortedPid= array_column($product->getOptByPids(['product_id'],$pids,group:'product_id',sort:'MAX(price)',stb:false,limit:20),'product_id');
                        items($product,$product->getItemsByIds(['id','name'],$sortedPid));
                    }
                    break;
                case 'page':
                    if(empty($_GET['action']) || empty($_GET['now'])) exit();
                    echo "<div class='row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 mt-2 mb-5'>";
                    $now= (int)$_GET['now'];
                    if($json["type"]=="search"){

                    }else if($json["type"]=="class"){
                        switch($_GET['action']){
                            case 'previous':
                                $offset= ($now-2)*20;
                                items($product,$product->getItemsByClass(['id','name'],[$json['value']],offset:$offset,limit:20));
                                showPage($now-1,(int)$_GET['max']);
                                break;
                            case 'next':
                                $offset= $now*20;
                                items($product,$product->getItemsByClass(['id','name'],[$json['value']],offset:$offset,limit:20));
                                showPage($now+1,(int)$_GET['max']);
                                break;
                            case 'specify':
                                $offset= ((int)$_GET['specify']-1)*20;
                                items($product,$product->getItemsByClass(['id','name'],[$json['value']],offset:$offset,limit:20));
                                showPage((int)$_GET['specify'],(int)$_GET['max']);
                                break;
                            default:
                        }
                    }
                default:
            }
    }
?>