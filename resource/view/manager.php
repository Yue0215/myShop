
<!--內容-->
    <!-- <div class="card bg-dark text-white pad pt-lg-1 coverNoShow">
        <div class="padTop"></div>
        <img src="image/web_design/member.jpg" class="card-img" alt="..." style="opacity: 0.6;">
        <div class="card-img-overlay d-flex justify-content-center align-items-center">
            <p class="titleLogin">管理者介面</p>
        </div>
    </div> -->
    <!--麵包屑-->
    <!-- <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="p-md-5 p-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">首頁</a></li>
            <li class="breadcrumb-item" aria-current="page">類別商品</li>
            <li class="d-inline-block ms-auto">
                <a href="check.php?type=login&logout=1" class="text-decoration-none rounded-3 p-1 mt-1 h3" style="width:5em;height:1.5em;">登出</a>
            </li>
        </ol> -->
        <!-- <div class="w-100 text-end d-inline-block">
            <a href="check.php?logout=1" class="text-decoration-none rounded-3 p-1 h3" style="width:5em;height:1.5em;">登出</a>
        </div> -->
    <!-- </nav> -->
    <?php
        // $link = mysqli_connect('localhost', 'root', '', 'group_23', '3306');
        // mysqli_query($link, 'SET CHARACTER SET utf8');
        // mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
    ?>

