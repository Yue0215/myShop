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
                    function e($str){
                        return nl2br(htmlspecialchars($str, ENT_QUOTES, 'UTF-8'));
                    }

                    $link= new mysqli('localhost','root','','shop_info',3306);
                    if($link->connect_errno==0){
                        $link->set_charset('utf8mb4');
                        $result= $link->query('SELECT * FROM news WHERE state="首頁與專頁顯示" ORDER BY updated_time DESC');
                        while($item= $result->fetch_assoc()){
                            $id= $item['id'];
                            $title= e($item['title']);
                            $content= e(mb_substr($item['content'],0,18));
                            $img= e($item['img_path']);
                            $time= e(mb_substr($item['updated_time'],0,10));
    
                            echo <<<HTML
                            <div class="col-12 col-lg-6 d-flex align-items-stretch mb-4">
                                <a href="news.php?index=$id" class="card d-inline-block mb-3 h-100 w-100 item news" style="color:black">
                                    <div class="row h-100">
                                        <div class="col-5 h-100">
                                            <img src="$img" alt="最新消息" class="img-fluid w-100 h-100 p-1" style="object-fit: cover;">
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
            <div class="row">
                <?php
//                     if($link->connect_errno==0){
//                         $result= $link->query('SELECT * FROM `product_main` ORDER BY updated_time DESC LIMIT 0,12');
//                         while($item= $result->fetch_assoc()){
//                             $id= $item['id'];
//                             $name= e($item['name']);
//                             $result= $link->query('SELECT * FROM `product_main` ORDER BY updated_time DESC LIMIT 0,12');
//                             $img= 
//                             $content= e(mb_substr($item['content'],0,18));
//                             $img= e($item['img_path']);
//                             $time= e(mb_substr($item['updated_time'],0,10));
//                             echo <<<HTML
//                             <div class="col-12 col-lg-2">
//                                 <div class="card" style="width: 18rem;">
//                                     <img src="assets/img/test.jpg" class="card-img-top" alt="...">
//                                     <div class="card-body">
//                                         <h5 class="card-title">title</h5>
//                                         <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
//                                     </div>
//                                 </div>
//                             </div>
// HTML;
//                         }
//                         echo <<<HTML
//                         <div class="itemLink text-end p-2">
//                             <a href="news.php" class="btn btn-primary">看更多
//                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
//                                     class="bi bi-caret-right-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
//                                     <path
//                                         d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z" />
//                                 </svg>
//                             </a>
//                         </div>
// HTML;
                
//                    }else{
//                     echo "<div class='col-12 showError'>出現錯誤，暫時無法顯示😥</div>";
//                    }
                ?>
                <div class="col-6 col-lg-3">
                    <a href="" class="card">
                        <div id="itemCarousel" class="w-100 carousel carousel-dark slide card-img-top" data-bs-ride="carousel" data-bs-interval="false">
                            <div class="carousel-inner">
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
                            <button class="carousel-control-prev" type="button" data-bs-target="#itemCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#itemCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                        <div class="card-body">
                            <h4 class="card-title fw-bold">title</h4>
                            <div class="card-text">
                                <p>NT $100</p>
                                <div class="d-flex justify-content-between align-items-stretch">
                                    <button class="btn btn-primary cart">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart2" viewBox="0 0 16 16">
                                        <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0"/>
                                        </svg>
                                    </button>
                                    <div class="heart">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="#bababa" class="bi bi-heart-fill h-100" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>

                </div>
            </div>
        </div>
    </div>
    <?php 
        include_once("share/footer.php");
    ?>
    <script src="assets/bootstrap5_js/bootstrap.min.js"></script>
    <script src="assets/bootstrap5_js/popper.min.js"></script>
    <script src="assets/javascript.js"></script>
</body>

</html>