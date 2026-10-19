<?php
    use Support\Util;
?>
<div class="col position-relative cartItem" data-id="<?=$pid?>">
    <article class="m-2 border-bottom mb-3 row g-0 h-100">
        <div class="col-3 h-100 p-1">
        <?php
            //商品照
            $info= $availableOptionInfo[$option];
            $optName= Util::escape($info['name']);
            $optImg= Util::escape($info['img']);
            $optPrice= $info['price'];
            echo "<img src='".ASSETS_BASE_PATH."{$optImg}' class='img-fluid w-100 h-100' alt='{$optName}圖片'>";
        ?>
        </div>
        <div class="col-9 h-100">
            <div class="card-body h-100 p-4">
                <div class="row g-2 h-100">
                    <div class="col-12">
                        <h2 class="fw-bold my-auto fs-5"><?=$name?></h2>
                    </div>
                    <div class="col-12 col-md-8 pe-3 pb-3">
                        <div class=""><?=$optName?></div>
                    </div>
                    <div class="col-12 d-flex justify-content-between ps-1">
                        <data class="mt-auto" value="<?=$optPrice?>">TWD <?=$optPrice?></data>
                        <data class="my-auto fs-5 fw-bold text-center" value="<?=$quantity?>">x <?=$quantity?></data>
                    </div>
                </div>
            </div>
        </div>
    </article>
</div>


        
    
