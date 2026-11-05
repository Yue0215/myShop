<?php
//     use Support\Util;

//     //商品格式
//     function items($data){
//         if(empty($data)) return;
//         extract($data);
//         // var_dump($data);
//         foreach($pItems as $p){
//             // var_dump($p);
//             if(is_array($p)){
//                 $pid= Util::escape($p[0]['id']);
//                 $name= Util::escape($p[0]['name']);
//                 $optNum= count($p);
//                 $imgs= array_column($p,'path','sort_order'); //屬於同一商品的商品照
//                 ksort($imgs);
//                 $imgs= array_values($imgs);
//                 $imgNum= count($imgs);
//                 $imgOpt= array_column($p,'option_id'); //具有商品照的商品選項ID陣列
//                 $optionPrice= array_column($p,'price');
//                 $priceRange= (min($optionPrice)===max($optionPrice))?
//                 "<p>TWD ". min($optionPrice) ."</p>" : 
//                 "<p>TWD ". min($optionPrice).' - '.max($optionPrice) ."</p>";
//             }else{
//                 $pid= Util::escape($p['id']);
//                 $name= Util::escape($p['name']);
//                 $optNum= 1;
//                 $priceRange= "<p>TWD {$p['price']}</p>" ;
//             }
//             // $pid= Util::escape($id);
//             // $name= Util::escape($p['name']);
//             // $imgs= array_filter($pItems,fn($i)=> $i['id']==$p['id'] ); //屬於同一商品的商品照
//             // $imgOpt= array_column($imgs,'product_option_id'); //具有商品照的商品選項ID陣列
//             // $imgNum= count($imgs);
//             // $optionInfo= array_filter($pItems,fn($i)=> $i['id']==$p['id'] ); //屬於同一商品的商品資訊
//             // $optNum= count($optionInfo);
//             // $optionPrice= array_column($optionInfo,'price');
//             // $priceRange= (min($optionPrice)===max($optionPrice))?
//             //     "<p>TWD ". min($optionPrice) ."</p>" : 
//             //     "<p>TWD ". min($optionPrice).' - '.max($optionPrice) ."</p>";
//             //商品是否收藏
//             $saved= in_array($pid,$savedItems);
//             $status= ($saved? ' saved' : '');
//             $color= ($saved? '#e26b7b' : '#bababa');
//             echo "<article class='col' data-id='${pid}'>
//                 <a href='".BASE_URL."/products/$pid' class='card item d-flex flex-column justify-content-between h-100'>";
//             echo <<<HTML
//                     <div id="itemCarousel{$pid}_1" class="w-100 carousel carousel-dark slide card-img-top">
//                         <div class="carousel-inner h-100">
// HTML;
//             //商品照輪播1
//             $isFirst= true;
//             foreach($imgs as $img){
//                 echo "<figure class='carousel-item p-1 h-100". ($isFirst?' active':'') ."'>
//                         <img src='".ASSETS_BASE_PATH."{$img}' class='d-block w-100' alt='{$name}商品照'>
//                     </figure>";
//                 $isFirst= false;
//             }
//             echo "</div>";
//             //若大於1張則顯示切換鍵
//             if($imgNum>1){
//                 echo <<<HTML
//                         <button class="carousel-control-prev" type="button" data-bs-target="#itemCarousel{$pid}_1" data-bs-slide="prev">
//                             <span class="carousel-control-prev-icon" aria-hidden="true"></span>
//                             <span class="visually-hidden">Previous</span>
//                         </button>
//                         <button class="carousel-control-next" type="button" data-bs-target="#itemCarousel{$pid}_1" data-bs-slide="next">
//                             <span class="carousel-control-next-icon" aria-hidden="true"></span>
//                             <span class="visually-hidden">Next</span>
//                         </button>
// HTML;
//             }
//             echo <<<HTML
//                 </div>
//                     <div class="card-body d-flex flex-column justify-content-between">
//                         <div>
//                             <h3 class="card-title fw-bold fs-4">$name</h3>
//                             $priceRange      
//                         </div>
//                         <!--加入購物車、收藏商品-->
//                         <div class="card-text">
//                             <div class="d-flex justify-content-between align-items-stretch">
//                                 <button class="btn btn-primary cart" data-bs-toggle="modal" data-bs-target="#itemCart{$pid}" data-action="cartModal">
//                                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart2" viewBox="0 0 16 16">
//                                     <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0"/>
//                                     </svg>
//                                 </button>
//                                 <div class="heart{$status}" role="button" data-action="saveItem">
//                                     <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="{$color}" class="bi bi-heart-fill h-100" viewBox="0 0 16 16">
//                                     <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
//                                     </svg>
//                                 </div>
//                             </div>
//                         </div>
//                     </div>
//                 </a>
//                 <!-- 加入購物車視窗 -->
//                 <div class="modal fade window itemInfo" id="itemCart{$pid}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
//                     <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
//                         <div class="modal-content">
//                             <div class="modal-body">
//                                 <!--關閉按鈕-->
//                                 <button type="button" class="btn-close" data-bs-dismiss="modal" data-action="closeItem" aria-label="Close"></button>
//                                 <div class="row w-100 h-100 gx-0 p-3 p-lg-4">
//                                     <div class="col-12 col-lg-4">
//                                         <div id="itemCarousel{$pid}_2" class="w-100 h-100 carousel carousel-dark slide card-img-top">
//                                             <div class="carousel-inner h-100">
// HTML;
//             //商品照輪播2
//             $isFirst= true;
//             foreach($imgs as $img){
//                 echo "<figure class='carousel-item h-100 w-100 text-center". ($isFirst?' active':'') ."'>
//                         <img src='".ASSETS_BASE_PATH."{$img}' class='d-block h-100 m-auto' alt='{$name}商品照'>
//                     </figure>";
//                 $isFirst= false;
//             }
//             //若商品選項小於圖片數量則顯示切換鍵                            
//             if($optNum<$imgNum){
//                 echo <<<HTML
//                                                 <button class="carousel-control-prev" type="button" data-bs-target="#itemCarousel{$pid}_2" data-bs-slide="prev" data-action="stopDefault">
//                                                     <span class="carousel-control-prev-icon" aria-hidden="true"></span>
//                                                     <span class="visually-hidden">Previous</span>
//                                                 </button>
//                                                 <button class="carousel-control-next" type="button" data-bs-target="#itemCarousel{$pid}_2" data-bs-slide="next" data-action="stopDefault">
//                                                     <span class="carousel-control-next-icon" aria-hidden="true"></span>
//                                                     <span class="visually-hidden">Next</span>
//                                                 </button>
// HTML;
//             }
//             echo <<<HTML
//                                             </div>
//                                         </div>
//                                     </div>
//                                     <div class="col-12 col-lg-8 d-flex flex-column justify-content-between ps-lg-3">
//                                         <h4 class="modal-title fw-bold my-1">$name</h4>
//                                         <div class="itemOption my-1">
// HTML;
//             //商品選項切換鍵
//             $isFirst= true;
//             $img= 0;
//             foreach($p as $o){
//                 $s= array_search($o['id'],$imgOpt); //若此商品選項有商品照則更新 否則跟前一選項相同
//                 if($s!==false){
//                     $img= $s;
//                 }
//                 //上架中/缺貨商品
//                 if($o['status']==='上架中'){
//                     echo "<button type='button' data-bs-target='#itemCarousel{$pid}_2' data-bs-slide-to='{$img}' class='btn py-0 px-1 mx-1". ($optNum>1?'':' hide') . ($isFirst?" active' aria-current='true":'') ."' aria-label='Slide".($img+1)."' data-id='{$o['id']}' data-action='itemChange'>{$o['option_name']}</button>";
//                     $isFirst= false;
//                 }else if($o['status']==='缺貨下架'){
//                     echo "<button type='button' class='btn py-0 px-1 mx-1' data-action='itemChange' disabled>{$o['option_name']}</button>";
//                 }
//             }
//             echo "</div>
//                     <div class='d-flex justify-content-between align-items-center my-lg-3 priceAndQuantity'>";
//             //商品選項價格
//             $isFirst= true;
//             foreach($p as $o){
//                 echo "<data class='fs-5 price".((!$isFirst)?' hide':'')."' value='{$o['price']}' data-id='{$o['id']}' data-max='{$o['stock']}'>TWD {$o['price']}</data>";
//                 $isFirst= false;
//             }
//             echo <<<HTML
//                                             <div class="itemQuantity">
//                                                 <button class="btn btn-primary align-middle fs-5 py-0" data-action="minus">-</button>
//                                                 <input type="text" class="align-middle fs-5 quantity text-center border-0" size="1" value="1">
//                                                 <button class="btn btn-primary align-middle fs-5 py-0" data-action="plus">+</button>
//                                             </div>
//                                         </div>
//                                         <div class="text-center">
// HTML;
//             echo "<button type='button' class='btn btn-primary' data-action='addCart'>";
//             echo <<<HTML
//                                                 <span class="hide cartAnimation">
//                                                     <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#ebe1d6" class="bi bi-text-right" viewBox="0 0 16 12">
//                                                     <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-4-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m4-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-4-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"/>
//                                                     </svg>
//                                                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart2" viewBox="0 0 16 16">
//                                                     <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0"/>
//                                                     </svg>
//                                                 </span>
//                                                 <span class="cartText">加入購物車</span>
//                                             </button>
//                                         </div>
//                                     </div>
//                                 </div>
//                             </div>
//                         </div>
//                     </div>
//                 </div>
//             </article>
// HTML;
//         }
//     }

