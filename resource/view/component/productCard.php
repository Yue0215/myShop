<?php
    // ProductCard
    //     $id;
    //     $name;
    //     $status;
    //     $imgs;
    //     $priceRange;
    //     $productOptions;
    // ProductOption
    //     $id;
    //     $name;
    //     $status;
    //     $size;
    //     $ingredient;
    //     $price;
    //     $stock;
    //     $launchTime;
    //     $imgs;
    $id= $productCard->get('id');
    $name= $productCard->get('name');
    $imgs= $productCard->get('imgs');
    $options= $productCard->get('productOptions');
    $priceRange= implode('-',$productCard->get('priceRange'));
    $firstAvailableOpt= $productCard->getFirstAvailableOption();
    //商品是否收藏
    $saved= in_array($id,$savedItems);
    $status= ($saved? ' saved' : '');
    $color= ($saved? '#e26b7b' : '#bababa');
?>
<article class="col" data-id="<?=$id?>">
    <a href="<?=BASE_URL."/products/$id"?>" class="card item d-flex flex-column justify-content-between h-100">
     <!-- <a class="card item d-flex flex-column justify-content-between h-100"> -->
        <div id="itemCarousel<?=$id?>_1" class="w-100 carousel carousel-dark slide card-img-top">
            <div class="carousel-inner h-100">
            <!-- 商品照輪播1(商品+規格照片) -->
            <?php
                $imgNum= count($imgs);
                $isFirst= true;
                foreach($imgs as $img){
                    echo "<figure class='carousel-item p-1 h-100". ($isFirst?' active':'') ."'>
                            <img src='".ASSETS_BASE_PATH."{$img}' class='d-block w-100' alt='{$name}商品照'>
                        </figure>";
                    $isFirst= false;
                }
                foreach($options as $option){
                    $imgNum+= count($option->get('imgs'));
                    foreach($option->get('imgs') as $img){
                        echo "<figure class='carousel-item p-1 h-100". ($isFirst?' active':'') ."'>
                                <img src='".ASSETS_BASE_PATH."{$img}' class='d-block w-100' alt='{$option->get('name')}規格照'>
                            </figure>";
                        $isFirst= false;
                    }
                }
                echo "</div>";
                //若大於1張則顯示切換鍵
                if($imgNum>1){
                    echo <<<HTML
                            <button class="carousel-control-prev" type="button" data-bs-target="#itemCarousel{$id}_1" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#itemCarousel{$id}_1" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
HTML;
                }
            ?>
        </div>
        <div class="card-body d-flex flex-column justify-content-between">
            <div>
                <h3 class="card-title fw-bold fs-4"><?=$name?></h3>
                <p>TWD <?=$priceRange?></p>
            </div>
            <!--加入購物車、收藏商品-->
            <div class="card-text">
                <div class="d-flex justify-content-between align-items-stretch">
                    <button class="btn btn-primary cart" data-bs-toggle="modal" data-bs-target="#itemCart<?=$id?>" data-action="cartModal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart2" viewBox="0 0 16 16">
                        <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0"/>
                        </svg>
                    </button>
                    <div class="heart<?=$status?>" role="button" data-action="saveItem">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="<?=$color?>" class="bi bi-heart-fill h-100" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </a>
    <!-- 加入購物車視窗 -->
    <div class="modal fade window itemInfo popItem" id="itemCart<?=$id?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="container">
                    <!--關閉按鈕-->
                    <button type="button" class="btn-close" data-bs-dismiss="modal" data-action="closeItem" aria-label="Close"></button>
                    <div class="row w-100 h-100 gx-0 p-3 p-lg-4">
                        <div class="col-12 col-lg-4">
                            <div id="itemCarousel<?=$id?>_2" class="w-100 h-100 carousel carousel-dark slide card-img-top">
                                <div class="carousel-inner h-100">
                                <!-- 商品照輪播2(各規格第一張照片) -->
                                <?php
                                    // $isFirst= true;
                                    if(!isset($firstAvailableOpt)){
                                        echo "<figure class='carousel-item h-100 w-100 text-center active'>
                                                <img src='".ASSETS_BASE_PATH.($imgs[0] ?? 'img/defaults/productNoImg.jpg' )."' class='d-block h-100 m-auto' alt='{$name}商品照'>
                                            </figure>";
                                    }else{
                                        $isFirst= true;
                                        foreach($options as $option){
                                        echo "<figure class='carousel-item h-100 w-100 text-center". (($option->get('id')===$firstAvailableOpt && $isFirst)?' active':'') ."'>
                                                <img src='".ASSETS_BASE_PATH.($option->get('imgs')[0] ?? $imgs[0] ?? 'img/defaults/productNoImg.jpg' )."' class='d-block h-100 m-auto' alt='{$option->get('name')}規格照'>
                                            </figure>";
                                        if($option->get('id')===$firstAvailableOpt) $isFirst= false;
                                            // if($option->get('stock')>0){
                                            //     echo "<figure class='carousel-item h-100 w-100 text-center". ($isFirst?' active':'') ."'>
                                            //             <img src='".ASSETS_BASE_PATH.($option->get('imgs')[0] ?? $imgs[0] ?? 'img/defaults/productNoImg.jpg' )."' class='d-block h-100 m-auto' alt='{$option->get('name')}規格照'>
                                            //         </figure>";
                                            //     $isFirst= false;
                                            // }else{
                                            //     echo "<figure class='carousel-item h-100 w-100 text-center'>
                                            //             <img src='".ASSETS_BASE_PATH.($option->get('imgs')[0] ?? $imgs[0] ?? 'img/defaults/productNoImg.jpg' )."' class='d-block h-100 m-auto' alt='{$option->get('name')}規格照'>
                                            //         </figure>";
                                            // }
                                        }
                                    }
                                    
                                ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-8 d-flex flex-column justify-content-between ps-lg-3">
                            <h4 class="modal-title fw-bold my-1"><?=$name?></h4>
                            <div class="itemOption my-1">
                            <?php
                                //商品選項切換鍵
                                // $isFirst= true;
                                $showPrice= 0;
                                $showStock= 0;
                                $index= 0;
                                foreach($options as $option){
                                    if($option->get('stock')>0){
                                        echo "<button type='button' data-bs-target='#itemCarousel{$id}_2' data-bs-slide-to='$index' class='btn py-1 px-2 mx-1". (($option->get('id')===$firstAvailableOpt)?' active aria-current="true"':'') ."' aria-label='Slide1' data-id='{$option->get('id')}' data-price='{$option->get('price')}' data-stock='{$option->get('stock')}' data-action='itemChange'>{$option->get('name')}</button>";
                                        if($option->get('id')===$firstAvailableOpt){
                                            $showPrice= $option->get('price');
                                            $showStock= $option->get('stock');
                                        }
                                    }else{
                                        echo "<button type='button' class='btn py-1 px-2 mx-1' disabled>{$option->get('name')}</button>";
                                    }
                                    $index++;
                                }
                            ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center my-lg-3 priceAndQuantity">
                                <data class="fs-5 price" value="<?=$showPrice?>">TWD <?=$showPrice?></data>
                                <div class="itemQuantity">
                                    <data class='text-muted me-4 align-middle stock' value="<?=$showStock?>">庫存數量: <?=$showStock?></data>
                                    <button class="btn btn-primary align-middle fs-5 py-0" data-action="minus">-</button>
                                    <input type="text" name="price" class="align-middle fs-5 quantity text-center border-0" size="1" value="1">
                                    <button class="btn btn-primary align-middle fs-5 py-0" data-action="plus">+</button>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="button" class="btn btn-primary" data-action="addCart">
                                    <span class="hide cartAnimation">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#ebe1d6" class="bi bi-text-right" viewBox="0 0 16 12">
                                        <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-4-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m4-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-4-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"/>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart2" viewBox="0 0 16 16">
                                        <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0"/>
                                        </svg>
                                    </span>
                                    <span class="cartText">加入購物車</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</article>