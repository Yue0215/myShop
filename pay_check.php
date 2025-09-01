<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" /> -->
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="bootstrap_self/bootstrap.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    


    <title>快樂羊烘焙屋</title>
</head>
<body>
    <!--頁首-->
    <nav class="navbar opa  w-100 top-0 rounded-2" style="padding-bottom: 2rem;padding-top: 2rem;">
        <div class="container-fluid d-flex justify-content-center">
            <h2 class="secondaryText">快樂羊</h2>
            <img src="image/logo.png" class="img-fluid d-inline-block" alt="logo" style="width:75px;">
            <h2 class="secondaryText">烘焙屋</h2>            
        </div>
    </nav>
    <!--目前位置-->
    <div class="btn-toolbar pt-3">
        <!--回上頁-->
        <div class="btn-group m-2 my-3" role="group" aria-label="First group">
            <div class="my-auto">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#ccc"
                    class="bi bi-arrow-left-circle-fill mb-3 ms-2 turnBack" viewBox="0 0 16 16"
                    preserveAspectRatio="xMidYMid meet">
                    <path
                        d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z" />
                </svg>
            </div>
        </div>
        <!--麵包屑-->
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="p-md-5 p-4 primaryText">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none primaryText">購物車</a></li>
                <li class="breadcrumb-item" aria-current="page">訂購資訊</li>
            </ol>
        </nav>
    </div>
    <!--結帳流程圖示-->
    <div class="d-flex justify-content-center align-items-center mt-5 px-5">
        <a href="#" class="paystep done">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#ebe1d6" class="bi bi-cart-fill m-2" viewBox="0 0 16 16">
                <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
            </svg>
        </a>
        <span class="primaryBack mx-1 rounded-2" style="height:0.3em;width:6em;"></span>
        <a href="#" class="paystep done">       
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#ebe1d6" class="bi bi-person-lines-fill m-2" viewBox="0 0 16 16">
                <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5 6s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zM11 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1zm2 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1z"/>
            </svg>
        </a>
        <span class="secondaryBack mx-1 rounded-2" style="height:0.3em;width:6em;"></span>
        <div class="paystep yet">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#999" class="bi bi-ui-checks m-2" viewBox="0 0 16 16">
                <path d="M7 2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5zM2 1a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2zm0 8a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2zm.854-3.646a.5.5 0 0 1-.708 0l-1-1a.5.5 0 1 1 .708-.708l.646.647 1.646-1.647a.5.5 0 1 1 .708.708zm0 8a.5.5 0 0 1-.708 0l-1-1a.5.5 0 0 1 .708-.708l.646.647 1.646-1.647a.5.5 0 0 1 .708.708zM7 10.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5zm0-5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0 8a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5"/>
            </svg>
        </div>
    </div>
    <!--結帳資訊-->
    <div class="container pad">
        <div class="row">
            <!--買家-->
            <div class="col-12 col-lg-3">

                <h5 class="text-center">訂購人</h5>
                <ul class="list-group list-unstyled my-5">
                    <li>
                        <h5>姓名</h5>
                        <p><?php echo $_SESSION['order']['bname'] ?></p>
                    </li>
                    <li>
                        <h5>連絡電話</h5>
                        <p><?php echo $_SESSION['order']['bphone'] ?></p>
                    </li>
                    <li>
                        <h5>付款方式</h5>
                        <p><?php echo $_SESSION['order']['payment'] ?></p>
                    </li>
                    <li>
                        <h5>備註</h5>
                        <p><?php echo ($_SESSION['order']['note']=="")?"無":$_SESSION['order']['note'] ?></p>
                    </li>
                </ul>
            </div>
            <!--購物資訊+運送方式-->
            <div class="col-12 col-lg-6">
                <?php 
                    echo "<ul class=\"list-group list-group-flush\">
                                <li class=\"list-group-item border-0\">
                                    <div class=\"row g-0 py-1 border-bottom border-2 h5\">
                                        <div class=\"col-10 ps-3\">商品</div>
                                        <div class=\"col-2 ps-3\">總額</div>
                                    </div>
                                </li>
                                <li class=\"list-group-item border-0\">
                                    <div class=\"card h-100 position-relative\">
                                        <div class=\"row g-0\">";
                    $link = mysqli_connect('localhost', 'root', 'root123456', 'group_23', '3306');
                    mysqli_query($link, 'SET CHARACTER SET utf8');
                    mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
                    $count=0;
                    foreach(array_keys($_SESSION['cart']) as $x){
                        $table = mysqli_query($link, "SELECT * FROM goods_item WHERE name='$x';");
                        if ($table) {
                            while ($row = mysqli_fetch_assoc($table)) {
                        //存在一商品超過一個選項
                                if(count(array_keys($_SESSION['cart'][$x]))>1 || array_keys($_SESSION['cart'][$x])[0]!=0){ 
                                    foreach(array_keys($_SESSION['cart'][$x]) as $y){
                                        $total=(int)$_SESSION['cart'][$x][$y]['price']*(int)$_SESSION['cart'][$x][$y]['num'];
                                        $opt=strpos($row['options'],$y);
                                        $img=explode(',',$row['img']);
                                        $img=(count($img)>1)?$img[$opt]:$img[0];
                                        echo ($count==0?"":"<div class=\"mx-auto\" style=\"width:98%;height:0.1rem;background-color:#ededed;\"></div>");
                                        echo "<div class=\"col-3 p-2 my-auto\">
                                                <a href=\"product_detail.php?item=$x\">
                                                    <img src=\"$img\" alt=\"商品照\" class=\"img-fluid\">
                                                </a>
                                            </div>                               
                                            <div class=\"card-body col-7 border-end\">
                                                <h5 class=\"card-title\">$x - $y</h5>
                                                <div class=\"d-flex justify-content-between\">
                                                    <div class=\"card-text my-auto\">單價  NT \${$_SESSION['cart'][$x][$y]['price']}</div>
                                                    <div class=\"my-auto amount\">數量  {$_SESSION['cart'][$x][$y]['num']}</div>
                                                </div>
                                            </div>
                                            <div class=\"col-2 border-start text-center my-auto px-2 total\">
                                                NT \$<span class=\"opt$count\" id=\"$x,$y\">$total</span>
                                            </div>";
                                        $count++;
                                    }
                                }else{
                                    $total=(int)$_SESSION['cart'][$x][0]['price']*(int)$_SESSION['cart'][$x][0]['num'];
                                    echo ($count==0?"":"<div class=\"mx-auto\" style=\"width:98%;height:0.1rem;background-color:#ededed;\"></div>");
                                    echo "<div class=\"col-3 p-2 my-auto\">
                                            <a href=\"product_detail.php?item=$x\">
                                                <img src=\"{$row['img']}\" alt=\"商品照\" class=\"img-fluid\">
                                            </a>
                                        </div>                               
                                        <div class=\"card-body col-7 border-end\">
                                            <h5 class=\"card-title\">$x</h5>
                                            <div class=\"d-flex justify-content-between\">
                                                <div class=\"card-text my-auto\">單價  NT \${$_SESSION['cart'][$x][0]['price']}</div>
                                                <div class=\"my-auto amount\">數量  {$_SESSION['cart'][$x][0]['num']}</div>
                                            </div>
                                        </div>
                                        <div class=\"col-2 border-start text-center my-auto px-2 total\">
                                            NT \$<span class=\"single$count\" id=\"$x\">$total</span>
                                        </div>";
                                    $count++;
                                } 
                            }
                        }                   
                    } 
                    echo "</div>
                        </div>
                    </li>
                </ul>";
                ?>
            </div>
            <!--取件者-->
            <div class="col-12 col-lg-3">

                <h5 class="text-center">收件人</h5>
                <ul class="list-group list-unstyled my-5">
                    <li>
                        <h5>姓名</h5>
                        <p><?php echo $_SESSION['order']['rname'] ?></p>
                    </li>
                    <li>
                        <h5>連絡電話</h5>
                        <p><?php echo $_SESSION['order']['rphone'] ?></p>
                    </li>
                </ul>
            </div>
            <div class="col-12 text-center">
            <a href="check.php?type=ordercheck" class="btn btn-primary px-3 py-2 h5">確認訂單</a>
            </div>
        </div>
        
    </div>
    
    <!--頁尾-->
    <div class="position-relative pad">
        <div class="text-start primaryBack secondaryText py-2">
            © Copyright 2025 快樂羊食品有限公司
        </div>

    </div>
    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
</body>
</html>