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
    <title>News</title>
    <link rel="icon" type="image/x-icon" href="assets/img/shop/webIcon.jpg">
</head>


<body>
    <?php 
        function e($str){
            return nl2br(htmlspecialchars($str, ENT_QUOTES, 'UTF-8'));
        }
        include_once("share/header.php");
        if(isset($_GET["index"]) && !empty($_GET["index"])){
            $id= $_GET["index"];
        }else{
            $id= NULL;
            echo "<div class='mx-5 my-3 pt-5'>
                    <h1 class='fw-bold mx-3'>最新消息</h1>
                    <div class='mx-3 animation'></div>
                </div>";
        }
    ?>

    <div class="container py-5">
        <div class="row align-items-stretch">
        <?php
            $link= new mysqli('localhost','root','','shop_info',3306);
            $link->set_charset('utf8mb4');
            if($id!=NULL){
                $stmt= $link->prepare("SELECT * FROM news WHERE id=?");
                $stmt->bind_param('s',$id);
                $stmt->execute();
                $result= $stmt->get_result();
                while($item= $result->fetch_assoc()){
                    $title= e($item['title']);
                    $hashtag= e($item['hashtag']);
                    $content= e($item['content']);
                    $img= e($item['img_path']);
                    $time= mb_substr(e($item['updated_time']),0,10);
                    echo <<<HTML
                    <div class="col-12 col-lg-7 order-1 order-lg-0 mt-5 newsText">
                        <div class="h-100 d-flex flex-column justify-content-between m-2"> 
                            <div>
                                <h3 class="fw-bold mb-3">$title</h3>
                                <span class="p-1 fw-bold hashtag">$hashtag</span>
                            </div>
                            <p class="fs-5 border-start border-4 px-2 py-1 my-2">$content</p>
                            <p class="text-end initialism text-muted">$time 發布</p>                            
                        </div>
                    </div>
                    <div class="col-12 col-lg-5 order-0 order-lg-1 mt-5">
                        <img src="$img" alt="{$title}圖片" class="img-fluid w-100 h-100">
                    </div>
HTML;
                }
            }else{
                $result= $link->query("SELECT * FROM `news` WHERE state='專頁顯示' OR state='首頁與專頁顯示'");
                while($item= $result->fetch_assoc()){
                    $id= $item['id'];
                    $title= e($item['title']);
                    $hashtag= e($item['hashtag']);
                    $content= mb_substr(e($item['content']),0,18);
                    $img= e($item['img_path']);
                    $time= mb_substr(e($item['updated_time']),0,10);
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
            }
        ?>
        </div>
    </div>
    
    
    <script src="assets/bootstrap5_js/bootstrap.min.js"></script>
    <script src="assets/bootstrap5_js/popper.min.js"></script>
    <script src="assets/javascript.js"></script>
</body>
</html>