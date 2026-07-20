<?php
        
    use Src\Core\Database;
    use Src\Http\Cookie;
    use Src\Http\Session;
    use Src\Model\Product;
    require_once BASE_PATH."/view/partial/template.php";

    function showPage($goal,$bound){
        echo <<<HTML
            </div>
            <nav class="my-3" aria-label="Page navigation" data-max=$bound>
                <ul class="pagination pagination-md justify-content-center">
HTML;
        if($goal!==1){
            echo <<<HTML
                    <li class="page-item">
                        <button type="button" class="page-link" data-action='pageChange' aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </button>
                    </li>
HTML;
            switch($goal){
                case 2:
                    echo <<<HTML
                    <li class="page-item">
                        <button type="button" class="page-link" data-action="pageChange">1</button>
                    </li>
HTML;
                    break;
                case 3:
                    echo <<<HTML
                    <li class="page-item">
                        <button type="button" class="page-link" data-action="pageChange">1</button>
                    </li>
                    <li class="page-item">
                        <button type="button" class="page-link" data-action="pageChange">2</button>
                    </li>
HTML;
                    break;
                default:
                    $previous= $goal-1;
                    echo <<<HTML
                    <li class="page-item">
                        <button type="button" class="page-link" data-action="pageChange">1</button>
                    </li>
                    <li class="page-item">
                        <button type="button" class="page-link" data-action="pageChange">... $previous</button>
                    </li>
HTML;
            }
        }
        echo "<li class='page-item active'>
                        <button type='button' class='page-link". (($goal==$bound)?' last':'') ."' data-action='pageChange'>$goal</button>
                    </li>";
        if($bound>$goal){
            switch($goal){
                case $bound-1:
                    $next= $goal+1;
                    echo <<<HTML
                    <li class="page-item">
                        <button type="button" class="page-link last" data-action="pageChange">$next</button>
                    </li>
HTML;
                    break;
                case $bound-2:
                    $next= $goal+1;
                    $tpan= $goal+2;
                    echo <<<HTML
                    <li class="page-item">
                        <button type="button" class="page-link" data-action="pageChange">$next</button>
                    </li>
                    <li class="page-item">
                        <button type="button" class="page-link last" data-action="pageChange">$tpan</button>
                    </li>
HTML;
                    break;
                default:
                    $next= $goal+1;
                    echo <<<HTML
                    <li class="page-item">
                        <button type="button" class="page-link" data-action="pageChange">$next ...</button>
                    </li>
                    <li class="page-item">
                        <button type="button" class="page-link last" data-action="pageChange">$bound</button>
                    </li>
HTML;
            }
            echo <<<HTML
                    <li class="page-item">
                        <button type="button" class="page-link" data-action='pageChange' aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </button>
                    </li>
                </ul>
            </nav>
HTML;
        }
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