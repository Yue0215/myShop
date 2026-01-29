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
    <!--CSS-->
    <link rel="stylesheet" href="assets/bootstrap5_css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <!--JS-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Home</title>
    <link rel="icon" type="image/x-icon" href="assets/img/shop/webIcon.jpg">
</head>

<body>
    <?php 
        include_once("share/header.php");
        include_once("share/func.php");
    ?>
    <!--幻燈片-->
    <div id="carousel" class="carousel slide carousel-fade m-2 m-lg-5 homePage" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner homePage">
            <div class="carousel-item active">
                <img src="assets/img/test.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="assets/img/test.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="assets/img/test.jpg" class="d-block w-100" alt="...">
            </div>
        </div>
    </div>

    <!--最新消息-->
    <div class="my-5 pt-3">
        <div class="h2 text-center item-title fw-bold m-5">ꕤ 最新消息 ꕤ</div>
        <div class="container">
            <div class="row">
                <?php 
                    $link= new mysqli('localhost','root','','shop_info',3306);
                    if($link->connect_errno==0){
                        $link->set_charset('utf8mb4');
                        $result= $link->query('SELECT * FROM news WHERE state="首頁與專頁顯示" ORDER BY updated_time DESC');
                        while($item= $result->fetch_assoc()){
                            $id= $item["id"];
                            $title= e($item["title"]);
                            $content= e(mb_substr($item['content'],0,18));
                            $img= e($item["img_path"]);
                            $time= e(mb_substr($item["updated_time"],0,10));
    
                            echo <<<HTML
                            <div class="col-12 col-lg-6 d-flex align-items-stretch mb-4">
                                <a href="news.php?index=$id" class="card d-inline-block mb-3 h-100 w-100 news">
                                    <div class="row h-100">
                                        <div class="col-5 h-100">
                                            <img src="$img" alt="最新消息" class="img-fluid w-100 h-100 p-1">
                                        </div>
                                        <div class="col-7 h-100">
                                            <div class="card-body h-100 d-flex flex-column justify-content-around"> 
                                                <h4 class="card-title fw-bold">$title<br></h4>
                                                <p class="card-text">$content ...</p>
                                                <p class="card-text text-end"><small class="text-muted">$time 發布</small></p>                            
                                            </div>
                                        </div>
                                    </div>
                                </a> 
                            </div>
HTML;                       
                        }
                        echo <<<HTML
                        <div class="itemLink text-end p-2">
                            <a href="news.php" class="btn btn-primary">看更多
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-caret-right-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                    <path
                                        d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z" />
                                </svg>
                            </a>
                        </div>
HTML;
                
                   }else{
                    echo "<div class='col-12 showError'>出現錯誤，暫時無法顯示😥</div>";
                   }
                ?>
            </div>
        </div>
    </div>

    <!--新品上市-->
    <div class="my-5 pt-3">
        <div class="h2 text-center item-title fw-bold m-5">ꕤ 新品上市 ꕤ</div>
        <div class="container">
            <div class="row g-3">
                <?php
                    if($link->connect_errno==0){
                        $result= $link->query('SELECT * FROM `product_main` ORDER BY updated_time DESC LIMIT 0,12');
                        item($result);
                        echo <<<HTML
                        <div class="itemLink text-end p-2">
                            <a href="product_set.php?sort=date" class="btn btn-primary">看更多
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-caret-right-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                    <path
                                        d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z" />
                                </svg>
                            </a>
                        </div>
HTML;
                
                   }else{
                    echo "<div class='col-12 showError'>出現錯誤，暫時無法顯示😥</div>";
                   }
                ?>
                
            </div>
        </div>
    </div>
    <?php 
        include_once("share/footer.php");
    ?>

    <!--JS-->
    <script src="assets/bootstrap5_js/bootstrap.min.js"></script>
    <script src="assets/bootstrap5_js/popper.min.js"></script>
    <script src="assets/javascript.js"></script>
</body>

</html>