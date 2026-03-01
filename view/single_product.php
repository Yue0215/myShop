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
        $info= ($product->getItemsByIds(['name','deliver','origin','manufacturer','description'], [$pid]))[0];
        if(empty($info)) die();
        echo "<nav aria-label='breadcrumb'>
                <ol class='breadcrumb mx-2'>
                    <li class='breadcrumb-item'><a href='".BASE_URL."index'>Home</a></li>
                    <li class='breadcrumb-item'><a href='".BASE_URL."products'>Products</a></li>
                    <li class='breadcrumb-item active' aria-current='page'>{$info['name']}</li>
                </ol>
            </nav>";
        
    ?>
</header>
<!--商品細項-->
<div class="container">
    <div class="row">
        <div class="col-12 itemInfo">
                <!--圖片+介紹-->
                <div class="row g-0 justify-content-center">
                    <div class="col-12 col-lg-5">
                        <div id="itemCarousel<?=$pid?>_2" class="w-100 h-100 carousel carousel-dark slide" data-bs-ride="carousel" data-bs-interval="false">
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
                        //若商品選項小於圖片數量則顯示切換鍵                            
                        if($optNum<$imgNum){
                            echo <<<HTML
                                                            <button class="carousel-control-prev" type="button" data-bs-target="#itemCarousel{$pid}_2" data-bs-slide="prev" data-action="stopDefault">
                                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                                <span class="visually-hidden">Previous</span>
                                                            </button>
                                                            <button class="carousel-control-next" type="button" data-bs-target="#itemCarousel{$pid}_2" data-bs-slide="next" data-action="stopDefault">
                                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                                <span class="visually-hidden">Next</span>
                                                            </button>
            HTML;
                        }
                        echo <<<HTML
                                                        </div>
                                                    </div>
                                                    <div>

                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-7 ps-lg-3 d-flex flex-column justify-content-center">
                                                    <h3 class="modal-title fw-bold my-1">{$info['name']}</h3>
                                                    <div class="itemOption gridContaner my-1">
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
                                echo "<button type='button' data-bs-target='#itemCarousel{$pid}_2' data-bs-slide-to='{$img}' class='btn py-0 px-1 mx-1 fs-5 gridItem". ($optNum>1?'':' hide') . ($isFirst?" active' aria-current='true":'') ."' aria-label='Slide".($img+1)."' data-id='{$o['id']}' data-action='itemChange'>{$o['option_name']}</button>";
                                $isFirst= false;
                            }else if($o['state']==='缺貨下架'){
                                echo "<button type='button' class='btn py-0 px-1 mx-1 fs-5 gridItem' data-action='itemChange' disabled>{$o['option_name']}</button>";
                            }
                        }
                        echo "</div>
                                <div class='d-flex justify-content-between align-items-center my-lg-3 priceAndQuantity'>";
                        //商品選項價格
                        $isFirst= true;
                        foreach($optionInfo as $o){
                            echo "<data class='fs-5 price".((!$isFirst)?' hide':'')."' value='{$o['price']}' data-id='{$o['id']}' data-max='{$o['stock']}'>TWD {$o['price']}</data>";
                            $isFirst= false;
                        }
                        echo <<<HTML
                                                    <div class="itemQuantity">
                                                        <button class="btn btn-primary align-middle fs-5 py-0" data-action="minus">-</button>
                                                        <input type="text" class="align-middle fs-5 quantity text-center border-0" size="1" value="1">
                                                        <button class="btn btn-primary align-middle fs-5 py-0" data-action="plus">+</button>
                                                    </div>
                                                </div>
                                                    <div class="card-text d-flex justify-content-between">
            HTML;
                        echo "<button type='button' class='btn btn-primary py-1 px-2 flex-grow-1". ((Session::get('state')===true)?' member':'') ."' data-action=''>";
                        echo <<<HTML
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#f94" class="bi bi-bag-fill me-1" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                    <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z"/>
                                </svg>
                                <span>直接購買</span>
                            </button>
