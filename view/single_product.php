<header>
    <?php 
        use Src\Core\Database;
        use Src\Core\Util;
        use Src\Http\Cookie;
        use Src\Http\Session;
        use Src\Model\Product;
        require_once(BASE_PATH.'/view/partial/navbar.php');

        $pid= ($_GET['index']??0);
        $product= new Product(new Database());
        $info= ($product->getItemsByIds(['name','class','deliver','origin','manufacturer','description'], [$pid]))[0];
        if(empty($info)) die();
        echo "<nav aria-label='breadcrumb'>
                <ol class='breadcrumb mx-2 fs-5'>
                    <li class='breadcrumb-item'><a href='".BASE_URL."index'>Home</a></li>
                    <li class='breadcrumb-item'><a href='".BASE_URL."products/class/全部商品'>Products</a></li>
                    <li class='breadcrumb-item active' aria-current='page'>{$info['name']}</li>
                </ol>
            </nav>";
        
    ?>
</header>
<!--商品細項-->
<div class="container">
    <div class="row">
        <article class="col-12 itemInfo" data-id=<?=$pid?>>
            <!--圖片+介紹-->
            <div class="row g-0 justify-content-center">
                <div class="col-12 col-lg-4">
                    <div id="itemCarousel<?=$pid?>_2" class="w-100 carousel carousel-dark slide" data-bs-ride="carousel" data-bs-interval="false">
                        <div class="carousel-inner h-100">
                        <!--圖片-->
                        <?php
                            $savedItems= Cookie::get('savedItems')??[];
                            $saved= in_array($pid,$savedItems);
                            $state= ($saved? ' saved' : '');
                            $color= ($saved? '#e26b7b' : '#bababa');
                            $optionInfo= ($product->getOptByPids(['id','option_name','state','size','ingredient','price','stock'],[$pid]));
                            $optNum= count($optionInfo);
                            
                            $imgs= $product->getImgByPids(['product_option_id','path'],[$pid]);
                            $imgOpt= array_column($imgs,'product_option_id');
                            $imgNum= count($imgs);


                            $isFirst= true;
                            foreach($imgs as $img){
                                echo "<figure class='carousel-item h-100 w-100 text-center". ($isFirst?' active':'') ."'>
                                        <img src='".BASE_URL."{$img['path']}' class='d-block w-100 h-100 m-auto detailImg' alt='{$info['name']}商品照'>
                                    </figure>";
                                $isFirst= false;
                            }
                            echo "</div>
                            </div>
                            <div class='w-100 thumbnail mb-2 text-center'>";
                            //縮圖照
                            $index= 0;
                            foreach($imgs as $img){
                                echo "<button type='button' data-bs-target='#itemCarousel{$pid}_2' data-bs-slide-to='$index' class='btn m-1 p-0". (($index==0)?" active' aria-current='true":'') ."' aria-label='Slide{$index}' data-action='imgChange'>
                                        <img src='".BASE_URL."{$img['path']}' class='mx-1' alt='". Util::e($info['name']) ."商品照'>
                                    </button>";
                                $index++;
                            }
                            echo <<<HTML
                    </div>
                </div>
                <div class="col-12 col-lg-6 ps-lg-3 d-flex flex-column justify-content-center">
                    <h1 class="modal-title fw-bold fs-3 my-1">{$info['name']}</h1>
                    <div class="itemOption my-4 d-flex justify-content-start flex-wrap">
HTML;
                            //商品選項切換鍵
                            $isFirst= true;
                            $img= 0;
                            foreach($optionInfo as $o){
                                $s= array_search($o['id'],$imgOpt); //若此商品選項有商品照則更新 否則跟前一選項相同
                                if($s!==false){
                                    $img= $s;
                                }
                                //上架中/缺貨商品
                                if($o['state']==='上架中'){
                                    echo "<button type='button' data-bs-target='#itemCarousel{$pid}_2' data-bs-slide-to='{$img}' class='btn py-0 px-1 mx-1 mb-2 fs-5". ($optNum>1?'':' hide') . ($isFirst?" active' aria-current='true":'') ."' aria-label='Slide".($img+1)."' data-id='{$o['id']}' data-action='itemChange'>{$o['option_name']}</button>";
                                    $isFirst= false;
                                }else if($o['state']==='缺貨下架'){
                                    echo "<button type='button' class='btn py-0 px-1 mx-1 mb-2 fs-5' data-action='itemChange' disabled>{$o['option_name']}</button>";
                                }
                            }
                            echo "</div>
                                </div>
                                <div class='col-12 col-lg-10 mx-auto d-flex justify-content-between align-items-center my-3 priceAndQuantity'>";
                            //商品選項價格
                            $isFirst= true;
                            foreach($optionInfo as $o){
                                echo "<data class='fs-4 price".((!$isFirst)?' hide':'')."' value='{$o['price']}' data-id='{$o['id']}' data-max='{$o['stock']}'>TWD {$o['price']}</data>";
                                $isFirst= false;
                            }
                            echo <<<HTML
                    <div class="itemQuantity">
                        <button class="btn btn-primary align-middle fs-4 py-0" data-action="minus">-</button>
                        <input type="text" class="align-middle fs-4 quantity text-center border-0" size="1" value="1">
                        <button class="btn btn-primary align-middle fs-4 py-0" data-action="plus">+</button>
                    </div>
                </div>
                <div class="col-12 col-lg-10 mx-auto d-flex justify-content-between mt-3 flex-wrap flex-sm-nowrap">