//     //購物車商品格式
//     //[item=> 'pid,oid', quantity=>數值];
//     function carts($data){
//         extract($data);
//         $oids= $optGroup= [];
//         foreach($option as $o){
//             $optGroup[$o['product_id']][$o['id']]= $o;
//             $oids[]= $o['id'];
//         }
//         //商品選項對應的商品照
//         $optImgs= [];
//         $imgId= array_keys($imgInDB)[0];
//         foreach($oids as $i){
//             $imgId= (isset($imgInDB[$i])? $i:$imgId);
//             $optImgs[$i]= $imgId;
//         }
//         $testImg= ASSETS_BASE_PATH.'img/test.jpg';
//         foreach($items as $oid=>['pid'=>$pid,'quantity'=>$quantity]){
//             echo "<div class='col cartItem position-relative' data-id='{$pid}'>
//                 <button type='button' class='btn-close me-2' data-action='delItem'></button>
//                     <a href='".BASE_URL."/single_product/$pid' class='card mb-3 h-100'>";
//             echo <<<HTML
//                         <article class="row g-0 h-100">
//                             <div class="col-3 col-lg-2 h-100 p-1">
// HTML;
//             //商品照
//             foreach($optGroup[$pid] as $id=>$info){
//                 echo "<img src='".ASSETS_BASE_PATH."{$imgInDB[$optImgs[$id]]['path']}' class='img-fluid w-100 h-100". (($id==$oid)?'':' hide') ."' alt='{$info['option_name']}圖片' data-id='$id'>";
//             }
//             echo <<<HTML
//                             </div>
//                             <div class="col-9 col-lg-10 h-100">
//                                 <div class="card-body h-100 p-4">
//                                     <div class="row g-0 h-100 priceAndQuantity">
//                                         <div class="col-12 d-flex">
//                                             <h2 class="fw-bold my-auto fs-4">{$name["$pid"]}</h2>
//                                         </div>
//                                         <div class="col-12 col-md-8 pe-3 pb-3 d-flex flex-column justify-content-between">
// HTML;
//             // 若商品多規格
//             if(count($optGroup[$pid])>1){
//                 echo <<<HTML
//                                             <div class="dropdown itemOption border border-2 rounded px-1">
//                                                 <button class="btn dropdown-toggle d-flex justify-content-between align-items-center p-0 w-100" type="button" id="cartItem{$oid}" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false">
//                                                     <span class="fs-5 optName">{$optGroup[$pid][$oid]['option_name']}</span>
//                                                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-down-fill" viewBox="0 0 16 16">
//                                                     <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
//                                                     </svg>
//                                                 </button>
//                                                 <ul class="dropdown-menu" aria-labelledby="cartItem{$oid}">
// HTML;
//                 foreach($optGroup[$pid] as $id=>$info){
//                     if($info['status']==='上架中'){
//                         echo "<li class='dropdown-item fs-5 ". (($id==$oid)?' active':''). "' data-id='$id' data-img='{$optImgs[$id]}' data-action='cartOptChange'>{$info['option_name']}</li>";
//                     }else if($info['status']==='缺貨下架'){
//                         echo "<li class='dropdown-item fs-5 disabled' data-action='cartOptChange'>{$info['option_name']}</li>";
//                     }
//                 }                                                    
//                 echo "</ul>
//                 </div>
//                 <div class='d-none d-md-flex justify-content-start ps-1'>";
//                 foreach($optGroup[$pid] as $id=>$info){
//                     $price= (($id==$oid)? (int)$info['price']*$quantity : (int)$info['price']);
//                     echo "<data class='price fs-5 mt-auto". (($id==$oid)?'':' hide'). "' data-id='$id' data-max='{$info['stock']}' value='$price'>TWD $price</data>";
//                 }
//                 echo "</div>
//                     </div>
//                 <div class='col-12 col-sm-5 d-flex d-md-none justify-content-start ps-1'>";
//                 foreach($optGroup[$pid] as $id=>$info){
//                     $price= (($id==$oid)? (int)$info['price']*$quantity : (int)$info['price']);
//                     echo "<data class='price fs-5 mt-auto". (($id==$oid)?'':' hide'). "' data-id='$id' data-max='{$info['stock']}' value='$price'>TWD $price</data>";
//                 }

