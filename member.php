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
    <title>會員專區</title>
</head>
<body>
    <!--導覽列-->
    <?php
        $x = 0;
        include("share/header.php");
    ?>

        <!--內容-->
        <?php
            $link = mysqli_connect('localhost', 'root', 'root123456', 'group_23', '3306');
            mysqli_query($link, 'SET CHARACTER SET utf8');
            mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
            $user = $_COOKIE['user'];
            if ($table = mysqli_query($link, "SELECT * FROM member_info WHERE id='$user';")) {
                while ($row = mysqli_fetch_assoc($table)) {
                    $user_name= $row["name"];
                    $user_img= $row["img"];
                    $user_birthday= $row["birthday"];
                    $user_phone= $row["phone"];
                    $user_mail= $row["mail"];
                    $user_address= $row["address"];
                }
            }
        ?>
    <div class="card bg-dark text-white pad pt-lg-1 coverNoShow">
        <div class="padTop"></div>
        <img src="image/web_design/member.jpg" class="card-img" alt="..." style="opacity: 0.6;">
        <div class="card-img-overlay d-flex justify-content-center align-items-center">
            <p class="titleLogin">會員專區</p>
        </div>
    </div>
    <!--麵包屑-->
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="p-md-5 p-4 primaryText">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none primaryText">首頁</a></li>
            <li class="breadcrumb-item" aria-current="page">類別商品</li>
        </ol>
    </nav>
    <!--會員資料-->
    <div class="container-md mt-3">
        <div class="row justify-content-center mb-3 mt-lg-4">
            <!--頭貼-->
            <div class="col-12 col-lg-4 text-center my-4">
                <img src="<?php echo ($user_img)?$user_img:"image/member/404.jpg" ?>" alt="" class="rounded-circle img-fluid" style="width:15em;height:15em;">
                <p class="h3 my-3 fw-bold"><?php echo ($user_name)?$user_name:"User" ?></p>
            </div>
            <div class="col-12 col-lg-8 rounded-2 px-0 mt-4">
                <ul class="nav nav-pills nav-fill" role="tablist">
                    <li class="nav-item text-center">
                        <button class="w-100 nav-link primaryText active" data-bs-toggle="tab" data-bs-target="#memberInfo1" type="button" role="tab">我的收藏</button>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <button class="w-100 nav-link primaryText" data-bs-toggle="tab" data-bs-target="#memberInfo2" type="button" role="tab">購物紀錄</button>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <button class="w-100 nav-link primaryText" data-bs-toggle="tab" data-bs-target="#memberInfo3" type="button" role="tab">意見回饋</button>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <button class="w-100 nav-link primaryText" data-bs-toggle="tab" data-bs-target="#memberInfo4" type="button" role="tab">會員資料</button>
                        <div class="navdash mx-auto"></div>
                    </li>
                </ul>
                <div class="tab-content mt-3 px-3">
                    <!--我的收藏-->
                    <div class="tab-pane show active" id="memberInfo1" role="tabpanel">
                        <div class="card-body mx-2">
                            <div class="card-text">
                                <!--收藏商品-->
                                <div class="container">
                                    <div class="row row-cols-2 row-cols-lg-3 g-2">
                                    <?php 
                                    if(isset($_SESSION['like'])){
                                        foreach($_SESSION['like'] as $n){
                                            if ($table = mysqli_query($link, "SELECT * FROM goods_item WHERE name='$n';")) {
                                                while ($row = mysqli_fetch_assoc($table)) {
                                            echo "<div class=\"col unit_item\">
                                                    <div class=\"border border-2 rounded-2 h-100 item d-flex flex-column justify-content-between position-relative\" id=\"saveitem\" style=\"color:black\">
                                                        <button type=\"button\" class=\"xbutton position-absolute border-0\" style=\"top:0px;right:0px;background-color: rgba(0,0,0,0);\">
                                                            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"30\" height=\"30\" fill=\"\#ccc\" class=\"bi bi-x top-0 end-0 \" viewBox=\"0 0 16 16\" preserveAspectRatio=\"xMidYMid meet\">
                                                                <path d=\"M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708\"/>
                                                            </svg>
                                                        </button>";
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
                                                echo "<a href=\"product_detail.php?item={$row['name']}\" class=\"text-decoration-none\">
                                                        <img src=\"{$row["img"]}\" class=\"card-img-top\" alt=\"商品圖\">
                                                    </a>";
                                                    
                                            }
                                            echo "<div class=\"card-body\">
                                                    <h5 class=\"card-title fw-bold\">{$row["name"]}</h5>";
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
                                            echo "<div class=\"btnSet d-flex justify-content-center\">
                                                    <button class=\"btn btn-primary cartBtn\" data-bs-toggle=\"modal\" data-bs-target=\"#modal$x\">加入購物車</button>
                                                        <div class=\"modal fade modalInfo\" id=\"modal$x\" tabindex=\"-1\" aria-hidden=\"true\" style=\"z-index: 1090;\">
                                                            <div class=\"modal-dialog modal-dialog-centered mx-auto\">
                                                                <div class=\"modal-content bootstrap position-relative p-2\">
                                                                    <div class=\"container open\">
                                                                        <button type=\"button\" class=\"btn-close position-absolute top-0 end-0\" data-bs-dismiss=\"modal\"></button>
                                                                        <div class=\"row gx-3 pt-3 pe-2 border-2 mx-auto\">
                                                                            <div class=\" col-12 col-lg-4 py-lg-2 position-relative p-1\">
                                        </div>    
                                        </div>    
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>";
                                                }
                                            }
                                        }
                                    }   
                                    ?>
                                    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--購物紀錄-->
                    <div class="tab-pane" id="memberInfo2" role="tabpanel">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"></h5>
                            <p class="card-text">
                                <div class="row justify-content-center mb-3 mt-lg-4">
                                    <div class="accordion col-lg-10 border rounded-2 px-0 my-2" id="tradeinfo">
                                        <div class="card-header">
                                            <ul class="nav nav-fill nav-tabs card-header-tabs" role="tablist">
                                                <li class="nav-item">
                                                    <button class="nav-link primaryText active" data-bs-toggle="tab" data-bs-target="#trade1" type="button" role="tab">訂單待查核</button>
                                                </li>
                                                <li class="nav-item">
                                                    <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade2" type="button" role="tab">待出貨</button>
                                                </li>
                                                <li class="nav-item">
                                                    <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade3" type="button" role="tab">待收貨</button>
                                                </li>
                                                <li class="nav-item">
                                                    <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade4" type="button" role="tab">訂單完成</button>
                                                </li>
                                                <li class="nav-item">
                                                    <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade5" type="button" role="tab">訂單不成立</button>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="tab-content">
                                            <?php  
                                                $order=['訂單待查核','待出貨','待收貨','訂單完成','訂單不成立'];
                                                $count=1;
                                                foreach($order as $x){
                                                    echo "<div class=\"tab-pane". ($count==1?' show active':"")."\" id=\"trade$count\" role=\"tabpanel\">
                                                        <div class=\"card-body mx-2\">
                                                            <p class=\"card-text\">
                                                                <div class=\"accordion accordion-flush tradeinfo\">";
                                                    $table=mysqli_query($link,"SELECT * FROM purchase_order WHERE buyer='$user_name' AND state='$x' ORDER BY date DESC");
                                                    if(mysqli_num_rows($table)>0){
                                                        $i=0;
                                                        while($row=mysqli_fetch_assoc($table)){
                                                            $date=$row['date'];
                                                            $item_goods=explode(',',$row['item']);
                                                            $amount=0;
                                                            foreach($item_goods as $unit){
                                                                if(isset(explode('_',$unit)[1])){
                                                                    $amount+=(int)(explode('_',$unit)[1]);
                                                                }
                                                            }
                                                            $item_class=$row['class'];
                                                            $item_state=$row['state'];
                                                            $deliver=$row['deliver_way'];
                                                            if($deliver=='超商'){
                                                                if($row['cold_item']==1 && $row['cost']<2000){
                                                                    $cost=$row['cost']+290;
                                                                }else if($row['cold_item']==0 && $row['cost']<1500){
                                                                    $cost=$row['cost']+120;
                                                                }else{
                                                                    $cost=$row['cost'];
                                                                }
                                                            }else if($deliver=='宅配'){
                                                                if($row['cold_item']==1 && $row['cost']<2000){
                                                                    $cost=$row['cost']+400;
                                                                }else if($row['cold_item']==0 && $row['cost']<1500){
                                                                    $cost=$row['cost']+180;
                                                                }else{
                                                                    $cost=$row['cost'];
                                                                }
                                                            }else{
                                                                $cost=$row['cost'];
                                                            }
                                                            echo "<div class=\"accordion-item\">
                                                                    <button class=\"accordion-button d-flex justify-content-between\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#term1_$i\" aria-expanded=\"false\">
                                                                        <h5 class=\"mb-2\">
                                                                            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"20\" height=\"20\" fill=\"#543c26\" class=\"bi bi-calendar-event-fill align-top ms-2\" viewBox=\"0 0 16 16\">
                                                                                <path d=\"M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2m-3.5-7h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5\"/>
                                                                            </svg>
                                                                            <span class=\"fw-bold\" style=\"opacity:0.7\">{$row['date']}</span> 
                                                                            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"20\" height=\"20\" fill=\"#543c26\" class=\"bi bi-bag-fill align-top ms-2\" viewBox=\"0 0 16 16\">
                                                                                <path d=\"M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z\"/>
                                                                            </svg>
                                                                            
                                                                            <span class=\"fw-bold\" style=\"opacity:0.7\">$amount</span>
                                                                            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"20\" height=\"20\" fill=\"#543c26\" class=\"bi bi-currency-exchange align-top ms-2\" viewBox=\"0 0 16 16\" preserveAspectRatio=\"xMidYMid meet\">
                                                                                <path d=\"M0 5a5 5 0 0 0 4.027 4.905 6.5 6.5 0 0 1 .544-2.073C3.695 7.536 3.132 6.864 3 5.91h-.5v-.426h.466V5.05q-.001-.07.004-.135H2.5v-.427h.511C3.236 3.24 4.213 2.5 5.681 2.5c.316 0 .59.031.819.085v.733a3.5 3.5 0 0 0-.815-.082c-.919 0-1.538.466-1.734 1.252h1.917v.427h-1.98q-.004.07-.003.147v.422h1.983v.427H3.93c.118.602.468 1.03 1.005 1.229a6.5 6.5 0 0 1 4.97-3.113A5.002 5.002 0 0 0 0 5m16 5.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0m-7.75 1.322c.069.835.746 1.485 1.964 1.562V14h.54v-.62c1.259-.086 1.996-.74 1.996-1.69 0-.865-.563-1.31-1.57-1.54l-.426-.1V8.374c.54.06.884.347.966.745h.948c-.07-.804-.779-1.433-1.914-1.502V7h-.54v.629c-1.076.103-1.808.732-1.808 1.622 0 .787.544 1.288 1.45 1.493l.358.085v1.78c-.554-.08-.92-.376-1.003-.787zm1.96-1.895c-.532-.12-.82-.364-.82-.732 0-.41.311-.719.824-.809v1.54h-.005zm.622 1.044c.645.145.943.38.943.796 0 .474-.37.8-1.02.86v-1.674z\"/>
                                                                            </svg>
                                                                            
                                                                            <span class=\"fw-bold\" style=\"opacity:0.7\">$cost</span>
                                                                        </h5>
                                                                        
                                                                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"20\" height=\"20\" fill=\"#543c26\" class=\"bi bi-caret-down-square-fill\" viewBox=\"0 0 16 16\" preserveAspectRatio=\"xMidYMid meet\">
                                                                            <path d=\"M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z\"/>                                            
                                                                        </svg>
                                                                    </button>
                                                                    <div id=\"term1_$i\" class=\"accordion-collapse collapse\" aria-labelledby=\"flush-headingOne\">
                                                                        <div class=\"accordion-body px-4 border border-2 rounded-3\">
                                                                            <!--交易內容簡要說明-->

                                                                        </div>
                                                                    </div>
                                                                </div> ";
                                                            $i++;
                                                        }
                                                        
                                                    }else{
                                                        echo "<span class=\"fw-bold\" style=\"opacity:0.7\">暫無資料</span>";
                                                    }
                                                    echo "</div>
                                                        </p>
                                                    </div>
                                                </div>";
                                                    $count++;

                                                }
                                            ?>
                                            
                                            
                                        </div>
                                        
                                    </div>
                                </div>
                            </p>
                        </div>
                    </div>
                    <!--意見回饋-->
                    <div class="tab-pane" id="memberInfo3" role="tabpanel">
                        <div class="card-body">
                            <p class="card-text">
                                <form action="#" class="row g-3 p-4 border border-2 rounded-3" id="advice" role="form" method="POST">
                                    <!--主旨-->
                                    <div class="col-md-12">
                                        <label for="subject" class="form-label">主旨</label>
                                        <input type="text" class="form-control" id="subject" name="subject">
                                    </div>
                                    <!--相關-->
                                    <div class="col-md-12">
                                        <div class="my-1">內容類別</div>
                                        <div class="form-check form-check-inline my-2">
                                            <input class="form-check-input" type="checkbox" value="" id="relatedPodcut">
                                            <label class="form-check-label" for="relatedPodcut">
                                              產品相關
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" value="" id="relatedClass">
                                            <label class="form-check-label" for="relatedClass">
                                              課程相關
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" value="" id="relatedOperate">
                                            <label class="form-check-label" for="relatedOperate">
                                              營運相關
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" value="" id="relatedSold">
                                            <label class="form-check-label" for="relatedSold">
                                              售貨流程相關
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" value="" id="relatedOther">
                                            <label class="form-check-label" for="relatedOther">
                                              其他
                                            </label>
                                        </div>
                                    </div>
                                    <!--內容-->
                                    <div class="col-12 my-2">
                                        <label for="adviceContent" class="form-label">說明</label>
                                        <textarea class="form-control" id="adviceContent" name="adviceContent" rows="8" cols="20"></textarea>
                                    </div>
                                    
                                    <div class="col-12 text-center">
                                        <button type="submit" class="btn btn-primary w-25 mt-2">送出</button>
                                    </div>
                                </form>
                            </p>
                        </div>
                    </div>
                    <!--會員資料-->
                    <div class="tab-pane" id="memberInfo4" role="tabpanel">
                        <div class="card-body">
                            <p class="card-text text-center">
                                <div id="memberInfo">
                                    <form name="member" class="row g-3 p-3 m-3 border border-2 rounded-3">
                                        <!--姓名-->
                                        <div class="col-md-6">
                                            <label for="name" class="form-label">姓名</label>
                                            <input type="text" class="form-control-plaintext" id="name" value="<?php echo ($user_name)?$user_name:"User" ?>" readonly>
                                        </div>
                                        <!--生日-->
                                        <div class="col-md-6">
                                            <label for="birthday" class="form-label">生日</label>
                                            <input type="text" class="form-control-plaintext" id="birthday" value="<?php echo ($user_birthday)?$user_birthday:"暫無資料" ?>" readonly>
                                        </div>
                                        <!--電話-->
                                        <div class="col-12">
                                            <label for="phone" class="form-label">連絡電話</label>
                                            <input type="text" class="form-control-plaintext" id="phone" value="<?php echo ($user_phone)?$user_phone:"暫無資料" ?>" readonly>
                                        </div>
                                        <!--信箱-->
                                        <div class="col-12">
                                            <label for="mail" class="form-label">信箱</label>
                                            <input type="text" class="form-control-plaintext" id="mail" value="<?php echo ($user_mail)?$user_mail:"暫無資料" ?>" readonly>
                                        </div>
                                        <!--地址-->
                                        <div class="col-12">
                                            <label for="address" class="form-label">地址</label>
                                            <input type="text" class="form-control-plaintext" id="ddress" value="<?php echo ($user_address)?$user_address:"暫無資料" ?>" readonly>
                                            
                                        </div>
                                        <!--密碼-->
                                        <div class="col-md-12 text-center">
                                            如需修改密碼，請洽管理人員
                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                            Launch static backdrop modal
                                            </button>

                                            <!-- Modal -->
                                            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    ...
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary">Understood</button>
                                                </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="col-12 text-end pt-3 correct">
                                            <button type="submit" class="btn btn-primary w-25 me-2">儲存</a>
                                            <button type="button" class="btn btn-primary w-25 cancelBtn">取消</button>
                                        </div>
                                        <div class="col-12 text-center pt-3">
                                            <button type="button" class="btn btn-primary w-25 me-2 correctBtn">修改個人資料</button>
                                        </div>
                                    </form>
                                </div>
                            </p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <div class="w-100 text-center">
        <a href="check.php?type=login&logout=1" class="text-decoration-none primaryBack secondaryText rounded-3 p-1 h3" style="width:5em;height:1.5em;">登出</a>
    </div>
    <!--頁尾-->
    <?php
        include("share/header.php");
    ?>
    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
</body>
</html>
