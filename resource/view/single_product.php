<?php 
    use Support\Util;
    $mainId= $id= $product->get('id');
    $name= Util::escape($product->get('name'));
    $imgs= $product->get('imgs');
    $options= $product->get('productOptions');
    $firstAvailableOpt= $product->getFirstAvailableOption();

    $saved= in_array($id,$savedItems);
    $status= ($saved? ' saved' : '');
    $color= ($saved? '#e26b7b' : '#bababa');
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb mx-2 fs-5">
        <li class="breadcrumb-item"><a href="<?=BASE_URL?>/home">Home</a></li>
        <li class="breadcrumb-item"><a href="<?=BASE_URL?>/products">Products</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?=$name?></li>
    </ol>
</nav>
<!--商品細項-->
<div class="container">
    <div class="row">
        <article class="col-12 itemInfo" data-id=<?=$id?>>
            <!--圖片+介紹-->
            <div class="row g-0 justify-content-center">
                <div class="col-12 col-lg-4">
                    <div id="itemCarousel<?=$id?>_2" class="w-100 carousel carousel-dark slide">
                        <div class="carousel-inner w-100 mb-2">
                        <!--圖片-->
                        <?php
                            $isFirst= (!isset($firstAvailableOpt) || !$product->getOptionById($firstAvailableOpt)->hasImg());
                            foreach($imgs as $img){
                                $img= Util::escape($img);
                                echo "<figure class='carousel-item w-100 h-100". ($isFirst?' active':'') ."'>
                                        <img src='".ASSETS_BASE_PATH."{$img}' class='d-block w-75 m-auto detailImg' alt='{$name}商品照'>
                                    </figure>";
                                $isFirst= false;
                            }
                            $isFirst= true;
                            foreach($options as $option){                                
                                foreach($option->get('imgs') as $img){
                                    //是否為第一個可選規格的第一張圖片
                                    $isActive= ($option->get('id')===$firstAvailableOpt && $isFirst);
                                    $img= Util::escape($img);
                                    $optName= Util::escape($option->get('name'));
                                    echo "<figure class='carousel-item h-100 w-100". ($isActive?' active':'') ."'>
                                            <img src='".ASSETS_BASE_PATH."{$img}' class='d-block w-75 m-auto detailImg' alt='{$optName}規格照'>
                                        </figure>";
                                    if($isActive) $isFirst= false;
                                }
                            }
                        ?>
                        </div>
                    </div>
                    <div class="w-100 thumbnail mb-2 text-center">
                        <?php
                            //縮圖照
                            $index= 0;
                            $isFirst= (!isset($firstAvailableOpt) || !$product->getOptionById($firstAvailableOpt)->hasImg());
                            foreach($imgs as $img){
                                echo "<button type='button' data-bs-target='#itemCarousel{$id}_2' data-bs-slide-to='$index' class='btn m-1 p-0". ($isFirst?" active' aria-current='true":'') ."' aria-label='{$name}商品照{$index}' data-action='imgChange'>
                                        <img src='".ASSETS_BASE_PATH."{$img}' class='mx-1' alt='{$name}商品照'>
                                    </button>";
                                $index++;
                                $isFirst= false;
                            }
                            $optionImgIndex= [];
                            foreach($options as $option){
                                //是否為規格的第一張照片
                                $isOptionFirst= true;
                                foreach($option->get('imgs') as $img){
                                    $isActive= ($option->get('id')===$firstAvailableOpt && $isOptionFirst);
                                    $img= Util::escape($img);
                                    echo "<button type='button' data-bs-target='#itemCarousel{$id}_2' data-bs-slide-to='$index' class='btn m-1 p-0". ($isActive?" active' aria-current='true":'') ."' aria-label='{$name}商品照{$index}' data-optionid='{$option->get('id')}' data-action='imgChange'>
                                            <img src='".ASSETS_BASE_PATH."{$img}' class='mx-1' alt='{$name}商品照'>
                                        </button>";
                                    if($isOptionFirst){
                                        $optionImgIndex[$option->get('id')]= $index;
                                        $isOptionFirst= false;
                                    }
                                    $index++;
                                }
                            }
                        ?>
                    </div>
                </div>
                <div class="col-12 col-lg-6 ps-lg-4 d-flex flex-column justify-content-center mt-3">
                    <h1 class="modal-title fw-bold fs-3 my-1"><?=$name?></h1>
                    <div class="itemOption my-4 d-flex justify-content-start flex-wrap">
                    <?php
                        //商品規格切換鍵
                        $showPrice= 0;
                        $showStock= 0;
                        foreach($options as $option){
                            $count= 0;
                            $optName= Util::escape($option->get('name'));
                            if($option->get('stock')>0){
                                $optId= $option->get('id');
                                $isActive= ($optId===$firstAvailableOpt);
                                $imgIndex= $optionImgIndex[$optId]??0;
                                echo "<button type='button' data-bs-target='#itemCarousel{$id}_2' data-bs-slide-to='$imgIndex' class='btn py-1 px-2 mx-1". (($option->get('id')===$firstAvailableOpt)?' active aria-current="true"':'') ."' aria-label='{$optName}規格照{$index}' data-id='{$option->get('id')}' data-price='{$option->get('price')}' data-stock='{$option->get('stock')}' data-action='itemChange'>{$optName}</button>";
                                if($isActive){
                                    $showPrice= $option->get('price');
                                    $showStock= $option->get('stock');
                                }
                            }else{
                                echo "<button type='button' class='btn py-1 px-2 mx-1' data-id='{$option->get('id')}' data-price='{$option->get('price')}' data-stock='{$option->get('stock')}' disabled>{$optName}</button>";
                            }
                            $count++;
                        }
                    ?>
                    </div>
                </div>
                <div class="col-12 col-lg-10 mx-auto d-flex justify-content-between align-items-center my-3 priceAndQuantity">
                    <data class="fs-5 price" value="<?=$showPrice?>">TWD <?=$showPrice?></data>
                    <div class="itemQuantity">
                        <data class='text-muted me-4 align-middle stock' value="<?=$showStock?>">庫存數量: <?=$showStock?></data>
                        <button class="btn btn-primary align-middle fs-4 py-0" data-action="minus">-</button>
                        <input type="text" class="align-middle fs-4 quantity text-center border-0" size="1" value="1">
                        <button class="btn btn-primary align-middle fs-4 py-0" data-action="plus">+</button>
                    </div>
                </div>
                <div class="col-12 col-lg-10 mx-auto d-flex justify-content-between mt-3 flex-wrap flex-sm-nowrap">
                    <button type="button" class="btn btn-primary flex-grow-1 me-1 me-sm-2 py-1 px-2 d-flex justify-content-center align-items-center fs-5" data-action="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#f94" class="bi bi-bag-fill me-1" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                            <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z"/>
                        </svg>
                        <span class="text-nowrap fs-5">直接購買</span>
                    </button>
                    <button type="button" class="btn btn-primary order-1 order-sm-0 flex-grow-1 py-1 px-2 mt-1 mt-sm-0 fs-5" data-action="addCart">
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
                    <button type="button" class="btn btn-primary heart<?=$status?> flex-grow-1 ms-1 ms-sm-2 py-1 px-2 d-flex justify-content-center align-items-center text-nowrap fs-5" data-action="saveItem">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="<?=$color?>" class="bi bi-heart-fill h-100 me-1" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                        </svg>
                        <span class="text-nowrap fs-5">收藏商品</span>
                    </button>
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
                                <h2 class="card-title fw-bold fs-3 my-3"><?=$name?></h2>
                                <dl class="list-unstyled my-4 p-2 infoDesc">
                                <?php
                                    foreach(['產品類別'=>$product->get('category'),'配送方式'=>$product->get('shippingType'),'產地'=>$product->get('origin'),'製造商'=>$product->get('manufacturer'),'產品說明'=>$product->get('description')] as $title=>$value){
                                        if(empty($value)) continue;
                                        $value= Util::escape($value);
                                        if($title==='產品說明') $value= nl2br($value);
                                        echo "<dt class='desTitle fw-bold border-bottom'>$title</dt>
                                        <dd class='desContent border-bottom mb-0'>$value</dd>";
                                    }
                                ?>
                                </dl>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="option" role="tabpanel" aria-labelledby="option-tab">
                            <div class="card-body mx-2">
                                <h2 class="card-title fw-bold fs-3 my-3"><?=$name?></h2>
                                <?php //$optionInfo['option_name','status','size','ingredient','price','stock']
                                    foreach($options as $option){
                                        $optName= Util::escape($option->get('name'));
                                        echo "<section class='my-5 border border-3 rounded-3 p-3 pb-2'>
                                                <h3 class='fw-bold fs-4 my-2 priText'>{$optName}</h3>
                                                <dl class='list-unstyled infoDesc p-3'>";
                                        foreach(['規格'=>$option->get('size'),'成分'=>$option->get('ingredient')] as $title=>$value){
                                            if(empty($value)) continue;
                                            $value= Util::escape($value);
                                            echo "<dt class='desTitle fw-bold border-bottom'>$title</dt>
                                                <dd class='desContent d-block border-bottom mb-0'>$value</dd>";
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
                <div class="row row-cols-2 row-cols-lg-4 g-2">
                <?php
                   foreach($relevantProducts as $productCard){
                        require BASE_PATH.'/resource/view/component/productCard.php';
                   }
                ?>
                </div>
                <div class="text-end p-2">
                    <a href="<?=BASE_URL?>/products?relevant=<?=$mainId?>" class="btn btn-primary">看更多
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-right-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                            <path d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div> 
    </div>
</div>