HTML;
                            echo "<button type='button' class='btn btn-primary flex-grow-1 me-1 me-sm-2 py-1 px-2 d-flex justify-content-center align-items-center fs-5". ((Session::get('state')===true)?' member':'') ."' data-action=''>";
                            echo <<<HTML
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#f94" class="bi bi-bag-fill me-1" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                            <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z"/>
                        </svg>
                        <span class="text-nowrap fs-5">直接購買</span>
                    </button>
HTML;
                            echo "<button type='button' class='btn btn-primary order-1 order-sm-0 flex-grow-1 py-1 px-2 mt-1 mt-sm-0 fs-5". ((Session::get('state')===true)?' member':'') ."' data-action='addCart'>";
                            echo <<<HTML
                        <span class="hide cartAnimation">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#ebe1d6" class="bi bi-text-right" viewBox="0 0 16 12">
                            <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-4-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m4-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-4-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart2" viewBox="0 0 16 16">
                            <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0"/>
                            </svg>
                        </span>
                        <span class="cartText d-flex justify-content-center align-items-center fs-5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-cart me-1" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                            </svg>
                            加入購物車
                        </span>
                    </button>
                    <button type="button" class="btn btn-primary heart{$state} flex-grow-1 ms-1 ms-sm-2 py-1 px-2 d-flex justify-content-center align-items-center text-nowrap fs-5" data-action="saveItem">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="{$color}" class="bi bi-heart-fill h-100 me-1" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                        </svg>
                        <span class="text-nowrap fs-5">收藏商品</span>
                    </button>
HTML;
                        ?>
                </div>
            </div>
            <!--細項說明-->
            <div class="col-12 col-lg-10 my-5 mx-auto fs-5">
                <div class="card">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="intro-tab" data-bs-toggle="tab" data-bs-target="#intro" type="button" role="tab" aria-controls="intro" aria-selected="true">商品介紹</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="option-tab" data-bs-toggle="tab" data-bs-target="#option" type="button" role="tab" aria-controls="option" aria-selected="false">選項規格</button>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="intro" role="tabpanel" aria-labelledby="intro-tab">
                            <?//$info['name','class','deliver','origin','manufacturer','description']?>
                            <div class="card-body mx-2">
                                <h2 class="card-title fw-bold fs-3 my-3"><?php echo (!empty($info['name'])? $info['name'] : 'Something WrongT^T'); ?></h2>
                                <dl class="list-unstyled my-4 p-2 infoDesc">
                                    <?php
                                        foreach(['產品類別'=>'class','配送方式'=>'deliver','產地'=>'origin','製造商'=>'manufacturer','產品說明'=>'description'] as $title=>$name){
                                            echo ((!empty($info[$name]))?
                                            "<dt class='desTitle fw-bold border-bottom'>$title</dt>
                                            <dd class='desContent border-bottom mb-0'>".Util::e($info[$name])."</dd>"
                                            :'');
                                        }
                                    ?>
                                </dl>
                            </div>
                        </div>
                        
                        <div class="tab-pane fade" id="option" role="tabpanel" aria-labelledby="option-tab">
                            <div class="card-body mx-2">
                                <h2 class="card-title fw-bold fs-3 my-3"><?php echo (!empty($info['name'])? $info['name'] : 'Something WrongT^T'); ?></h2>
                                <?php //$optionInfo['option_name','state','size','ingredient','price','stock']
                                    foreach($optionInfo as $o){
                                        echo "<section class='my-5 border border-3 rounded-3 p-3 pb-2'>
                                                <h3 class='fw-bold fs-4 my-2 priText'>".(!empty($o['option_name'])? $o['option_name'] : 'Something WrongT^T')."</h3>
                                                <dl class='list-unstyled infoDesc p-3'>";
                                        if($o['state']!=='上架中' && $o['state']!=='缺貨下架') continue;
                                        foreach(['規格'=>'size','成分'=>'ingredient'] as $title=>$name){
                                            echo "<dt class='desTitle fw-bold border-bottom'>$title</dt>
                                                <dd class='desContent d-block border-bottom mb-0'>". Util::e($o[$name]) ."</dd>";
                                        }
                                        echo "</dl>
                                            </section>";
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </article>
        <!--相關商品-->
        <div class="my-5">
            <h3 class="text-center fw-bold primaryText">相關商品</h3>
            <div class="container">
                <?php
                    $relevant= [];
                    if(str_contains($info['class'],',')){
                        $class= explode(',',$info['class']);
                        $relevant= $product->getItemsByClass(['id','name'],$class, limit:9);
                    }else{
                        $relevant= $product->getItemsByClass(['id','name'],[$info['class']], limit:9);
                    }
                    $relevant= array_filter($relevant,fn($i)=>$i['id']!=$pid);
                    if(count($relevant)>8) $relevant= array_slice($relevant,0,8);
                    if(count($relevant)<4){
                        echo "<div class='row g-2'>";
                    }else{
                        echo "<div class='row row-cols-2 row-cols-lg-4 g-2'>";
                    }
                    items($product,$relevant);
                ?>
                </div>
                <div class="text-end p-2">
                    <a href="<?=BASE_URL?>products/relevant/<?=$pid?>/1" class="btn btn-primary">看更多
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-right-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                            <path d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div> 
    </div>
</div>