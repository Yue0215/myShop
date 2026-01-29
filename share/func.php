<?php
    //字串處理
    function e($str){
        return nl2br(htmlspecialchars($str, ENT_QUOTES, 'UTF-8'));
    }
    //商品框架
    function item($result){
        $link= new mysqli('localhost','root','','shop_info',3306);
        $data= $ids= [];
        while($row= $result->fetch_assoc()){
            array_push($data,$row);
            array_push($ids,$row["id"]);
        }  
        $imgs= $optionInfos= $optionPrices= [];
        foreach($ids as $id){
            $stmt= $link->prepare("SELECT * FROM `product_img` WHERE product_id=? ORDER BY sort_order");
            $stmt->bind_param("i",$id);
            $stmt->execute();
            $imgDB= $stmt->get_result();
            $i= [];
            while($row= $imgDB->fetch_assoc()){
                array_push($i,$row);
            }   
            $imgs[$id]= $i;

            $stmt= $link->prepare("SELECT * FROM `product_option` WHERE product_id=?");
            $stmt->bind_param("i",$id);
            $stmt->execute();
            $option= $stmt->get_result();
            $oi= $op= [];
            while($oItem= $option->fetch_assoc()){
                array_push($oi,["id"=>$oItem["id"], "name"=>$oItem["option_name"], "state"=>$oItem["state"], "price"=>$oItem["price"]]);
                array_push($op,$oItem["price"]);
            }
            $optionInfos[$id]= $oi;
            $optionPrices[$id]= $op;
        }
        foreach($data as $dataItem){
            $id= $dataItem["id"];
            $name= e($dataItem["name"]);
            $img= $imgs["{$id}"];
            $img_num= count($img);
            $optionInfo= $optionInfos["{$id}"];
            $option_num= count($optionInfo);
            $optionPrice= $optionPrices["{$id}"];
            echo <<<HTML
            <div class="col-6 col-lg-3">
                <a href="product_set.php?name=title" class="card item d-flex flex-column justify-content-between h-100">
                    <div id="itemCarousel{$id}_1" class="w-100 carousel carousel-dark slide card-img-top" data-bs-ride="carousel" data-bs-interval="false">
                        <div class="carousel-inner h-100">
HTML;
            //商品照輪播1
            $i= 0;
            foreach($img as $imgItem){
                echo "<div class='carousel-item p-1 h-100". (($i==0)?' active':'') ."'>
                        <img src='{$imgItem["path"]}' class='d-block w-100 h-100' alt='{$name}商品照'>
                    </div>";
                $i++;
            }
            echo "</div>";
            //若大於1張則顯示切換鍵
            if($img_num>1){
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
            echo "</div>
                    <div class='card-body d-flex flex-column justify-content-between'>
                        <div>
                            <h4 class='card-title fw-bold'>$name</h4>";
            //商品價格呈現
            if(min($optionPrice)==max($optionPrice)){
                echo "<p>NT $". min($optionPrice) ."</p>";
            }else{
                echo "<p>NT $". min($optionPrice).' - $'.max($optionPrice) ."</p>";
            }
            echo <<<HTML
                        </div>
                        <div class="card-text">
                            <div class="d-flex justify-content-between align-items-stretch">
                                <button class="btn btn-primary cart" data-bs-toggle="modal" data-bs-target="#itemCart{$id}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart2" viewBox="0 0 16 16">
                                    <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0"/>
                                    </svg>
                                </button>
                                <div class="heart" data-action="save">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="#bababa" class="bi bi-heart-fill h-100" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                                    </svg>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </a>
                <!-- 加入購物車視窗 -->
                <div class="modal fade popItem" id="itemCart{$id}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            <div class="row w-100 gx-0 p-3">
                                
                                <div class="col-12 col-lg-5">
                                    <div id="itemCarousel{$id}_2" class="w-100 h-100 carousel carousel-dark slide card-img-top" data-bs-ride="carousel" data-bs-interval="false">
                                        <div class="carousel-inner h-100">
HTML;
            //商品照輪播2
            $i= 0;
            $img_opt= [];
            foreach($img as $imgItem){
                echo "<div class='carousel-item h-100 w-100 text-center". (($i==0)?' active':'') ."'>
                        <img src='{$imgItem["path"]}' class='d-block h-100 m-auto' alt='{$name}商品照'>
                    </div>";
                array_push($img_opt,$imgItem["product_option_id"]);
                $i++;
            }
            //若商品選項小於圖片數量則顯示切換鍵                            
            if($option_num<$img_num){
                echo <<<HTML
                        <button class="carousel-control-prev" type="button" data-bs-target="#itemCarousel{$id}_2" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#itemCarousel{$id}_2" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
HTML;
            }
            echo <<<HTML
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-7 d-flex flex-column justify-content-between">
                                    <h3 class="modal-title fw-bold my-1">$name</h3>
                                    <div class="itemChange my-1" data-action="itemChange">
HTML;
            //商品選項切換鍵
            $i= $img= 0;
            foreach($optionInfo as $o){
                $s= array_search($o["id"],$img_opt);
                if($s!==false){
                    $img= $s;
                }
                //只顯示上架中/缺貨商品
                if($o["state"]=="上架中"){
                    echo "<button type='button' data-bs-target='#itemCarousel{$id}_2' data-bs-slide-to='{$img}' class='btn py-0 px-1 mx-1". (($i==0)?" active' aria-current='true":'') ."' aria-label='Slide".($img+1)."' data-id='{$o["id"]}'>{$o["name"]}</button>";
                    $i++;
                }else if($o["state"]=="缺貨下架"){
                    echo "<button type='button' class='btn py-0 px-1 mx-1' disabled>{$o["name"]}</button>";
                }
            }
            echo "</div>
                    <div class='d-flex justify-content-between align-items-center my-lg-3'>";
            //商品選項價格
            $i= 0;
            foreach($optionInfo as $o){
                echo "<p class='fs-5 price".(($i!=0)?' hide':'')."' data-id='{$o["id"]}' '>NT \${$o["price"]}</p>";
                $i++;
            }
            echo <<<HTML
                                        <p>
                                            <button class="btn align-middle fs-5" data-action="minus">-</button>
                                            <span class="align-middle fs-5 quantity">1</span>
                                            <button class="btn align-middle fs-5" data-action="plus">+</button>
                                        </p>
                                    </div>
                                    <div class="text-center">
HTML;
            echo "<a href='login.php' class='btn btn-primary". ((isset($_SESSION["state"]) && !empty($_SESSION["state"]) && $_SESSION["state"]==true)?' member':'') ."' data-action='addCart'>";
            echo <<<HTML
                                            <span class="hide cartAnimation">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#ebe1d6" class="bi bi-text-right" viewBox="0 0 16 12">
                                                <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-4-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m4-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-4-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"/>
                                                </svg>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart2" viewBox="0 0 16 16">
                                                <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0"/>
                                                </svg>
                                            </span>
                                            <span>加入購物車</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
HTML;
        }
    }

?>