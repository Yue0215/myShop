<?php use Support\Util; ?>
<button type="button" class="btn-close me-2" data-action="removeItem"></button>
<article class="border border-2 rounded mb-3 row g-0 h-100">
    <div class="col-3 col-lg-2 h-100 p-1">
        <a href="<?=BASE_URL."/products/$pid"?>" class="d-inline-block h-100">
        <?php
            //商品照
            foreach($availableOptionInfo as $oid=>$info){
                $isHide= ($oid===$option?'':' hide');
                $aoImg= Util::escape($info['img']);
                $aoName= Util::escape($info['name']);
                echo "<img src='".PRODUCT_IMG_PATH."{$aoImg}' class='img-fluid w-100 h-100{$isHide}' alt='{$aoName}圖片' data-id='{$oid}'>";
            }
        ?>
        </a>
    </div>
    <div class="col-9 col-lg-10 h-100">
        <div class="card-body h-100 p-4">
            <div class="row g-0 h-100 priceAndQuantity">
                <div class="col-12 d-flex">
                    <h2 class="fw-bold my-auto fs-4"><?=$name?></h2>
                </div>
                <div class="col-12 col-md-8 pe-3 pb-3 d-flex flex-column justify-content-between">
                <?php
                    // 若商品多規格
                    if(count($availableOptionInfo)>1){
                        echo <<<HTML
                        <div class="dropdown itemOption border border-2 rounded px-1">
                            <button class="btn dropdown-toggle d-flex justify-content-between align-items-center p-0 w-100" type="button" id="cartItem{$option}" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false">
                                <span class="fs-5">$optName</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-down-fill" viewBox="0 0 16 16">
                                <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
                                </svg>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="cartItem{$option}">
HTML;
                        foreach($availableOptionInfo as $oid=>$info){
                            // $aoImg= $availableOptionInfo[$availableOption]['img'];
                            $aoName= Util::escape($info['name']);
                            $aoPrice= $info['price'];
                            $aoStock= $info['stock'];
                            $status= (($oid==$option)?' active': (($aoStock<1)?' disabled':'') );
                            echo "<li class='dropdown-item optName fs-5{$status}' data-id='{$oid}' data-max='{$aoStock}'' data-price='{$aoPrice}' data-action='cartOptChange'>{$aoName}</li>";
                        }                   
                        echo "</ul>
                        </div>";
                    }else{
                        $info= array_values($availableOptionInfo)[0];
                        $aoPrice= $info['price'];
                        $aoStock= $info['stock'];
                        echo <<<HTML
                        <div class="itemOption">
                            <span class="fs-5 optName active" data-id="{$option}" data-max="{$aoStock}" data-price="{$aoPrice}">$optName</span>
                        </div>
HTML;
                    }
                ?>
                <!-- RWD -->
                <div class="d-none d-md-flex justify-content-start ps-1">
                    <data class="price fs-5 mt-auto" value="<?=$price?>">TWD <?=$price?></data>
                </div>
                </div>
                <div class="col-12 col-sm-5 d-flex d-md-none justify-content-start ps-1">
                    <data class="price fs-5 mt-auto" value="<?=$price?>">TWD <?=$price?></data>
                </div>
                <div class="col-12 col-sm-7 col-md-4 d-flex justify-content-end justify-content-sm-center itemQuantity" data-action="stopDefault">
                    <button class="btn btn-primary my-auto fs-5" data-action="minus">-</button>
                    <input type="text" name="quantity" class="my-auto quantity my-auto fs-5 text-center border-0 flex-glow-1" size="1" value="<?=$quantity?>">
                    <button class="btn btn-primary my-auto fs-5" data-action="plus">+</button>
                </div>
            </div>
        </div>
    </div>
</article>

