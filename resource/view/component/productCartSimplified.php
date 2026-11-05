<?php
    $id= $productCard->get('id');
    $name= $productCard->get('name');
    $imgs= $productCard->get('imgs')??[DEFAULT_PRODUCT_IMG];
    $options= $productCard->get('productOptions');
    $priceRange= implode('-',$productCard->get('priceRange'));
    $firstAvailableOpt= $productCard->getFirstAvailableOption();
    //商品是否收藏
    // $saved= in_array($id,$savedItems);
    // $status= ($saved? ' saved' : '');
    // $color= ($saved? '#e26b7b' : '#bababa');
?>
<div class="col">
    <article class="border border-2 rounded position-relative p-2 savedItem" data-id="<?=$id?>">
        <button type="button" class="btn-close" data-action="removeSavedItem" aria-label="Close"></button>
        <a href="<?=BASE_URL."/products/$id"?>" class="h-100">
            <div id="itemCarousel<?=$id?>_1" class="w-100 carousel carousel-dark slide card-img-top">
                <div class="carousel-inner h-100">
                    
                    <!-- 商品照輪播1(商品+規格照片) -->
                    <?php
                        $imgNum= count($imgs);
                        $isFirst= true;
                        foreach($imgs as $img){
                            echo "<figure class='carousel-item p-1 h-100". ($isFirst?' active':'') ."'>
                                    <img src='".PRODUCT_IMG_PATH."{$img}' class='d-block w-100' alt='{$name}商品照'>
                                </figure>";
                            $isFirst= false;
                        }
                        foreach($options as $option){
                            $imgNum+= count($option->get('imgs'));
                            foreach($option->get('imgs') as $img){
                                echo "<figure class='carousel-item p-1 h-100". ($isFirst?' active':'') ."'>
                                        <img src='".PRODUCT_IMG_PATH."{$img}' class='d-block w-100' alt='{$option->get('name')}規格照'>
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
        </a>
                        
        <div class="card-body d-flex flex-column justify-content-between">
            <div>
                <h3 class="card-title fw-bold fs-4"><?=$name?></h3>
                <p>TWD <?=$priceRange?></p>
            </div>
        </div>
    </article>
</div>