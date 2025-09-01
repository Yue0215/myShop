<?php session_start(); ?>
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
    <title>購物車頁面</title>
</head>

<body>
    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
    <script>
        if($("#totalamount")){
            totalAmount();
        }
        if(String(window.location.href).includes('?finish')){
            window.setTimeout( function(){
                Swal.fire({
                    title: `訂購完成!我們會盡快寄出商品<br>請耐心等待~`,
                    icon: "success",
                    timer:3000,
                    showConfirmButton:false,
                })}
            ,500); 
            history.pushState('','',String(window.location.href).slice(String(window.location.href).indexOf('web')+3,String(window.location.href).indexOf('?finish')));
        }
    </script>
    <?php include("share/header.php"); ?>
    <!--麵包屑-->
    <!-- <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="pad p-md-5 p-4 primaryText">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none primaryText">首頁</a></li>
            <li class="breadcrumb-item" aria-current="page">類別商品</li>
        </ol>
    </nav> -->
    <!--結帳流程-->
    
    <!--結帳相關-->
    <div class="container" style="margin-top:15rem;">
        <div class="row">
        <?php 
            if(isset($_SESSION['cart']) && count($_SESSION['cart'])>0){
                echo "<div class=\"col-12 col-lg-9\">
                        <ul class=\"list-group list-group-flush\">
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
                                    $arr=str_replace($row['options'],'',',');
                                    $opt=strpos($arr,$y);
                                    $imgs=explode(',',trim($row['img']));
                                    
                                    $img=(count($imgs)>1)?$imgs[$opt]:$imgs[0];
                                    echo ($count==0?"":"<div class=\"mx-auto\" style=\"width:98%;height:0.1rem;background-color:#ededed;\"></div>");
                                    echo "<div class=\"col-3 col-xl-2 p-2 my-auto\">
                                            <a href=\"product_detail.php?item=$x\">
                                                <img src=\"$img\" alt=\"商品照\" class=\"img-fluid\">
                                            </a>
                                        </div>                               
                                        <div class=\"card-body col-7 col-xl-8 border-end d-flex flex-column justify-content-between\">
                                            <h5 class=\"card-title\">$x - $y</h5>
                                            
                                            <div class=\"d-flex justify-content-between\">
                                                <div class=\"card-text my-auto\">NT \${$_SESSION['cart'][$x][$y]['price']}</div>
                                                <div class=\"d-flex justify-content-between\" role=\"group\">
                                                    <button type=\"button\" class=\"btn btn-primary me-3 minus\" >-</button>
                                                    <span class=\"my-auto amount\">{$_SESSION['cart'][$x][$y]['num']}</span>
                                                    <button type=\"button\" class=\"btn btn-primary mx-3 plus\">+</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class=\"col-2 border-start text-center my-auto px-2 total\">
                                            <button type=\"button\" class=\"xbutton position-absolute border-0\" style=\"top:0px;right:0px;background-color: rgba(0,0,0,0);\">
                                                <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"30\" height=\"30\" fill=\"\#ccc\" class=\"bi bi-x top-0 end-0 \" viewBox=\"0 0 16 16\" preserveAspectRatio=\"xMidYMid meet\">
                                                    <path d=\"M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708\"/>
                                                </svg>
                                            </button>
                                            NT \$<span class=\"opt$count\" id=\"$x,$y\">$total</span>
                                        </div>";
                                    $count++;
                                }
                            }else{
                                $total=(int)$_SESSION['cart'][$x][0]['price']*(int)$_SESSION['cart'][$x][0]['num'];
                                echo ($count==0?"":"<div class=\"mx-auto\" style=\"width:98%;height:0.1rem;background-color:#ededed;\"></div>");
                                echo "<div class=\"col-3 col-xl-2 p-2 my-auto\">
                                        <a href=\"product_detail.php?item=$x\">
                                            <img src=\"{$row['img']}\" alt=\"商品照\" class=\"img-fluid\">
                                        </a>
                                    </div>                               
                                    <div class=\"card-body col-7 col-xl-8 border-end d-flex flex-column justify-content-around\">
                                        <h5 class=\"card-title\">$x</h5>
                                        <div class=\"d-flex justify-content-between\">
                                            <div class=\"card-text my-auto\">NT \${$_SESSION['cart'][$x][0]['price']}</div>
                                            <div class=\"d-flex justify-content-between\" role=\"group\">
                                                <button type=\"button\" class=\"btn btn-primary me-3 minus\" >-</button>
                                                <span class=\"my-auto amount\">{$_SESSION['cart'][$x][0]['num']}</span>
                                                <button type=\"button\" class=\"btn btn-primary mx-3 plus\">+</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class=\"col-2 border-start text-center my-auto px-2 total\">
                                        <button type=\"button\" class=\"xbutton position-absolute border-0\" style=\"top:0px;right:0px;background-color: rgba(0,0,0,0);\">
                                            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"30\" height=\"30\" fill=\"\#ccc\" class=\"bi bi-x top-0 end-0 \" viewBox=\"0 0 16 16\" preserveAspectRatio=\"xMidYMid meet\">
                                                <path d=\"M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708\"/>
                                            </svg>
                                        </button>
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
            </ul>
        </div>";
                //總額與優惠券
                echo "<div class=\"col col-lg-3 pt-5\">
                        <div class=\"list-group list-group-flush text-end\">";
                if(isset($_SESSION['cart']) && count($_SESSION['cart'])>1 ){
                    $amount=0;
                    $count= 0;
                    foreach(array_keys($_SESSION['cart']) as $x){
                        $table = mysqli_query($link, "SELECT * FROM goods_item WHERE name='$x';");
                        if ($table) {
                            while ($row = mysqli_fetch_assoc($table)) {
                        //存在一商品超過一個選項
                                if(count(array_keys($_SESSION['cart'][$x]))>1 || array_keys($_SESSION['cart'][$x])[0]!=0){ 
                                    foreach(array_keys($_SESSION['cart'][$x]) as $y){
                                        $total=(int)$_SESSION['cart'][$x][$y]['price']*(int)$_SESSION['cart'][$x][$y]['num'];
                                        $amount+=$total;
                                        echo "<li class=\"list-group-item d-flex justify-content-between\">
                                                <span class=\"ms-2\">$x - $y</span>
                                                <span>+ <span class=\"opt$count\">$total</span></span>
                                            </li>";
                                        $count++;
                                    }
                                }else{
                                    $total=(int)$_SESSION['cart'][$x][0]['price']*(int)$_SESSION['cart'][$x][0]['num'];
                                    $amount+=$total;
                                    echo "<li class=\"list-group-item d-flex justify-content-between\">
                                                <span class=\"ms-2\">$x</span>
                                                <span>+ <span class=\"single$count\">$total</span></span>
                                            </li>";
                                    $count++;
                                } 
                            }
                        }                   
                    }
                    echo /*"<li class=\"list-group-item d-flex\">
                            <span class=\"w-75\">
                                <select class=\"form-select\" aria-label=\"Default select example\">
                                    <option selected>選擇優惠券</option>
                                    <option value=\"1\">One</option>
                                    <option value=\"2\">Two</option>
                                    <option value=\"3\">Three</option>
                                </select>
                            </span>
                            <span class=\"w-25 my-auto\">-20</span>
                        
                        </li>*/
                        "<li class=\"list-group-item d-flex justify-content-between\">
                            <span class=\"ms-2\">商品總額</span>
                            <span>NT $<span id=\"totalamount\">$amount</span></span>
                        </li>
                    </ul>
                </div>
                <div class=\"col-12 text-center pad pb-4\">
                    <a class=\"btn btn-primary w-50\" href=\"pay_detail.php?order=$amount\" role=\"button\">
                        結帳gogo
                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" fill=\"#eee\" class=\"bi bi-fast-forward-fill\" viewBox=\"0 0 16 16\" preserveAspectRatio=\"xMidYMid meet\">
                            <path d=\"M7.596 7.304a.802.802 0 0 1 0 1.392l-6.363 3.692C.713 12.69 0 12.345 0 11.692V4.308c0-.653.713-.998 1.233-.696z\"/>
                            <path d=\"M15.596 7.304a.802.802 0 0 1 0 1.392l-6.363 3.692C8.713 12.69 8 12.345 8 11.692V4.308c0-.653.713-.998 1.233-.696z\"/>
                        </svg>
                    </a>
                </div>"; 
                }
                        
                echo "</div>    
                    </div>";
            }else{
                echo "<div class=\"col-12 text-center d-flex flex-column justify-content-center align-items-center\" style=\"height:60vh;\">
                        <h3 class=\"primaryText m-2\" style=\"opacity:0.6;\">購物車暫時還沒有商品...<br>要不要再逛逛呢?</h3>
                        <a href=\"product_set.php\" class=\"btn btn-primary\" style=\"width:10em;\">點我看更多商品!</a>
                    </div>";
            }
        ?>
    
         
                                
                                
                            
                                  
        </div>
    </div>
    <div class="text-start primaryBack secondaryText pb-2 pt-1">
        © Copyright 2025 快樂羊食品有限公司
    </div>

    
</body>
</html>