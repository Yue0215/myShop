<?php
    use Http\Session;
    // include_once("state.php");
    // if(!isset($_COOKIE['savedItems'])){
    //     setcookie('savedItems','[]', time()+60*60*24*30, path:'/', httponly:true);
    //     setcookie('savedExpires',time()+60*60*24*30, time()+60*60*24*30, path:'/', httponly:true);
    //     setcookie('from','navbar');
    // }
?>
<!--回到頂端-->
<!-- <div class="position-relative">
    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#543c26" class="bi bi-cloud-fill position-fixed toTop" viewBox="0 0 16 16">
        <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383"/>
    </svg>
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ebe1d6" class="bi bi-chevron-up position-fixed toTop" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708z"/>
    </svg>
    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#543c26" class="bi bi-airplane-fill position-fixed toTop" viewBox="0 0 16 16">
        <path d="M6.428 1.151C6.708.591 7.213 0 8 0s1.292.592 1.572 1.151C9.861 1.73 10 2.431 10 3v3.691l5.17 2.585a1.5 1.5 0 0 1 .83 1.342V12a.5.5 0 0 1-.582.493l-5.507-.918-.375 2.253 1.318 1.318A.5.5 0 0 1 10.5 16h-5a.5.5 0 0 1-.354-.854l1.319-1.318-.376-2.253-5.507.918A.5.5 0 0 1 0 12v-1.382a1.5 1.5 0 0 1 .83-1.342L6 6.691V3c0-.568.14-1.271.428-1.849"/>
    </svg>
</div> -->

<!--導覽列-->
<nav id="navbar" class="navbar navbar-expand-lg position-fixed navbar-light w-100 top-0">
    <div class="container-fluid d-flex">
        <a class="navbar-brand" href="<?=BASE_URL?>/home">
            <img src="<?=ASSETS_BASE_PATH?>img/shop/logo.jpg" class="d-inline-block logoImg" alt="logo">
            <span class="h3 my-auto secText">快樂羊烘焙屋</span>
        </a>
        <button type="button" class="btn-primary rounded-3 navbar-toggler" data-bs-toggle="collapse" data-bs-target="#chooseList" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#ebe1d6" class="bi bi-list"
                    viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                    <path fill-rule="evenodd"
                        d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5" />
                </svg>
        </button>
        
        <div class="navbar-collapse collapse w-100" id="chooseList">
            <div class="d-flex flex-column flex-grow-1 text-end">
                <ul class="nav nav-pills d-flex justify-content-around justify-content-lg-end m-2 pt-lg-0">
                    <!--搜尋鍵-->
                    <li class="nav-item nav-link-search mt-1 hoverIcon">
                        <button type="button" class="nav-link d-flex" id=searchBtn data-bs-toggle="modal" data-bs-target="#popSearch" data-action="navSearch">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                            </svg>
                            <span class="search d-inline-block rounded-pill"></span>

                        </button>                            
                    </li>
                    <!--購物車-->
                    <li class="nav-item position-relative mx-1 hoverIcon">
                        <button type="button" id="cartBtn" class="nav-link" data-action="navCart">
                            <div id="cartNum" class="text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ebe1d6" class="bi bi-circle-fill position-absolute" viewBox="0 0 16 16">
                                <circle cx="8" cy="8" r="8"/>
                                </svg>
                                <?php 
                                    $cn= ((Session::get('cartItems')!==null)? count(Session::get('cartItems')) : 0);
                                    echo "<data class='priText position-absolute' value='$cn'>$cn</data>";
                                ?> 
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-cart" viewBox="0 0 16 16">
                                <path
                                    d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                            </svg>
                        </button>
                    </li>
                    <!--會員專區/登入-->
                    <li class="nav-item hoverIcon">
                        <button type="button" class="nav-link" data-action="navMember">
                        <?php 
                            // if(Session::get('state')===true){
                            //     echo "<a href='".BASE_URL."member' class='nav-link'>";
                            // }else{
                            //     echo "<a href='".BASE_URL."auth' class='nav-link'>";
                            // }
                        ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ebe1d6" class="bi bi-person" viewBox="0 0 16 16">
                                <path
                                    d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                            </svg>
                        </button>
                    </li>
                </ul>
                <ul id="service" class="nav d-flex flex-column flex-lg-row justify-content-end align-items-center text-center">
                    <li class="nav-item text-center d-flex flex-column justify-content-end align-items-center my-3 my-lg-0 me-lg-3 hoverRect">
                        <a href="<?=BASE_URL?>/news" class="text-decoration-none"><p class="secText mb-2 m-lg-3 fs-4">最新消息</p></a>
                    </li>
                    <!--商品類別-->
                    <li class="nav-item text-center d-flex flex-column justify-content-end align-items-center my-3 my-lg-0 me-lg-3">
                        <div class="dropdown">
                            <button class="btn secText m-0 p-0" type="button" id="menuBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                <p class="mb-2 m-lg-3 fs-4 secText">商品類別
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ebe1d6" class="bi bi-caret-down-fill" viewBox="0 0 16 16">
                                    <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
                                    </svg>
                                </p>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="menuBtn">
                            <?php 
                                $class= ['全部商品', '烘焙用粉', '烘焙用糖', '乳製品', '巧克力', '其他烘焙原料', '食品添加劑','烘焙工具','烘焙模具','包裝材料'];
                                foreach($class as $c){
                                    echo "<li class='m-1'>
                                        <a class='dropdown-item' href='".BASE_URL."/products?class=$c'>$c</a>
                                    </li>";                       
                                }
                            ?>
                            </ul>
                        </div>
                    </li>        
                    <li class="nav-item text-center d-flex flex-column justify-content-end align-items-center my-3 my-lg-0 me-lg-3 hoverRect">
                        <a href="<?=BASE_URL?>/note" class="text-decoration-none"><p class="secText mb-2 m-lg-3 fs-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-stars align-baseline" viewBox="0 0 16 18">
                            <path d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"></path>
                            </svg>購物須知
                        </p></a>
                    </li>
                    <li class="nav-item text-center d-flex flex-column justify-content-end align-items-center mt-3 mb-4 my-lg-0 mb-lg-0 me-lg-3 hoverRect">
                        <a href="<?=BASE_URL?>/shop_info" class="text-decoration-none"><p class="secText mb-2 m-lg-3 fs-4">關於我們</p></a>
                    </li>
                </ul>
            </div>
        </div>

        <!--導覽列-搜尋欄-->
        <div class="modal fade" id="popSearch" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="text-center h3 mb-2">哈囉，今天想找點什麼呢 ?</div> 
                        <form action="products/search" id="productsSearchPop" class="d-flex justify-content-center align-items-center">
                            <button type="submit" class="btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#ebe1d6" class="bi bi-search me-2" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                                </svg>
                            </button>
                            <div class="m-1 position-relative">
                                <input autofocus name="search" type="text" class="form-control" autocomplete="on">
                                <button type="reset" id="resetBtn" class="btn position-absolute top-50 translate-middle">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#c4c0bc" class="bi bi-x-circle" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                    <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
<div class="topSpace"></div>
