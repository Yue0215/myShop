<?php session_start();
    if(isset($_SESSION['like'])){          
        $save_item=$_SESSION['like'];
    }else{
        $_SESSION['like']=[];
        $save_item=[];
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="bootstrap_self/bootstrap.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <title>商品類別頁</title>
</head>

<body>
    <?php
        // if(isset($_COOKIE['select'])){
        //     $select="{$_COOKIE['select']}";
        //     $SQL=($select=="所有商品"?"":"WHERE class LIKE '%$select%'");
        //     setcookie("select","",time()-60,"/web","127.0.0.1"); 
        // }else if($_GET['search_words']){
        //     $select="搜尋商品";
        //     $SQL="WHERE name LIKE \"%{$_GET['search_words']}%\"";
        // }else{
        //     $select="所有商品";
        //     $SQL="";
        // }
        $key=(isset($_GET['search_words']))?"{$_GET['search_words']}":NULL;
        $class=(isset($_GET['class']))?"{$_GET['class']}":NULL;
        if($key){
            $select="搜尋商品";
            $SQL="WHERE name LIKE \"%{$_GET['search_words']}%\"";
        }else if($class){
            $select="$class";
            if($select=="所有商品"){
                $SQL="";
            }else if($select=="熱銷商品"){
                $SQL="ORDER BY sold_max DESC";
            }else{
                $SQL="WHERE class LIKE '%$select%'";
            }
        }else{
            $select="所有商品";
            $SQL="";
        }
    ?>
    <!--導覽列-->
    <?php 
        $x=0;
        include("share/toTop.php");
        include("share/header.php");
    ?>
    <!--麵包屑-->
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="pad p-md-5 p-4 primaryText">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none primaryText">首頁</a></li>
            <li class="breadcrumb-item" aria-current="page">類別商品</li>
        </ol>
    </nav>
    <!--小畫面版-->
    <div class="position-absolute">
        <!--頁面伸縮按鈕-->
        <div class="position-fixed" style="z-index: 1081;">
            <div class="position-absolute start-0 typeArrow navNoShow">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="36" fill="currentColor" class="bi bi-arrow-right position-absolute rounded-2" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
                </svg>
            </div>
            <!-- 清單(側邊欄) -->
            <div class="accordion  d-none type" id="accordionS" style="overflow-y: auto;">
                <div class="accordion-item accordion-item-line">
                    <a href="product_set.php?class=所有商品" class="text-decoration-none primaryText">
                        所有商品
                    </a>
                </div>
                <div class="accordion-item accordion-item-line">
                    <a href="product_set.php?class=烘焙用粉" class="text-decoration-none primaryText">
                        烘焙用粉
                    </a>
                </div>
                <div class="accordion-item accordion-item-line">
                    <a href="product_set.php?class=乳製品" class="text-decoration-none primaryText">
                        乳製品
                    </a>
                </div>
                <div class="accordion-item accordion-item-line">
                    <a href="product_set.php?class=巧克力" class="text-decoration-none primaryText">
                        巧克力
                    </a>
                </div>
                <div class="accordion-item accordion-item-line">
                    <a href="product_set.php?class=各式糖類" class="text-decoration-none primaryText">
                        各式糖類
                    </a>
                </div>
                <div class="accordion-item accordion-item-line">
                    <a href="product_set.php?class=冷藏區" class="text-decoration-none primaryText">
                        冷藏區
                    </a>
                </div>
                <div class="accordion-item accordion-item-line">
                    <a href="product_set.php?class=烘焙用具" class="text-decoration-none primaryText">
                        烘焙用具
                    </a>
                </div>
                <div class="accordion-item accordion-item-line">
                    <a href="product_set.php?class=包裝材料" class="text-decoration-none primaryText">
                        包裝材料
                    </a>
                </div>
                
                
            </div>
        </div>
    </div>
    <!--分類選項-->
    <div class="h3 text-center item-title">
        <a class="text-decoration-none d-block d-lg-none primaryText fw-bold" href="#">•┈┈┈┈┈┈ ꕤ <?php echo $select; ?> ꕤ┈┈┈┈┈┈•</a>   
    </div>
    <div class="container">
        <div class="row">
            <!--大畫面版-->
            <div class="col-3">
                <div class="accordion d-none d-lg-block m-2 mx-lg-0" id="accordion">
                    <div class="accordion-item accordion-item-line my-2 d-flex align-items-center">
                        <a href="product_set.php?class=所有商品" class="text-decoration-none ps-2" style="font-size: 20px;color:#543c26;">
                            所有商品
                        </a>
                    </div>
                    <div class="accordion-item accordion-item-line my-3  d-flex align-items-center">
                        <a href="product_set.php?class=烘焙用粉" class="text-decoration-none ps-2" style="font-size: 20px;color:#543c26;">
                            烘焙用粉
                        </a>
                    </div>
                    <div class="accordion-item accordion-item-line my-3  d-flex align-items-center">
                        <a href="product_set.php?class=乳製品" class="text-decoration-none ps-2" style="font-size: 20px;color:#543c26;">
                            乳製品
                        </a>
                    </div>
                    <div class="accordion-item accordion-item-line my-3  d-flex align-items-center">
                        <a href="product_set.php?class=巧克力" class="text-decoration-none ps-2" style="font-size: 20px;color:#543c26;">
                            巧克力
                        </a>
                    </div>
                    <div class="accordion-item accordion-item-line my-3  d-flex align-items-center">
                        <a href="product_set.php?class=各式糖類" class="text-decoration-none ps-2" style="font-size: 20px;color:#543c26;">
                            各式糖類
                        </a>
                    </div>
                    <div class="accordion-item accordion-item-line my-3  d-flex align-items-center">
                        <a href="product_set.php?class=冷藏區" class="text-decoration-none ps-2" style="font-size: 20px;color:#543c26;">
                            冷藏區
                        </a>
                    </div>
                    <div class="accordion-item accordion-item-line my-3  d-flex align-items-center">
                        <a href="product_set.php?class=烘焙用具" class="text-decoration-none ps-2" style="font-size: 20px;color:#543c26;">
                            烘焙用具
                        </a>
                    </div>
                    <div class="accordion-item accordion-item-line my-3  d-flex align-items-center">
                        <a href="product_set.php?class=包裝材料" class="text-decoration-none ps-2" style="font-size: 20px;color:#543c26;">
                            包裝材料
                        </a>
                    </div>
                </div>
            </div>
            <!--商品清單-->
            <div class="col-12 col-lg-9">
                <div class="itemSet">
                    <div class="h3 text-center position-relative item-title d-none d-lg-block fw-bold">•┈┈┈┈┈┈ ꕤ <?php echo $select; ?> ꕤ┈┈┈┈┈┈•</div>
                    <!--篩選-->
                    <div class="accordion accordion-flush position-relative m-2 coverNoShow navNoShow text-center" id="select" style="max-width:max-content;">
                        <div class="accordion-item">
                            <!-- <h2 class="accordion-header" id="selecttitle"> -->
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#selectcontent" aria-expanded="false" aria-controls="selectcontent">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-sliders" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                        <path fill-rule="evenodd" d="M11.5 2a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M9.05 3a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0V3zM4.5 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M2.05 8a2.5 2.5 0 0 1 4.9 0H16v1H6.95a2.5 2.5 0 0 1-4.9 0H0V8zm9.45 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3m-2.45 1a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0v-1z"/>
                                    </svg>
                                </button>
                            <!-- </h2> -->
                            <div id="selectcontent" class="accordion-collapse collapse" data-bs-parent="#select">
                                <div class="accordion-body">
                                    <!-- <div style="width:100px;height:100px;background-color: #543c26;"></div> -->
                                    <ul class="list-group list-group-flush list-unstyled" id="selectdetail"> 
                                        <li class="list-group-item primaryText">
                                            <div class="w-100 accordion-button h5" role="button" data-bs-toggle="collapse" data-bs-target="#detailOne" aria-expanded="false">依價格</div>
                                            <div id="detailOne" class="accordion-collapse collapse" data-bs-parent="#selectdetail">
                                                <div class="accordion-body">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="price" id="price_htl">
                                                        <label class="form-check-label" for="price_htl">
                                                          從高到低
                                                        </label>
                                                      </div>
                                                      <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="price" id="price_lth">
                                                        <label class="form-check-label" for="price_lth">
                                                          從低到高
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item primaryText">
                                            <div class="w-100 accordion-button h5" role="button" data-bs-toggle="collapse" data-bs-target="#detailTwo" aria-expanded="false">依產地</div>
                                            <div id="detailTwo" class="accordion-collapse collapse" data-bs-parent="#selectdetail">
                                                <div class="accordion-body">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="place" id="placeT">
                                                        <label class="form-check-label" for="placeT">
                                                          台灣
                                                        </label>
                                                      </div>
                                                      <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="place" id="placeJ">
                                                        <label class="form-check-label" for="placeJ">
                                                          日本
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="place" id="placeF">
                                                        <label class="form-check-label" for="placeF">
                                                          法國
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="place" id="placeC">
                                                        <label class="form-check-label" for="placeC">
                                                          中國
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="place" id="placeO">
                                                        <label class="form-check-label" for="placeO">
                                                          其他
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        
                                    </ul> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--商品-->
                    <div class="container">
                        <div class="row row-cols-2 row-cols-lg-4 g-2">
                            <?php
                                $link = mysqli_connect('localhost', 'root', 'root123456', 'group_23', '3306');
                                mysqli_query($link, 'SET CHARACTER SET utf8');
                                mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
                                $table = mysqli_query($link, "SELECT * FROM goods_item $SQL;");
                                echo (mysqli_num_rows($table)==0?"<div class=\"w-100 text-center primaryText h3\">好像沒有相關商品...🥲<br>要不要試試其他關鍵字呢?</div>":'');
                                if ($table) {
                                    $x=0;
                                    while ($row = mysqli_fetch_assoc($table)) {
                                        //商品
                                        echo "<div class=\"col unit_item\">
                                                <div class=\"border border-2 rounded-2 h-100 item d-flex flex-column justify-content-between\" style=\"color:black\">";
                                        //若商品存在多張展示圖則用手動幻燈片展示
                                        if (count(explode(',', $row['img'])) > 1) {
                                            $imgs = explode(",", $row["img"]);
                                            echo "<a href=\"product_detail.php?item={$row['name']}\" class=\"text-decoration-none\">
                                            <div id=\"carousel$x\" class=\"carousel slide carousel-dark  card-img-top\" data-bs-touch=\"false\" data-bs-interval=\"false\">
                                                <div class=\"carousel-inner\">";
                                            //將資料庫中第一張圖設為首圖
                                                $z = 1;
                                            foreach (array_values($imgs) as $y) {
                                                echo "<div class=\"carousel-item" . ($z == 1 ? " active" : "") . "\">
                                                        <img src=\"$y\" class=\"d-block w-100\" alt=\"商品圖\">
                                                    </div>";
                                                if ($z == 1) {
                                                    $z = NULL;
                                                }

                                            }
                                            //切換圖片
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
                                            echo "<a href=\"product_detail.php?item={$row["name"]}\" class=\"text-decoration-none\">
                                                    <img src=\"{$row["img"]}\" class=\"card-img-top\" alt=\"商品圖\">
                                                </a>";
                                                
                                        }
                                        echo "<div class=\"card-body\">
                                                <h5 class=\"card-title fw-bold itemName\">{$row["name"]}</h5>";
                                        //存在多商品選項(價格)
                                        $item_options= (isset($row["options"]) && $row["options"]!=NULL)?explode(',',$row["options"]):NULL;
                                        if($item_options!=NULL){
                                                $price=explode(",",$row["price"]);
                                                foreach($price as &$y) {
                                                    $y=(int)$y;
                                                    unset($y);
                                                };
                                                $lprice=min($price);
                                                $hprice=max($price);
                                                echo "<p class=\"card-text pb-2\">NT\$$lprice".((isset($hprice) && $hprice!=$lprice)?" - $hprice":'')."</p>";
                                        }else{
                                            echo "<p class=\"card-text pb-2\">NT\${$row["price"]}</p>";
                                        }
                                        echo "<div class=\"btnSet d-flex justify-content-between\">
                                                <button href=\"#\" class=\"btn btn-primary cartBtn\" data-bs-toggle=\"modal\" data-bs-target=\"#modal$x\">加入購物車</button>
                                                    <div class=\"modal fade modalInfo\" id=\"modal$x\" tabindex=\"-1\" aria-hidden=\"true\" style=\"z-index: 1090;max-height:100vh;\">
                                                        <div class=\"modal-dialog modal-dialog-centered mx-auto\" style=\"max-height:100vh;\">
                                                            <div class=\"modal-content bootstrap position-relative p-2\">
                                                                <div class=\"container open\">
                                                                    <button type=\"button\" class=\"btn-close position-absolute top-0 end-0\" data-bs-dismiss=\"modal\"></button>
                                                                    <div class=\"row gx-3 pt-3 pe-2 border-2 mx-auto\">
                                                                        <div class=\" col-12 col-lg-4 py-lg-2 position-relative p-1  text-center\">";
                                        //彈出視窗
                                        $x += 1; 
                                        if (count(explode(',', $row['img'])) > 1) {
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
                                            echo "<img src=\"{$row["img"]}\" alt=\"商品圖片\" class=\"img-fluid border border-2 rounded-2\">";
                                        }
                                        echo "<a href=\"item.php?type=like&like={$row['name']}\" class=\"align-middle heart d-lg-none position-absolute pt-1\" style=\"right:-10px;bottom:-8px;\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"40\" height=\"40\" fill=\"".(in_array($row['name'],$save_item)?"#d22":"#ccc")."\" class=\"bi bi-heart-fill\" viewBox=\"0,0,16,16\" preserveAspectRatio=\"xMidYMid meet\">
                                                <path fill-rule=\"evenodd\" d=\"M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314\" />
                                                </svg>
                                            </a>
                                        </div> 
                                        <div class=\"col-12 col-lg-8 mt-lg-3 pt-2 mb-lg-2 itemInfo".(($row['class']=='冷藏區')?" cold":"")."\">
                                            <h5 class=\"fw-bold ms-2 itemName\">{$row["name"]}</h5>
                                            <p class=\"mt-lg-1\">
                                                <div class=\"d-flex justify-content-start px-2\">";
                                        
                                        $option=(isset($row["options"])&&count(explode(",",$row["options"]))>1)?explode(",",$row["options"]):NULL;
                                        if ($option!=NULL) {
                                            echo "<nav>
                                                <div class=\"nav nav-tabs border-0\" id=\"nav-tab$x\" role=\"tablist\">";
                                            $count=1;
                                            foreach($option as $y) {
                                                echo "<button type=\"button\" class=\"nav-link itemType px-2 me-2 itemOpt ".($count==1?"active":"")."\" data-bs-toggle=\"tab\" data-bs-target=\"#item$count\" type=\"button\" role=\"tab\" aria-selected=\"".($count==1?"true":"false")."\">$y</button>";
                                                $count++;
                                            };
                                            echo "</div>
                                            </nav>
                                            <div class=\"d-flex justify-content-between my-3\">
                                                <div class=\"tab-content d-flex justify-content-start flex-wrap px-2\">";
                                            $count=1;
                                            foreach(explode(',',$row['price']) as $y){
                                                echo "<div class=\"me-2 mb-1 tab-pane fade itemPrice ".($count==1?"show active":"")."\" id=\"item$count\" role=\"tabpanel\" aria-labelledby=\"nav-home-tab\">$y</div>";
                                                $count++;
                                            }
                                            echo "</div>
                                                    <div class=\"d-lg-flex justify-content-between px-2\" role=\"group\">
                                                        <button type=\"button\" class=\"btn btn-primary me-3 minus\">-</button>
                                                        <span class=\"my-auto\">1</span>
                                                        <button type=\"button\" class=\"btn btn-primary ms-3 mx-lg-3 plus\">+</button>
                                                    </div>
                                                </div>
                                            </div>";
                                        }else{
                                            echo"
                                                <div class=\"w-100 d-flex justify-content-between align-items-top mt-lg-5 my-2 mb-lg-4\">
                                                    <div class=\"card-text ms-2 my-lg-auto itemPrice active\">{$row['price']}</div>                                
                                                    <div class=\"d-lg-flex justify-content-between px-2\" role=\"group\">
                                                        <button type=\"button\" class=\"btn btn-primary me-3 minus\">-</button>
                                                        <span class=\"my-auto\">1</span>
                                                        <button type=\"button\" class=\"btn btn-primary ms-3 mx-lg-3 plus\">+</button>
                                                    </div>
                                                </div>
                                            </div>";
                                        }
                                        
                                        
                                        echo "</p>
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
                    <a href=\"item.php?type=like&like={$row["name"]}\" class=\"align-middle heart\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"32\" height=\"32\" fill=\"".(in_array($row['name'],$save_item)?"#d22":"#ccc")."\" class=\"bi bi-heart-fill\" viewBox=\"0,0,16,16\" preserveAspectRatio=\"xMidYMid meet\">
                        <path fill-rule=\"evenodd\" d=\"M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314\" />
                        </svg>
                        <span style=\"display:none;\">{$row['name']}</span>
                    </a>
                    </div>
                    </div>
                    </div>
                    </div>";
                                    }
                                }
                                mysqli_close($link);
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--頁尾-->
    <?php include("share/footer.php"); ?>
    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
</body>