<?php
    //商品格式
//     function item($result){
//         $savedItems= (!empty($_COOKIE["savedItems"])? json_decode($_COOKIE["savedItems"],true) : []);
//         $link= new mysqli('localhost','root','','shop_info',3306);
//         $data= $ids= [];
//         while($row= $result->fetch_assoc()){
//             array_push($data,$row);
//             array_push($ids,e($row["id"]));
//         }  
//         $imgs= $optionInfos= $optionPrices= [];
//         foreach($ids as $id){
//             $stmt= $link->prepare("SELECT * FROM `product_img` WHERE product_id=? ORDER BY sort_order");
//             $stmt->bind_param("i",$id);
//             $stmt->execute();
//             $imgDB= $stmt->get_result();
//             $i= [];
//             while($row= $imgDB->fetch_assoc()){
//                 array_push($i,$row);
//             }   
//             $imgs[$id]= $i;

//             $stmt= $link->prepare("SELECT * FROM `product_option` WHERE product_id=? AND (state='上架中' OR state='缺貨下架')");
//             $stmt->bind_param("i",$id);
//             $stmt->execute();
//             $option= $stmt->get_result();
//             $oi= $op= [];
//             while($oItem= $option->fetch_assoc()){
//                 array_push($oi,["id"=>e($oItem["id"]), "name"=>e($oItem["option_name"]), "state"=>e($oItem["state"]), "price"=>e($oItem["price"]), "stock"=>e($oItem["stock"])]);
//                 array_push($op,e($oItem["price"]));
//             }
//             $optionInfos[$id]= $oi;
//             $optionPrices[$id]= $op;
//         }
//         foreach($data as $dataItem){
//             $id= e($dataItem["id"]);
//             $name= e($dataItem["name"]);
//             $img= $imgs["{$id}"];
//             $img_num= count($img);
//             $optionInfo= $optionInfos["{$id}"];
//             $option_num= count($optionInfo);
//             $optionPrice= $optionPrices["{$id}"];
//             echo <<<HTML
//             <article class="col-6 col-lg-3" data-id="${id}">
//                 <a href="product_set.php?name=title" class="card item d-flex flex-column justify-content-between h-100">
//                     <div id="itemCarousel{$id}_1" class="w-100 carousel carousel-dark slide card-img-top" data-bs-ride="carousel" data-bs-interval="false">
//                         <div class="carousel-inner h-100">
// HTML;
//             //商品照輪播1
//             $i= 0;
//             foreach($img as $imgItem){
//                 echo "<figure class='carousel-item p-1 h-100". (($i==0)?' active':'') ."'>
//                         <img src='".BASE_URL."{$imgItem["path"]}' class='d-block w-100 h-100' alt='{$name}商品照'>
//                     </figure>";
//                 $i++;
//             }
//             echo "</div>";
//             //若大於1張則顯示切換鍵
//             if($img_num>1){
//                 echo <<<HTML
//                         <button class="carousel-control-prev" type="button" data-bs-target="#itemCarousel{$id}_1" data-bs-slide="prev">
//                             <span class="carousel-control-prev-icon" aria-hidden="true"></span>
//                             <span class="visually-hidden">Previous</span>
//                         </button>
//                         <button class="carousel-control-next" type="button" data-bs-target="#itemCarousel{$id}_1" data-bs-slide="next">
//                             <span class="carousel-control-next-icon" aria-hidden="true"></span>
//                             <span class="visually-hidden">Next</span>
//                         </button>
// HTML;
//             }
//             echo "</div>
//                     <div class='card-body d-flex flex-column justify-content-between'>
//                         <div>
//                             <h4 class='card-title fw-bold'>$name</h4>";
//             //商品價格呈現
//             if(min($optionPrice)===max($optionPrice)){
//                 echo "<p>TWD ". min($optionPrice) ."</p>";
//             }else{
//                 echo "<p>TWD ". min($optionPrice).' - TWD '.max($optionPrice) ."</p>";
//             }
//             $saved= in_array($id,$savedItems);
//             $state= ($saved? ' saved' : '');
//             $color= ($saved? '#ce6680' : '#bababa');
//             echo <<<HTML
//                         </div>
//                         <div class="card-text">
//                             <div class="d-flex justify-content-between align-items-stretch">
//                                 <button class="btn btn-primary cart" data-bs-toggle="modal" data-bs-target="#itemCart{$id}" data-action="cartModal">
//                                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart2" viewBox="0 0 16 16">
//                                     <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0"/>
//                                     </svg>
//                                 </button>
//                                 <div class="heart{$state}" data-action="saveItem">
//                                     <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="{$color}" class="bi bi-heart-fill h-100" viewBox="0 0 16 16">
//                                     <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
//                                     </svg>
//                                 </div>
//                             </div>
//                         </div>
//                     </div>
//                 </a>
//                 <!-- 加入購物車視窗 -->
//                 <div class="modal fade popItem" id="itemCart{$id}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
//                     <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
//                         <div class="modal-content">
//                             <div class="modal-body">
//                                 <!--關閉按鈕-->
//                                 <button type="button" class="btn-close" data-bs-dismiss="modal" data-action="closeItem" aria-label="Close"></button>
//                                 <div class="row w-100 h-100 gx-0 p-3 p-lg-4">
//                                     <div class="col-12 col-lg-4">
//                                         <div id="itemCarousel{$id}_2" class="w-100 h-100 carousel carousel-dark slide card-img-top" data-bs-ride="carousel" data-bs-interval="false">
//                                             <div class="carousel-inner h-100">
// HTML;
//             //商品照輪播2
//             $i= 0;
//             $img_opt= [];
//             foreach($img as $imgItem){
//                 echo "<figure class='carousel-item h-100 w-100 text-center". (($i==0)?' active':'') ."'>
//                         <img src='".BASE_URL."{$imgItem["path"]}' class='d-block h-100 m-auto' alt='{$name}商品照'>
//                     </figure>";
//                 array_push($img_opt,$imgItem["product_option_id"]);
//                 $i++;
//             }
//             //若商品選項小於圖片數量則顯示切換鍵                            
//             if($option_num<$img_num){
//                 echo <<<HTML
//                                                 <button class="carousel-control-prev" type="button" data-bs-target="#itemCarousel{$id}_2" data-bs-slide="prev">
//                                                     <span class="carousel-control-prev-icon" aria-hidden="true"></span>
//                                                     <span class="visually-hidden">Previous</span>
//                                                 </button>
//                                                 <button class="carousel-control-next" type="button" data-bs-target="#itemCarousel{$id}_2" data-bs-slide="next">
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
//                                         <h3 class="modal-title fw-bold my-1">$name</h3>
//                                         <div class="itemOption my-1">
// HTML;
//             //商品選項切換鍵
//             $i= $img= 0;
//             foreach($optionInfo as $o){
//                 $s= array_search($o["id"],$img_opt);
//                 if($s!==false){
//                     $img= $s;
//                 }
//                 //只顯示上架中/缺貨商品
//                 if($o["state"]==="上架中"){
//                     echo "<button type='button' data-bs-target='#itemCarousel{$id}_2' data-bs-slide-to='{$img}' class='btn py-0 px-1 mx-1". (($i==0)?" active' aria-current='true":'') ."' aria-label='Slide".($img+1)."' data-id='{$o["id"]}' data-action='itemChange'>{$o["name"]}</button>";
//                     $i++;
//                 }else if($o["state"]==="缺貨下架"){
//                     echo "<button type='button' class='btn py-0 px-1 mx-1' data-action='itemChange' disabled>{$o["name"]}</button>";
//                 }
//             }
//             echo "</div>
//                     <div class='d-flex justify-content-between align-items-center my-lg-3 priceAndQuantity'>";
//             //商品選項價格
//             $i= 0;
//             foreach($optionInfo as $o){
//                 echo "<data class='fs-5 price".(($i!=0)?' hide':'')."' value='{$o["price"]}' data-id='{$o["id"]}' data-max='{$o["stock"]}'>TWD {$o["price"]}</data>";
//                 $i++;
//             }
//             echo <<<HTML
//                                             <div class="itemQuantity">
//                                                 <button class="btn align-middle fs-5" data-action="minus">-</button>
//                                                 <input type="text" class="align-middle fs-5 quantity text-center" size="1" value="1">
//                                                 <button class="btn align-middle fs-5" data-action="plus">+</button>
//                                             </div>
//                                         </div>
//                                         <div class="text-center">
// HTML;
//             echo "<button type='button' class='btn btn-primary". ((isset($_SESSION["state"]) && $_SESSION["state"]===true)?' member':'') ."' data-action='addCart'>";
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
//     $lastItemPID= null;
//     function cart($pid,$oid,$quantity){
//         global $lastItemPID;
//         $equal= (isset($lastItemPID) && (int)$pid==$lastItemPID)? ' mt-0':'';
//         $quantity= (int)$quantity;
//         $link= new mysqli('localhost','root','','shop_info',3306);
//         $stmt= $link->prepare('SELECT name FROM product_main WHERE id=?');
//         $stmt->bind_param("s",$pid);
//         $stmt->execute();
//         $result= $stmt->get_result();
//         $name= '';
//         while($item= $result->fetch_assoc()){
//             $name= e($item["name"]);
//         }
//         $stmt= $link->prepare("SELECT * FROM product_option WHERE product_id=? AND (state='上架中' OR state='缺貨下架')");
//         $stmt->bind_param("s",$pid);
//         $stmt->execute();
//         $result= $stmt->get_result();
//         $opt= [];
//         $opt_num= $result->num_rows;
//         $opt_name= '';
//         $price= 0;
//         while($o= $result->fetch_assoc()){
//             $opt[e($o["id"])]= ['name'=>e($o["option_name"]), 'price'=>e($o["price"]), 'state'=>e($o["state"]), 'stock'=>e($o["stock"])];
//             if($o["id"]==$oid) $opt_name= e($o["option_name"]);
//         }
//         $stmt= $link->prepare('SELECT product_option_id,path FROM product_img WHERE product_id=? AND sort_order=0 ORDER BY id');
//         $stmt->bind_param("s",$pid);
//         $stmt->execute();
//         $result= $stmt->get_result();
//         $img= [];
//         while($i= $result->fetch_assoc()){
//             $img[e($i["product_option_id"])]= ['path'=>e($i["path"])];
//         }
//         $opt_img= [];
//         $imgId= array_keys($opt)[0];
//         foreach($opt as $o=>$c){
//             $imgId= (isset($img[$o])?$o:$imgId);
//             $opt_img[$o]= $imgId;
//         }       
//         echo <<<HTML
//         <div class="col-12 cartItem position-relative{$equal}" data-id="{$pid}">
//             <button type="button" class="btn-close" data-action="delItem"></button>
//                 <div class="card mb-3 h-100">
//                     <article class="row g-0 h-100">
//                         <div class="col-3 col-lg-2 h-100">
// HTML;
//         foreach($img as $o=>$i){
//             echo "<img src='".BASE_URL."{$i["path"]}' class='img-fluid h-100 w-100". (($o==$opt_img[$oid])?'':' hide') ."' alt='選項{$opt[$o]["name"]}圖片' data-id='$o'>";
//         }
//         echo <<<HTML
//                         </div>
//                         <div class="col-9 col-lg-10 h-100">
//                             <div class="card-body h-100 p-4">
//                                 <div class="row g-0 h-100 priceAndQuantity">
//                                     <div class="col-12 d-flex">
//                                         <h4 class="fw-bold my-auto">$name</h4>
//                                     </div>
//                                     <div class="col-12 col-md-8 pe-3 pb-3 d-flex flex-column justify-content-between">
// HTML;
//         if($opt_num>1){
//             echo <<<HTML
//                                         <div class="dropdown itemOption border border-2 rounded px-1">
//                                             <button class="btn dropdown-toggle d-flex justify-content-between align-items-center p-0 w-100" type="button" id="cartItem{$oid}" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false">
//                                                 <span class="fs-5 optName">$opt_name</span>
//                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-down-fill" viewBox="0 0 16 16">
//                                                 <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
//                                                 </svg>
//                                             </button>
//                                             <ul class="dropdown-menu" aria-labelledby="cartItem{$oid}">
// HTML;
//             foreach($opt as $o=>$c){
//                 if($c["state"]==='上架中'){
//                     echo "<li class='dropdown-item fs-5 ". (($o==$oid)?' active':''). "' data-id='$o' data-img='{$opt_img["$o"]}' data-action='cartOptChange'>{$c["name"]}</li>";
//                 }else if($c["state"]==='缺貨下架'){
//                     echo "<li class='dropdown-item fs-5 disabled' data-action='cartOptChange'>{$c["name"]}</li>";
//                 }
//             }                                                    
//             echo "</ul>
//             </div>
//             <div class='d-none d-md-flex justify-content-start ps-1'>";
//             foreach($opt as $o=>$c){
//                 $price= (($o==$oid)? (int)$c["price"]*$quantity : (int)$c["price"]);
//                 echo "<data class='price fs-5 mt-auto". (($o==$oid)?'':' hide'). "' data-id='$o' data-max='{$c["stock"]}' value='$price'>TWD $price</data>";
//             }
//             echo "</div>
//                 </div>
//             <div class='col-5 d-flex d-md-none justify-content-start ps-1'>";
//             foreach($opt as $o=>$c){
//                 $price= (($o==$oid)? (int)$c["price"]*$quantity : (int)$c["price"]);
//                 echo "<data class='price fs-5 mt-auto". (($o==$oid)?'':' hide'). "' data-id='$o' data-max='{$c["stock"]}' value='$price'>TWD $price</data>";
//             }
//         }else{

