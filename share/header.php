<!--回到頂端-->
<div class="position-relative">
    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#543c26" class="bi bi-cloud-fill position-fixed" viewBox="0 0 16 16" style="display:none;z-index:1080">
        <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383"/>
    </svg>
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ebe1d6" class="bi bi-chevron-up position-fixed" viewBox="0 0 16 16" style="display:none;z-index:1080">
        <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708z"/>
    </svg>
    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#543c26" class="bi bi-airplane-fill position-fixed" viewBox="0 0 16 16" style="display:none;z-index:1050">
        <path d="M6.428 1.151C6.708.591 7.213 0 8 0s1.292.592 1.572 1.151C9.861 1.73 10 2.431 10 3v3.691l5.17 2.585a1.5 1.5 0 0 1 .83 1.342V12a.5.5 0 0 1-.582.493l-5.507-.918-.375 2.253 1.318 1.318A.5.5 0 0 1 10.5 16h-5a.5.5 0 0 1-.354-.854l1.319-1.318-.376-2.253-5.507.918A.5.5 0 0 1 0 12v-1.382a1.5 1.5 0 0 1 .83-1.342L6 6.691V3c0-.568.14-1.271.428-1.849"/>
    </svg>
</div>
<!--導覽列-->
<nav class="navbar opa navbar-expand-md position-fixed navbar-light  w-100 top-0 rounded-2" style="z-index: 1080;padding-bottom: 2rem;padding-top: 2rem;">
    <div class="container-fluid d-flex">
        <a class="navbar-brand logo" href="index.php">
            <img src="image/shop/logo.png" class="img-fluid d-inline-block" alt="logo" style="width:75px;">
            <span class="h3 secondaryText my-auto">快樂羊烘焙屋</span>
        </a>
        <button type="button" class="btn-primary rounded-3 navbar-toggler secondaryColor" data-bs-toggle="collapse" data-bs-target="#navbar">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#ebe1d6" class="bi bi-list"
                    viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                    <path fill-rule="evenodd"
                        d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5" />
                </svg>
        </button>
        <div class="collapse navbar-collapse" id="navbar">
            <div class="d-flex flex-column flex-grow-1 text-end">
                <ul class="nav nav-pills d-flex justify-content-end pt-lg-0">
                    <!--搜尋鍵-->
                    <li class="nav-item nav-link-search mt-1">
                        <button type="button" class="nav-link d-flex" data-bs-toggle="modal" data-bs-target="#popsearch">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                            </svg>
                            <span class="search secondaryBack d-inline-block rounded-pill" style="height:1.2em;opacity:0.4;"></span>
                        </button>                            
                    </li>
                    <!--購物車-->
                    <li class="nav-item position-relative mx-1">
                        <a class="nav-link" href="<?php echo (isset($_COOKIE['login']) && $_COOKIE['login']==1)?"pay_cart.php":"login.php" ?>">             
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart" viewBox="0 0 16 16">
                                <path
                                    d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                            </svg>

                            <?php 
                                if(isset($_COOKIE['login']) && $_COOKIE['login']==1){
                                    echo "<span class=\"rounded-pill cartLabel text-center\">";
                                    if(isset($_SESSION['cart'])){
                                        $total=0;
                                        foreach(array_keys($_SESSION['cart']) as $x){
                                            foreach(array_keys($_SESSION['cart'][$x]) as $y){
                                                $total += (int)$_SESSION['cart'][$x][$y]['num'];
                                            }
                                        }
                                        echo $total;
                                    }else{
                                        echo 0;
                                    }
                                    echo "</span>";
                                }
                            ?>
                        </a>
                    </li>
                    <!--會員專區/登入-->
                    <li class="nav-item">
                        <a class="nav-link" href="check.php?type=login">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-person" viewBox="0 0 16 16">
                                <path
                                    d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                            </svg>
                        </a>
                    </li>
                </ul>
                <ul id="service" class="nav d-flex flex-column flex-md-row justify-content-end align-items-center text-center">
                    <li class="nav-item text-center d-flex flex-column justify-content-end align-items-center">
                        <a class="text-decoration-none secondaryText fw-bold" href="news.php"><h4>最新消息</h4></a>
                            <span class="span secondaryBack my-1 rounded-pill d-none d-md-block" style="height:0.15em;"></span>
                            <span class="secondaryBack my-1 rounded-pill d-md-none" style="width:20em;height:0.15em;"></span>
                    </li>
                    <li class="nav-item text-center d-flex flex-column justify-content-end align-items-center">
                        <a class="text-decoration-none secondaryText fw-bold" href="product_set.php"><h4>所有商品</h4></a>
                        <span class="span secondaryBack my-1 rounded-pill d-none d-md-block" style="height:0.15em;"></span>
                        <span class="secondaryBack my-1 rounded-pill d-md-none" style="width:20em;height:0.15em;"></span> 
                    </li>                       
                    <li class="nav-item text-center d-flex flex-column justify-content-end align-items-center">
                        <a class="text-decoration-none secondaryText fw-bold" href="shopping_note.php"><h4>購物須知</h4></a>
                        <span class="span secondaryBack my-1 rounded-pill d-none d-md-block" style="height:0.15em;"></span>
                        <span class="secondaryBack my-1 rounded-pill d-md-none" style="width:20em;height:0.15em;"></span>                        
                    </li>
                    <li class="nav-item text-center d-flex flex-column justify-content-end align-items-center">
                        <a class="text-decoration-none secondaryText fw-bold" href="shop_info.php"><h4>本店資訊</h4></a>
                        <span class="span secondaryBack my-1 rounded-pill d-none d-md-block" style="height:0.15em;"></span>
                        <span class="secondaryBack my-1 rounded-pill d-md-none" style="width:20em;height:0.15em;"></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
<!--導覽列-搜尋欄-->
<div class="modal fade" id="popsearch" tabindex="-1" aria-hidden="true" style="z-index: 1079;opacity:0.6;background-color:#000;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="text-center secondaryText h3 mb-2">哈囉 今天想找點什麼 ?</div> 
            <form action="product_set.php" class="d-flex justify-content-center align-items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#ebe1d6" class="bi bi-search me-2" viewBox="0 0 16 16">
                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                </svg>
                <input autofocus name="search_words" type="text" class="form-control border-bottom border-3" style="background-color: rgba(0,0,0,0);">
            </form>
        </div>
    </div>
</div>
<div class="coverNav invisible vw-100 vh-100" style="z-index: 1050;"></div>
