<?php//購物車商品格式
    //[item=> 'pid,oid', quantity=>數值];
        extract($data);
        $oids= $optGroup= [];
        foreach($option as $o){
            $optGroup[$o['product_id']][$o['id']]= $o;
            $oids[]= $o['id'];
        }
        //商品選項對應的商品照
        $optImgs= [];
        $imgId= array_keys($imgInDB)[0];
        foreach($oids as $i){
            $imgId= (isset($imgInDB[$i])? $i:$imgId);
            $optImgs[$i]= $imgId;
        }
        $testImg= ASSETS_BASE_PATH.'img/test.jpg';
        foreach($items as $oid=>['pid'=>$pid,'quantity'=>$quantity]){
            echo "<div class='col cartItem position-relative' data-id='{$pid}'>
                <button type='button' class='btn-close me-2' data-action='delItem'></button>
                    <a href='".BASE_URL."/single_product/$pid' class='card mb-3 h-100'>";
            echo <<<HTML
                        <article class="row g-0 h-100">
                            <div class="col-3 col-lg-2 h-100 p-1">
HTML;
            //商品照
            foreach($optGroup[$pid] as $id=>$info){
                echo "<img src='".ASSETS_BASE_PATH."{$imgInDB[$optImgs[$id]]['path']}' class='img-fluid w-100 h-100". (($id==$oid)?'':' hide') ."' alt='{$info['option_name']}圖片' data-id='$id'>";
            }
            echo <<<HTML
                            </div>
                            <div class="col-9 col-lg-10 h-100">
                                <div class="card-body h-100 p-4">
                                    <div class="row g-0 h-100 priceAndQuantity">
                                        <div class="col-12 d-flex">
                                            <h2 class="fw-bold my-auto fs-4">{$name["$pid"]}</h2>
                                        </div>
                                        <div class="col-12 col-md-8 pe-3 pb-3 d-flex flex-column justify-content-between">
HTML;
            // 若商品多規格
            if(count($optGroup[$pid])>1){
                echo <<<HTML
                                            <div class="dropdown itemOption border border-2 rounded px-1">
                                                <button class="btn dropdown-toggle d-flex justify-content-between align-items-center p-0 w-100" type="button" id="cartItem{$oid}" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false">
                                                    <span class="fs-5 optName">{$optGroup[$pid][$oid]['option_name']}</span>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-down-fill" viewBox="0 0 16 16">
                                                    <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
                                                    </svg>
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="cartItem{$oid}">
HTML;
                foreach($optGroup[$pid] as $id=>$info){
                    if($info['status']==='上架中'){
                        echo "<li class='dropdown-item fs-5 ". (($id==$oid)?' active':''). "' data-id='$id' data-img='{$optImgs[$id]}' data-action='cartOptChange'>{$info['option_name']}</li>";
                    }else if($info['status']==='缺貨下架'){
                        echo "<li class='dropdown-item fs-5 disabled' data-action='cartOptChange'>{$info['option_name']}</li>";
                    }
                }                                                    
                echo "</ul>
                </div>
                <div class='d-none d-md-flex justify-content-start ps-1'>";
                foreach($optGroup[$pid] as $id=>$info){
                    $price= (($id==$oid)? (int)$info['price']*$quantity : (int)$info['price']);
                    echo "<data class='price fs-5 mt-auto". (($id==$oid)?'':' hide'). "' data-id='$id' data-max='{$info['stock']}' value='$price'>TWD $price</data>";
                }
                echo "</div>
                    </div>
                <div class='col-12 col-sm-5 d-flex d-md-none justify-content-start ps-1'>";
                foreach($optGroup[$pid] as $id=>$info){
                    $price= (($id==$oid)? (int)$info['price']*$quantity : (int)$info['price']);
                    echo "<data class='price fs-5 mt-auto". (($id==$oid)?'':' hide'). "' data-id='$id' data-max='{$info['stock']}' value='$price'>TWD $price</data>";
                }

            }else{

                echo <<<HTML
                                            <div class="itemOption">
                                                <span class="fs-5 optName hide">{$optGroup[$pid][$oid]['option_name']}</span>
                                            </div>
                                            <div class="d-none d-md-flex justify-content-start ps-1">
HTML;
                foreach($optGroup[$pid] as $id=>$info){
                    $price= (($id==$oid)? (int)$info['price']*$quantity : (int)$info['price']);
                    echo "<data class='price fs-5 mt-auto". (($id==$oid)?'':' hide'). "' data-id='$id' data-max='{$info['stock']}' value='$price'>TWD $price</data>";
                }
            
                echo "</div>
                    </div>
                <div class='col-12 col-sm-5 d-flex d-md-none justify-content-start ps-1'>";
                foreach($optGroup[$pid] as $id=>$info){
                    $price= (($id==$oid)? (int)$info['price']*$quantity : (int)$info['price']);
                    echo "<data class='price fs-5 mt-auto". (($id==$oid)?'':' hide'). "' data-id='$id' data-max='{$info['stock']}' value='$price'>TWD $price</data>";
                }
            }
            echo <<<HTML
                                        </div>
                                        <div class="col-12 col-sm-7 col-md-4 d-flex justify-content-end justify-content-sm-center itemQuantity" data-action="stopDefault">
                                            <button class="btn btn-primary my-auto fs-5" data-action="minus">-</button>
                                            <input type="text" class="my-auto quantity my-auto fs-5 text-center border-0 flex-glow-1" size="1" value="{$quantity}">
                                            <button class="btn btn-primary my-auto fs-5" data-action="plus">+</button>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </article>
                    </a>
            </div>
HTML;
        }
    }
?>