//             echo <<<HTML
//                                         <div class="itemOption">
//                                             <span class="fs-5 optName">$opt_name</span>
//                                         </div>
//                                         <div class="d-none d-md-flex justify-content-start ps-1">
// HTML;
//             foreach($opt as $o=>$c){
//                 $price= (($o==$oid)? (int)$c["price"]*$quantity : (int)$c["price"]);
//                 echo "<data class='price fs-5 mt-auto". (($o==$oid)?'':' hide'). "' data-id='$o' data-max='{$c["stock"]}' value='$price'>TWD $price</data>";
//             }
        
//             echo "</div>
//                 </div>
//             <div class='col-5 d-flex d-md-none justify-content-start ps-1'>";
//             foreach($opt as $o=>$c){
//                 $price= (($o==$oid)? (int)$c["price"]*$quantity : (int)$c["price"]);
//                 echo "<data class='price fs-5 mt-auto". (($o==$oid)?'':' hide'). "' data-id='$o' data-max='{$c["stock"]}' value='$price'>TWD $price</data>";
//             }
//         }
//         echo <<<HTML
//                                     </div>
//                                     <div class="col-7 col-md-4 d-flex justify-content-center itemQuantity">
//                                         <button class="btn btn-primary my-auto fs-5" data-action="minus">-</button>
//                                         <input type="text" class="my-auto quantity my-auto fs-5 text-center border-0 flex-glow-1" size="1" value="{$quantity}">
//                                         <button class="btn btn-primary my-auto fs-5" data-action="plus">+</button>
//                                     </div>
                                    
//                                 </div>
//                             </div>
//                         </div>
//                     </article>
//                 </div>
//         </div>
// HTML;
//         $lastItemPID= (int)$pid;
//     }
    
?>