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
    <!--導覽列-->
    <?php include("share/header.php"); ?>
    <!--麵包屑-->
    <!-- <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="pad p-md-5 p-4 primaryText">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none primaryText">首頁</a></li>
            <li class="breadcrumb-item" aria-current="page">類別商品</li>
        </ol>
    </nav>         -->
    <!--門市資訊-->
    <!--關於我們-->
    <div class="container" style="margin-top:12rem;">
        <div class="mb-5 titlefont fw-bold primaryText">
            關於我們
            <div class="secondaryBack span" style="width:0px;height:0.3em;"></div>
        </div>
        <div class="row">
            <!--品牌-->
            <div class="col-12 col-lg-4 text-center">
                <img src="image/shop/logo.png" alt="">
            </div>
            <div class="col-12 col-lg-8 my-3">
                <h3 class="fw-bold my-3">品牌理念｜用心選材，用愛烘焙</h3>
                <p class="h5 p-2">從一份對烘焙的熱愛開始，我們決定親自嚴格把關每一項材料，只為提供給大家最安心、
                    最值得信賴的選擇。「用心選材 用愛烘焙」，不只是一句口號，更是我們十年來始終如一的堅持。<br><br>
                    我們相信，好的烘焙來自於好的原料。因此，我們不追求低價，只選擇我們真正信任的供應商與產品，
                    每一批材料都經過挑選與測試，確保品質、安全與穩定性。<br><br>
                    不論你是剛起步的新手，還是經驗豐富的烘焙職人，在這裡，你都能找到值得信賴的材料與支持。
                    我們期望，這不只是一間材料行，更是一個讓烘焙變得溫暖、安心、有溫度的起點。
                </p>
            </div>
        
            <!--店鋪資訊-->
            <div class="col-12 col-lg-4 text-center order-lg-1 my-3">
                <img src="image/shop/enviroment.jpg" alt="" class="img-fluid w-100 h-100 p-1" style="object-fit: cover;opacity:0.9;">
            </div>
            <div class="col-12 col-lg-8 my-3 order-lg-0">
                <h3 class="fw-bold my-3">店鋪資訊｜</h3>
                <ul class="list-unstyled h5 p-2">
                    <li class="my-2">
                        <div class="row">
                            <div class="col-3">店鋪地址</div>  
                            <div class="col-9">台中市鳳合區</div>
                        </div>
                    </li>
                    <li class="my-2">
                        <div class="row">
                            <div class="col-3">營業時間</div>  
                            <div class="col-9">台中市鳳合區</div>
                        </div>
                    </li>
                    <li class="my-2">
                        <div class="row">
                            <div class="col-3">連絡電話</div>  
                            <div class="col-9">台中市鳳合區</div>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-lg-4 text-center">
                <img src="image/shop/enviroment.jpg" alt="" class="img-fluid w-100 h-100 p-1" style="object-fit: cover;">
            </div>
            <div class="col-12 col-lg-8 my-3">
                <h3 class="fw-bold my-3">聯絡客服｜</h3>
                <ul class="list-unstyled h5 p-2">
                    <li class="my-2">
                        <div class="row">
                            <div class="col-3">營業時間</div>  
                            <div class="col-9">台中市鳳合區</div>
                        </div>
                    </li>
                    <li class="my-2">
                        <div class="row">
                            <div class="col-3">連絡電話</div>  
                            <div class="col-9">台中市鳳合區</div>
                        </div>
                    </li>
                </ul>
            </div>
        </div> 
    </div>
    

    <!--頁尾-->
    <?php include("share/footer.php"); ?>
        






    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
</body>
</html>