HTML;
                        echo "<button type='button' class='btn btn-primary py-1 px-2 flex-grow-1 mx-2". ((Session::get('state')===true)?' member':'') ."' data-action='addCart'>";
                        echo <<<HTML
                                    <span class="hide cartAnimation">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#ebe1d6" class="bi bi-text-right" viewBox="0 0 16 12">
                                        <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-4-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m4-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-4-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"/>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart2" viewBox="0 0 16 16">
                                        <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0"/>
                                        </svg>
                                    </span>
                                    <span class="cartText">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart me-1" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                                        </svg>
                                        加入購物車
                                    </span>
                                </button>
                                <button type="button" class="btn btn-primary text-nowrap heart{$state} py-1 px-2 flex-grow-1" data-action="saveItem">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="{$color}" class="bi bi-heart-fill h-100" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                                    </svg>
                                    <span class="">收藏商品</span>
                                </button>
HTML;

                    ?>


                        
                    </div>
                </div>
                    <div class="col-lg-6 mt-1 mb-5">
                        <div class="card-body itemInfo">
                            <h3 class="card-title text-start mb-4 fw-bolder itemName"><?php echo isset($item_name)?"$item_name":"Something WrongT^T" ?></h3>
                            <!--商品選項-->
                            <?php
                                if($item_options!=NULL){
                                    echo "<nav>
                                            <div class=\"nav nav-tabs border-0\" id=\"nav-tab\" role=\"tablist\">";
                                    $count=1;
                                    foreach($item_options as $y) {
                                        echo "<button class=\"nav-link itemType me-2 mb-1 itemOpt ".($count==1?"active":"")."\" data-bs-toggle=\"tab\" data-bs-target=\"#item$count\" type=\"button\" role=\"tab\" aria-selected=\"".($count==1?"true":"false")."\">$y</button>";
                                        $count++;
                                    };
                                    echo "</div>
                                        </nav>
                                        <div class=\"d-flex justify-content-between my-3\">
                                            <div class=\"tab-content d-flex justify-content-start flex-wrap px-2\">";
                                    $count=1;
                                    foreach($item_price as $y){
                                        echo "NT $<div class=\"me-2 mb-1 tab-pane fade itemPrice ".($count==1?"show active":"")."\" id=\"item$count\" role=\"tabpanel\" aria-labelledby=\"nav-home-tab\">$y</div>";
                                        $count++;
                                    }
                                    echo "</div>
                                        <div class=\"d-flex justify-content-between\" role=\"group\">
                                        <button type=\"button\" class=\"btn btn-primary me-3 minus\">-</button>
                                        <span class=\"my-auto\">1</span>
                                        <button type=\"button\" class=\"btn btn-primary mx-3 plus\">+</button>
                                    </div>
                                </div>";
                                }else{
                                    echo "<div class=\"d-flex justify-content-between my-3\">
                                            <div class=\"card-text my-auto h5 itemPrice\">NT \${$item_price[0]}</div>
                                            <div class=\"d-flex justify-content-between\" role=\"group\">
                                                <button type=\"button\" class=\"btn btn-primary me-3 minus\">-</button>
                                                <span class=\"my-auto\">1</span>
                                                <button type=\"button\" class=\"btn btn-primary mx-3 plus\">+</button>
                                            </div>
                                        </div>";
                                }
                                
                            ?>
                            <!--操作選項-->
                            <div class="d-flex justify-content-around my-2 mx-auto itemRWD">
                                <div class="w-100 d-flex justify-content-end">
                                    <a class="btn btn-primary me-3 mb-2 p-2 d-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#f94" class="bi bi-bag-fill me-1" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z"/>
                                        </svg>
                                        直接購買
                                    </a>
                                    <button type="button" class="btn btn-primary me-3 mb-2 p-2 d-flex align-items-center joinCart">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart me-1" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                                        </svg>
                                        加入購物車
                                    </button>
                                    <button type="button" class="btn btn-primary me-lg-3 mb-2 p-2 d-none d-md-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ccc" class="bi bi-heart-fill me-1" viewBox="0,0,16,16" preserveAspectRatio="xMidYMid meet">
                                            <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                                        </svg>
                                        收藏商品
                                    </button>
                                </div>
                            </div> 
                            
                            
                        </div>
                    </div>
                </div>
                <!--細項說明-->
                <!-- <div class="row justify-content-center mb-3 mt-lg-4">
                    <div class="accordion col-lg-10 border rounded-2 px-0 my-2" id="itemIntro">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link primaryText active" data-bs-toggle="tab" data-bs-target="#itemIntro1" type="button" role="tab">商品介紹</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#itemIntro2" type="button" role="tab">運送資訊</button>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane show active" id="itemIntro1" role="tabpanel">
                                <div class="card-body mx-2">
                                    <h5 class="card-title fw-bold"><?php echo isset($item_name)?"$item_name":"Something WrongT^T" ?></h5>
                                    <p class="card-text">
                                    <ul class="text-start list-unstyled">
                                        <?php
                                        echo (isset($item_spec) && !empty($item_spec))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                                                <div class=\"col-3\">淨重</div>
                                                                <div class=\"col-9\">$item_spec</div>
                                                            </li>":"";
                                        echo (isset($item_place) && !empty($item_place))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                                                <div class=\"col-3\">產地</div>
                                                                <div class=\"col-9\">$item_place</div>
                                                            </li>":"";
                                        echo (isset($item_manufacture) && !empty($item_manufacture))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                                                <div class=\"col-3\">製造商</div>
                                                                <div class=\"col-9\">$item_manufacture</div>
                                                            </li>":"";
                                        echo (isset($item_ingredient) && !empty($item_ingredient))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                                                <div class=\"col-3\">成分</div>
                                                                <div class=\"col-9\">$item_ingredient</div>
                                                            </li>":"";
                                        echo (isset($item_conserve_time) && !empty($item_conserve_time))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                                                <div class=\"col-3\">保存期限</div>
                                                                <div class=\"col-9\">$item_conserve_time</div>
                                                            </li>":"";
                                        echo (isset($item_conserve_way) && !empty($item_conserve_way))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                                                <div class=\"col-3\">保存方式</div>
                                                                <div class=\"col-9\">$item_conserve_way</div>
                                                            </li>":"";
                                        echo (isset($item_deliver) && !empty($item_deliver))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                                                <div class=\"col-3\">運送方式</div>
                                                                <div class=\"col-9\">".($item_deliver==0?'常溫運送':'冷藏運送')."</div>
                                                            </li>":"";
                                        echo (isset($item_feature) && !empty($item_feature))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                                                <div class=\"col-3\">產品特色</div>
                                                                <div class=\"col-9\">$item_feature</div>
                                                            </li>":"";
                                        echo (isset($item_apply) && !empty($item_apply))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                                                <div class=\"col-3\">產品用途</div>
                                                                <div class=\"col-9\">$item_apply</div>
                                                            </li>":"";
                                        echo (isset($item_warning) && !empty($item_warning))?"<li class=\"row w-auto my-3 justify-content-center\">
                                                                <div class=\"col-3\">注意事項</div>
                                                                <div class=\"col-9\">$item_warning</div>
                                                            </li>":"";
                                        ?>
                                    </ul>
                                    </p>
                                </div>
                            </div>
                            <div class="tab-pane" id="itemIntro2" role="tabpanel">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">運費說明</h5>
                                    <p class="card-text">
                                        <table class="w-100 transInfo">
                                            <tr>
                                                <th>配送方式</th>
                                                <th>運費計算(單次/元)</th>
                                                <th>免運門檻</th>
                                            </tr>
                                            <tr>
                                                <td>超商常溫</td>
                                                <td>運費$120元</td>
                                                <td rowspan="2" style="border-left: 2px solid #543c26;">滿$1500元免運費</td>
                                            </tr>
                                            <tr>
                                                <td>宅配常溫</td>
                                                <td>運費$180元</td>
                                            </tr>
                                            <tr>
                                                <td>超商冷藏</td>
                                                <td>運費$290元</td>
                                                <td rowspan="2" style="border-left: 2px solid #543c26;">滿$2000元免運費</td>
                                            </tr>
                                            
                                            <tr>
                                                <td>宅配冷藏</td>
                                                <td>運費$400元</td>
                                            </tr>
                                            <tr>
                                                <td>自取</td>
                                                <td>不須運費</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-start ps-2 pe-2"><strong>免運排除條件</strong><br>為了維持出貨品質，部份大材積商品將調整成整箱購，不再單售，造成您的不便，敬請見諒，快樂羊食品感謝您的支持與愛護。<br>
                                                    ※大材積商品、玻璃品因物流運送限制，故不在此免運門檻優惠中。<br>
                                                    ※外島及特定地區(參考特定出貨地區表)不在此優惠條件，需加收費用將由客服人員聯繫後額外收取。<br>
                                                    ※常溫單筆訂單西部限40公斤、東部限20公斤以內，超過需加收費用將由客服人員聯繫後額外收取。<br>
                                                    ※若商品溫層不同，運費無法合併計算。<br>
                                                    ※冷藏冷凍單筆訂單限20公斤以內，超過需加收費用將由客服人員聯繫後額外收取。
                                                </td>
                                            </tr>
                                        </table>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div> -->
            </div>
        </div>
        <!--相關商品-->
        <!-- <div class="itemSet">
            <div class="h3 text-center item-title"><a class="text-decoration-none primaryText" href="#">相關商品</a></div>
            <div class="container">
                <div class="row row-cols-2 row-cols-lg-4 g-2">
                    <?php
                        if(isset($item_name)){
                            //將品名拆分作為搜尋關鍵字
                            $name_split=mb_str_split("$item_name");
                            $word="";
                            foreach($name_split as $y) {
                                $word.= (($y==" ") or ($y==")") or ($y=="("))?"":"OR '%$y%' ";
                            }
                            if($table = mysqli_query($link, "SELECT * FROM goods_item WHERE name LIKE". substr($word,3).";")){
                                while ($row = mysqli_fetch_assoc($table)) {
                                    echo "<div class=\"col\">
                                        <div class=\"border border-2 rounded-2 h-100 item d-flex flex-column justify-content-between\" style=\"color:black\">";
                                    if ($row["mulimg"] == True) {
                                        $imgs = explode(",", $row["img"]);
                                        echo "<a href=\"product_detail.php?item={$row['name']}\" class=\"text-decoration-none\">
                                        <div id=\"carousel$x\" class=\"carousel slide carousel-dark  card-img-top\" data-bs-touch=\"false\" data-bs-interval=\"false\">
                                            <div class=\"carousel-inner\">";
                                            $z = 1;
                                        foreach (array_values($imgs) as $y) {
                                            echo "<div class=\"carousel-item" . ($z == 1 ? " active" : "") . "\">
                                                    <img src=\"$y\" class=\"d-block w-100\" alt=\"商品圖\">
                                                </div>";
                                            if ($z == 1) {
                                                $z = NULL;
                                            }

                                        }
                                        echo "</div>
                                        <button class=\"carousel-control-prev\" type=\"button\" data-bs-target=\"#carousel$x\" data-bs-slide=\"prev\">
                                            <span class=\"carousel-control-prev-icon\" aria-hidden=\"true\"></span>
                                            <span class=\"visually-hidden\">Previous</span>
                                        </button>
                                        <button class=\"carousel-control-next\" type=\"button\" data-bs-target=\"#carousel$x\" data-bs-slide=\"next\">
                                            <span class=\"carousel-control-next-icon\" aria-hidden=\"true\"></span>
                                            <span class=\"visually-hidden\">Next</span>
                                        </button>
                                    </div>
                                </a>";
                                    } else {
                                        echo "<a href=\"product_detail.php?item={$row['name']}\" class=\"text-decoration-none\">
                                                <img src=\"{$row["img"]}\" class=\"card-img-top\" alt=\"商品圖\">
                                            </a>";
                                            
                                    }
                                    echo "<div class=\"card-body\">
                                            <h5 class=\"card-title fw-bold\">{$row["name"]}</h5>";
                                    if($row["muloption"] == True){
                                            $price=explode(",",$row["price"]);
                                            foreach($price as &$y) {
                                                $y=(int)$y;
                                                unset($y);
                                            };
                                            $lprice=min($price);
                                            $hprice=max($price);
                                            echo "<p class=\"card-text text-start pb-2\">NT\$$lprice".((isset($hprice) && $hprice!=$lprice)?" - $hprice":'')."</p>";
                                    }else{
                                        echo "<p class=\"card-text text-start pb-2\">NT\${$row["price"]}</p>";
                                    }
                                    echo "<div class=\"btnSet d-flex justify-content-between\">
                                            <button href=\"#\" class=\"btn btn-primary cartBtn\" data-bs-toggle=\"modal\" data-bs-target=\"#modal$x\">加入購物車</button>
                                                <div class=\"modal fade modalInfo\" id=\"modal$x\" tabindex=\"-1\" aria-hidden=\"true\" style=\"z-index: 1090;\">
                                                    <div class=\"modal-dialog modal-dialog-centered mx-auto\">
                                                        <div class=\"modal-content bootstrap position-relative p-2\">
                                                            <div class=\"container open\">
                                                                <button type=\"button\" class=\"btn-close position-absolute top-0 end-0\" data-bs-dismiss=\"modal\"></button>
                                                                <div class=\"row gx-3 pt-3 pe-2 border-2 mx-auto\">
                                                                    <div class=\" col-12 col-lg-4 py-lg-2 position-relative p-1\">";
                                    $x += 1; 
                                    if ($row["mulimg"] == True) {
                                        $imgs = explode(",", $row["img"]);
                                        
                                        echo "<div id=\"carousel$x\" class=\"carousel slide carousel-dark card-img-top data-bs-touch=\"false\" data-bs-interval=\"false\">    
                                                <div class=\"carousel-inner\">";
                                        $z = 1;
                                        foreach (array_values($imgs) as $y) {
                                            echo "<div class=\"carousel-item " . ($z == 1 ? "active" : "") . "\">
                                                    <img src=\"$y\" class=\"d-block w-100\" alt=\"商品圖片\">
                                                </div>";
                                            if ($z == 1) {
                                                $z = NULL;
                                            }
                                        }
                                        
                                        echo "</div>
                                                <button class=\"carousel-control-prev\" type=\"button\" data-bs-target=\"#carousel$x\" data-bs-slide=\"prev\">
                                                    <span class=\"carousel-control-prev-icon\" aria-hidden=\"true\"></span>
                                                    <span class=\"visually-hidden\">Previous</span>
                                                </button>
                                                <button class=\"carousel-control-next\" type=\"button\" data-bs-target=\"#carousel$x\" data-bs-slide=\"next\">
                                                    <span class=\"carousel-control-next-icon\" aria-hidden=\"true\"></span>
                                                    <span class=\"visually-hidden\">Next</span>
                                                </button>
                                            </div>";
                                        
                                        $x += 1;
                                    } else {
                                        echo "<img src=\"{$row["img"]}\" alt=\"商品圖片\" class=\"img-fluid border border-2 rounded-2 me-5\">";
                                    }
                                    echo "<button href=\"#\" class=\"align-middle heart d-lg-none position-absolute pt-1\" style=\"right:-10px;bottom:-8px;\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"40\" height=\"40\" fill=\"#ccc\" class=\"bi bi-heart-fill\" viewBox=\"0,0,16,16\" preserveAspectRatio=\"xMidYMid meet\">
                                            <path fill-rule=\"evenodd\" d=\"M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314\" />
                                            </svg>
                                        </button>
                                    </div> 
                                    <div class=\"col-12 col-lg-8 mt-lg-3 pt-2 mb-lg-2\">
                                        <h5 class=\"h4 fw-bold ms-2 itemname\">{$row["name"]}</h5>
                                        <p class=\"mt-lg-1\">
                                            <div class=\"d-flex justify-content-start px-2\">";
                                    if ($row["muloption"] == True) {
                                        $option=explode(",",$row["options"]);
                                        foreach(array_values($option) as $y) {
                                            echo "<button type=\"button\" class=\"px-2 me-2\" style=\"font-size: 22px;color: #ebe1d6;border-radius: 10px;background-color: #543c26 !important;padding: 0.5px 0.5em;height: 3rem;width: auto;\">$y</button>";
                                        };
                                    }
                                    echo"</div>
                                            <div class=\"d-flex justify-content-between align-items-top mt-lg-5 mt-2 mb-lg-2\">
                                                <div class=\"card-text mt-2 ms-2 my-lg-auto\">NT {$row['price']}</div>                                
                                                <div class=\"d-lg-flex justify-content-between px-2\" role=\"group\">
                                                    <button type=\"button\" class=\"btn btn-primary me-3\">-</button>
                                                    <span class=\"my-auto\">1</span>
                                                    <button type=\"button\" class=\"btn btn-primary ms-3 mx-lg-3\">+</button>
                                                </div>
                                            </div>
                                        </p>
                                        <div class=\"d-flex justify-content-around my-2 mx-auto itemRWD\">
                                            <div class=\"w-100 d-flex justify-content-end\">
                                                <a href=\"\" class=\"btn btn-primary me-3 mb-2 p-2 d-flex align-items-center\">
                                                    <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"#f94\" class=\"bi bi-bag-fill me-1\" viewBox=\"0 0 16 16\" preserveAspectRatio=\"xMidYMid meet\">
                                                        <path
                                                            d=\"M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z\" />
                                                    </svg>
                                                    直接購買
                                                </a>
                                                <button type=\"button\" class=\"btn btn-primary me-lg-3 mb-2 p-2 d-flex align-items-center joinCart\">
                                                    <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-cart me-1\" viewBox=\"0 0 16 16\" preserveAspectRatio=\"xMidYMid meet\">
                                                        <path
                                                            d=\"M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2\" />
                                                    </svg>
                                                    加入購物車
                                                </button>
                                                <button type=\"button\" class=\"btn btn-primary me-lg-1 mb-2 d-none d-lg-block\">
                                                    <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"#ccc\" class=\"bi bi-heart-fill\" viewBox=\"0,0,16,16\" preserveAspectRatio=\"xMidYMid meet\">
                                                        <path fill-rule=\"evenodd\"
                                                            d=\"M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314\" />
                                                    </svg>
                                                    放入收藏
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class=\"align-middle heart\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"32\" height=\"32\" fill=\"#ccc\" class=\"bi bi-heart-fill\" viewBox=\"0,0,16,16\" preserveAspectRatio=\"xMidYMid meet\">
                    <path fill-rule=\"evenodd\" d=\"M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314\" />
                    </svg>
                </button>
                </div>
                </div>
                </div>
                </div>";
                                }
                            }
                            
                        };
                    ?>
                </div>
                <div class="itemLink text-end p-2">
                    <a href="#" class="btn btn-primary">看更多
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-right-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                            <path d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z"/>
                        </svg>
                    </a>
                </div>
            </div>
            
        </div> -->
    </div>
</div>