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
    <!-- google字體 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+JP:wght@300;400;500;600;700&family=Yusei+Magic&family=Zen+Maru+Gothic:wght@300;400;500;700&family=Zen+Old+Mincho&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="bootstrap_self/bootstrap.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <title>首頁</title>
</head>

<body>
    <?php 
        $x = 0;
        include("share/toTop.php");
        include("share/header.php");
    ?>
    <!--幻燈片-->
    <div id="carousel" class="carousel slide pad pb-5" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php
            $link = mysqli_connect('localhost', 'root', 'root123456', 'group_23', '3306');

            mysqli_query($link, 'SET CHARACTER SET utf8');
            mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
            $nth = 1;
            if ($table = mysqli_query($link, "SELECT * FROM news ORDER BY date DESC limit 3;")) {
                while ($row = mysqli_fetch_assoc($table)) {
                    echo "<div class=\"carousel-item " . ($nth == 1 ? 'active' : ' ') . "\">
                                <img src=\"{$row["img"]}\" class=\"d-block img-fluid w-100 object-fit-cover\" alt=\"幻燈片$nth\" style=\"object-position:top;\">
                            </div> ";
                    echo "$nth";
                    $nth++;
                }
            }
            ?>
        </div>
    </div>
    <!--最新消息-->
    <div class="h2 text-center item-title pad news fw-bold"><a class="text-decoration-none primaryText" href="news.html">•┈┈┈┈┈┈ ꕤ 最新消息 ꕤ ┈┈┈┈┈┈•</a></div>
    <div class="container">
        <div class="row">
            <?php
                if ($table = mysqli_query($link, "SELECT * FROM news ORDER BY date DESC limit 4;")) {
                    while ($row = mysqli_fetch_assoc($table)) {
                        echo "<div class=\"col-12 col-lg-6 d-flex align-items-stretch mb-4\">
                                    <a href=\"news_detail.php?name={$row["title"]}\" class=\"card d-inline-block mb-3 h-100 w-100 item text-decoration-none\" style=\"color:black\">
                                        <div class=\"row h-100\">
                                            <div class=\"col-4 h-100\">
                                                <img src=\"{$row["img"]}\" alt=\"最新消息\" class=\"img-fluid w-100 h-100 p-1\" style=\"object-fit: cover;\">
                                            </div>
                                            <div class=\"col-8 h-100\">
                                                <div class=\"card-body h-100 d-flex flex-column justify-content-around\"> 
                                                    <h4 class=\"card-title fw-bold\">{$row["title"]}<br></h4>
                                                    <p class=\"card-text text-end\"><small class=\"text-muted\">{$row["date"]}發布</small></p>                            
                                                </div>
                                            </div>
                                        </div>
                                    </a> 
                                </div>";
                    }
                }
            ?>
            <div class="itemLink text-end p-2">
                <a href="news.php" class="btn btn-primary">看更多
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-caret-right-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                        <path
                            d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <?php 
        $class=['熱銷商品','所有商品','烘焙用粉','乳製品','巧克力','各式糖類','冷藏區','烘焙用具','包裝材料'];
        foreach( $class as $k ) {
            echo "<div class=\"h2 text-center item-title pad news fw-bold\"><a class=\"text-decoration-none primaryText\" href=\"product_set.php?class=$k\">•┈┈┈┈┈┈ ꕤ $k ꕤ ┈┈┈┈┈┈•</a></div>
                    <div class=\"container\">
                        <div class=\"row row-cols-2 row-cols-lg-4 g-2\">";
            
            switch ($k) {
                case '熱銷商品':
                    $sql="SELECT * FROM goods_item ORDER BY sold_max DESC limit 8;";
                    break;
                case '所有商品':
                    $sql="SELECT * FROM goods_item limit 8;";
                    break;
                default :
                    $sql= "SELECT * FROM goods_item WHERE class LIKE '%$k%' limit 8;";
                    break;
            }

            if ($table = mysqli_query($link, $sql)) {
        
                while ($row = mysqli_fetch_assoc($table)) {
                    echo "<div class=\"col unit_item\">
                                    <div class=\"border border-2 rounded-2 h-100 item d-flex flex-column justify-content-between\" style=\"color:black\">";
                            //若商品存在多張展示圖則用手動幻燈片展示
                    if ($row["mulimg"] == True) {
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
                        echo "<a href=\"product_detail.php?item={$row['name']}\" class=\"text-decoration-none\">
                                <img src=\"{$row["img"]}\" class=\"card-img-top\" alt=\"商品圖\">
                            </a>";
                            
                    }
                    echo "<div class=\"card-body\">
                            <h5 class=\"card-title fw-bold itemname\">{$row["name"]}</h5>";
                    //存在多商品選項(價格)
                    if($row["muloption"] == True){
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
                                <div class=\"modal fade modalInfo\" id=\"modal$x\" tabindex=\"-1\" aria-hidden=\"true\" style=\"z-index: 1090;\">
                                    <div class=\"modal-dialog modal-dialog-centered mx-auto\">
                                        <div class=\"modal-content bootstrap position-relative p-2\">
                                            <div class=\"container open\">
                                                <button type=\"button\" class=\"btn-close position-absolute top-0 end-0\" data-bs-dismiss=\"modal\"></button>
                                                <div class=\"row gx-3 pt-3 pe-2 border-2 mx-auto\">
                                                    <div class=\" col-12 col-lg-4 py-lg-2 position-relative p-1\">";
                    //彈出視窗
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
                    echo "<a href=\"item.php?type=like&like={$row['name']}\" class=\"align-middle heart d-lg-none position-absolute pt-1\" style=\"right:-10px;bottom:-8px;\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"40\" height=\"40\" fill=\"".(in_array($row['name'],$save_item)?"#d22":"#ccc")."\" class=\"bi bi-heart-fill\" viewBox=\"0,0,16,16\" preserveAspectRatio=\"xMidYMid meet\">
                            <path fill-rule=\"evenodd\" d=\"M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314\" />
                            </svg>
                        </a>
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
                                    <button type=\"button\" class=\"btn btn-primary me-3  minus\">-</button>
                                    <span class=\"my-auto\">1</span>
                                    <button type=\"button\" class=\"btn btn-primary ms-3 mx-lg-3 plus\">+</button>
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
                                <a href=\"item.php?type=like&like={$row['name']}\" class=\"btn btn-primary me-lg-1 mb-2 d-none d-lg-block\">
                                    <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"".(in_array($row['name'],$save_item)?"#d22":"#ccc")."\" class=\"bi bi-heart-fill\" viewBox=\"0,0,16,16\" preserveAspectRatio=\"xMidYMid meet\">
                                        <path fill-rule=\"evenodd\"
                                            d=\"M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314\" />
                                    </svg>
                                    放入收藏
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<a href=\"item.php?type=like&like={$row['name']}\" class=\"align-middle heart\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"32\" height=\"32\" fill=\"".(in_array($row['name'],$save_item)?"#d22":"#ccc")."\" class=\"bi bi-heart-fill\" viewBox=\"0,0,16,16\" preserveAspectRatio=\"xMidYMid meet\">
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
        
        echo "<div class=\"w-100 itemLink text-end p-2\">
                <a href=\"product_set.php?class=$k\" class=\"btn btn-primary\">看更多
                    <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\"
                        class=\"bi bi-caret-right-fill\" viewBox=\"0 0 16 16\" preserveAspectRatio=\"xMidYMid meet\">
                        <path
                            d=\"m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z\"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>";
        };
    ?>
    
    <?php include("share/footer.php"); 
        mysqli_close($link);    
    ?>
    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
</body>

</html>