//             }else{

//                 echo <<<HTML
//                                             <div class="itemOption">
//                                                 <span class="fs-5 optName hide">{$optGroup[$pid][$oid]['option_name']}</span>
//                                             </div>
//                                             <div class="d-none d-md-flex justify-content-start ps-1">
// HTML;
//                 foreach($optGroup[$pid] as $id=>$info){
//                     $price= (($id==$oid)? (int)$info['price']*$quantity : (int)$info['price']);
//                     echo "<data class='price fs-5 mt-auto". (($id==$oid)?'':' hide'). "' data-id='$id' data-max='{$info['stock']}' value='$price'>TWD $price</data>";
//                 }
            
//                 echo "</div>
//                     </div>
//                 <div class='col-12 col-sm-5 d-flex d-md-none justify-content-start ps-1'>";
//                 foreach($optGroup[$pid] as $id=>$info){
//                     $price= (($id==$oid)? (int)$info['price']*$quantity : (int)$info['price']);
//                     echo "<data class='price fs-5 mt-auto". (($id==$oid)?'':' hide'). "' data-id='$id' data-max='{$info['stock']}' value='$price'>TWD $price</data>";
//                 }
//             }
//             echo <<<HTML
//                                         </div>
//                                         <div class="col-12 col-sm-7 col-md-4 d-flex justify-content-end justify-content-sm-center itemQuantity" data-action="stopDefault">
//                                             <button class="btn btn-primary my-auto fs-5" data-action="minus">-</button>
//                                             <input type="text" class="my-auto quantity my-auto fs-5 text-center border-0 flex-glow-1" size="1" value="{$quantity}">
//                                             <button class="btn btn-primary my-auto fs-5" data-action="plus">+</button>
//                                         </div>
                                        
//                                     </div>
//                                 </div>
//                             </div>
//                         </article>
//                     </a>
//             </div>
// HTML;
//         }
//     }

//     //頁籤
//     function showPage($pageLink){
//         echo "<nav class='my-3 w-100' aria-label='Page navigation'>
//                 <ul class='pagination pagination-md justify-content-center'>";
//         foreach($pageLink as $p){
//             switch($p['type']){
//                 case 'page':
//                     $isActive= ($p['active']?' active':'');
//                     $isAble= ($p['active']?' disabled':'');
//                     echo "<li class='page-item$isActive'>
//                             <button type='button' class='page-link' data-action='pageChange' data-goal={$p['value']}$isAble>{$p['value']}</button>
//                             </li>";
//                     break;
//                 case 'control':
//                     $goal= (isset($p['value'])?"data-goal='{$p['value']}'":'');
//                     echo "<li class='page-item'>
//                             <button type='button' class='page-link' data-action='pageChange' $goal aria-label='{$p['action']}'>
//                             <span aria-hidden='true'>{$p['view']}</span>
//                             </button>
//                         </li>";
//                     break;
//                 default:
//             }        
//         }
//         echo "</ul>
//             </nav>";
        
//     }

?> -->