<main>
    <!--網站資料-->
    <div class="container-md mt-3">
        <div class="row justify-content-center mb-3 mt-lg-4">
            <!--頭貼-->
            <div class="mx-0 my-5 pt-3">
                <h1 class="fw-bold mx-3">系統管理</h1>
                <div class="mx-3 titleAnimation managerTitle"></div>
            </div>
            <div class="col-12 rounded-2 px-0 mt-4">
                <ul class="nav nav-pills nav-fill m-1" role="tablist">
                    <li class="nav-item text-center">
                        <h2 class="my-auto fs-4 w-100"><button class="w-100 nav-link active" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#shopInfo1" aria-controls="會員管理" aria-selected="true">會員管理</button></h2>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <h2 class="my-auto fs-4 w-100"><button class="w-100 nav-link" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#shopInfo2" aria-controls="商品管理" aria-selected="false">商品管理</button></h2>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <h2 class="my-auto fs-4 w-100"><button class="w-100 nav-link" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#shopInfo3" aria-controls="公告管理" aria-selected="false">公告管理</button></h2>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <h2 class="my-auto fs-4 w-100"><button class="w-100 nav-link" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#shopInfo4" aria-controls="訂單管理" aria-selected="false">訂單管理</button></h2>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <h2 class="my-auto fs-4 w-100"><button class="w-100 nav-link" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#shopInfo5" aria-controls="會員反饋" aria-selected="false">會員反饋</button></h2>
                        <div class="navdash mx-auto"></div>
                    </li>
                </ul>
                <div class="tab-content mt-3 px-3">
                    <!--會員管理-->
                    <div class="tab-pane show active" id="shopInfo1" role="tabpanel">
                        <div class="card-body mx-2 p-0">
                            <!--搜尋、篩選-->
                            <div class="my-3 w-100 d-flex justify-content-end">
                                <!--排序-->
                                <div class="dropdown">
                                    <button class="btn dropdown-toggle px-1" type="button" id="itemSortter" data-bs-toggle="dropdown" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="color-mix(in srgb,var(--primaryColor) 80%,gray 20%)" class="bi bi-sort-down" viewBox="0 0 16 16">
                                        <path d="M3.5 2.5a.5.5 0 0 0-1 0v8.793l-1.146-1.147a.5.5 0 0 0-.708.708l2 1.999.007.007a.497.497 0 0 0 .7-.006l2-2a.5.5 0 0 0-.707-.708L3.5 11.293zm3.5 1a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5M7.5 6a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1z"/>
                                        </svg>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="itemSortter">
                                        <?php
                                            $sort= ($_GET['sort'])??'';
                                            foreach(PRODUCTS_SORT_BY as $k=>$v){
                                                $isActive= ($k===$sort)?' active':'';
                                                echo "<li class='p-0'>
                                                        <button type='button' class='btn dropdown-item w-100 h-100 fs-5$isActive' data-action='sortProducts' data-sort='$k'>
                                                            $v
                                                        </button>
                                                    </li>";
                                            }
                                        ?>
                                    </ul>
                                </div>
                                <!--篩選-->
                                <div class="dropdown">
                                    <button class="btn dropdown-toggle px-1" type="button" id="itemFilter" data-bs-toggle="dropdown" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="color-mix(in srgb,var(--primaryColor) 80%,gray 20%)" class="bi bi-funnel-fill" viewBox="0 0 16 16">
                                        <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.128.334L10 8.692V13.5a.5.5 0 0 1-.342.474l-3 1A.5.5 0 0 1 6 14.5V8.692L1.628 3.834A.5.5 0 0 1 1.5 3.5z"/>
                                        </svg>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="itemFilter">
                                        <!-- 指定價格區間 -->
                                        <li class="p-0">
                                            <div class="dropdown-item filter">
                                                <p class="fs-5 mb-0">指定價格區間</p>
                                                <form class="d-flex justify-content-around align-items-center">
                                                    <input type="number" class="form-control" name="minPrice" id="minPrice" style="width:8rem;height:2rem;"> ~ 
                                                    <input type="number" class="form-control" name="maxPrice" id="maxPrice" style="width:8rem;height:2rem;">
                                                    <button type="button" class="btn btn-secondary ms-1" data-action="filterProducts" data-filter="priceRange">
                                                        go
                                                    </button>
                                                </form>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="row row-cols-2 row-cols-lg-4 g-2">
                            <?php 
                                foreach($members as $member){
                                    $id= $member->get('id');
                                    $img= (!empty($member->get('img'))? MEMBER_IMG_PATH.$member->get('img') : DEFAULT_MEMBER_IMG);
                                    $account= $member->get('account');
                                    $status= $member->get('status')==='使用中';
                                    $borderColor= ($status)?' border-primary':($member->get('status')==='已停權'?' border-secondary':' border-danger');
                                    // $borderColor= ($status)?' border-primary':' border-secondary';
                                    require BASE_PATH.'/resource/view/component/managerView/memberCardCover.php';
                                }
                                require_once BASE_PATH.'/resource/view/component/managerView/manageMemberAccount.php';
                            ?>
                            </div>
                            <div class="row row-cols-2 row-cols-lg-4 g-2 mt-5">
                                <div class="col">
                                    <!-- <h3 class="priText fw-bold">已註銷帳號</h3> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--商品管理-->
                    <div class="tab-pane" id="shopInfo2" role="tabpanel">
                        <div class="card-body">
                            <div class="row row-cols-2 row-cols-lg-4 g-2">
                            <?php 
                                foreach($productCards as $productCard){
                                    // var_dump($member);
                                    $id= $productCard->get('id');
                                    $name= $productCard->get('name');
                                    $img= (!empty($productCard->get('imgs'))? PRODUCT_IMG_PATH.$productCard->get('imgs')[0] : NOIMG_IMG_PATH);
                                    // $status= $productCard->get('status');
                                    $borderColor= ($productCard->get('status')==='上架中'?' border-primary':' border-secondary');
                                    // $options= $productCard->get('productOptions');
                                    // $priceRange= implode('-',$productCard->get('priceRange'));
                                    require BASE_PATH.'/resource/view/component/managerView/productCardCover.php';
                                }
                                require BASE_PATH.'/resource/view/component/managerView/manageProduct.php';
                            ?>
                            </div>
                        </div>
                    </div>

                    <!--公告管理-->
                    <div class="tab-pane" id="shopInfo3" role="tabpanel">
                        <div class="card-body">
                            
                            <div class="row row-cols-1 row-cols-lg-3 g-3">
                            <?php 
                                foreach($newsList as $news){
                                    // var_dump($member);
                                    $id= $news->get('id');
                                    $title= $news->get('title');
                                    $img= (!empty($news->get('img'))? NEWS_IMG_PATH.$news->get('img') : NOIMG_IMG_PATH);
                                    // $status= $productCard->get('status');
                                    $borderColor= ($productCard->get('status')==='上架中'?' border-primary':' border-secondary');
                                    // $options= $productCard->get('productOptions');
                                    // $priceRange= implode('-',$productCard->get('priceRange'));
                                    require BASE_PATH.'/resource/view/component/managerView/newsCardCover.php';
                                }
                                // require BASE_PATH.'/resource/view/component/managerView/manageProduct.php';
                            ?>
                            </div>
                            
                        </div>
                    </div>
                    
                                    
                    <!--訂單管理-->
                    <div class="tab-pane" id="shopInfo4" role="tabpanel">
                        <div class="card-body">
                            <p class="card-text text-center">
                                訂單管理
                            </p>
                    </div>
                    <!--會員反饋-->
                    <div class="tab-pane" id="shopInfo5" role="tabpanel">
                        <div class="card-body">
                            <p class="card-text text-center h5">
                                功能仍待開發中🥲
                            </p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <div class="w-100 text-center">
        <button type="button" class="btn btn-primary fw-bold fs-5" data-action="logout">logout</button>
    </div>
</main>
