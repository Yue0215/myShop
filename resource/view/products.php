<nav aria-label="breadcrumb">
    <ol class="breadcrumb mx-2">
        <li class="breadcrumb-item"><a href="<?=BASE_URL?>/home">Home</a></li>
        <li class="breadcrumb-item active" aria-current="/page">Products</li>
    </ol>
</nav>
<main class="container my-3">
<!--分類選項-->
    <div class="row">
        <div class="d-none d-lg-block col-3 mt-3">
            <ul class="list-group">
                <?php
                    foreach(PRODUCT_CLASS as $c){
                        $href= ($c==='全部商品'?BASE_URL.'/products':BASE_URL."/products?category=$c");
                        $status= ($c===$title?' active':'');
                        echo "<li class='list-group-item classSet p-0$status'>
                                <a href='$href' class='d-inline-block w-100 p-2 ps-4 fs-5 fw-bold'>
                                    $c
                                </a>
                            </li>";
                    }
                ?>
            </ul>
        </div>
        <!--商品清單-->
        <div class="col-12 col-lg-9">
            <div class="products">
                <h1 id="title" class="text-center fs-2 fw-bold priText"><?=$title?></h1>
                <!--搜尋框、篩選器-->
                <div class="my-1 d-flex justify-content-end">
                    <!--排序-->
                    <div class="dropdown">
                        <button class="btn dropdown-toggle px-1" type="button" id="itemSortter" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="color-mix(in srgb,var(--primaryColor) 80%,gray 20%)" class="bi bi-sort-down" viewBox="0 0 16 16">
                            <path d="M3.5 2.5a.5.5 0 0 0-1 0v8.793l-1.146-1.147a.5.5 0 0 0-.708.708l2 1.999.007.007a.497.497 0 0 0 .7-.006l2-2a.5.5 0 0 0-.707-.708L3.5 11.293zm3.5 1a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5M7.5 6a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1z"/>
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="itemSortter">
                            <?php
                                $sortby= ($_GET['sortby'])??'';
                                foreach(PRODUCTS_SORT_BY as $k=>$v){
                                    $isActive= ($k===$sortby)?' active':'';
                                    echo "<li class='p-0'>
                                            <button type='button' class='btn dropdown-item w-100 h-100 fs-5$isActive' data-action='sortProducts' data-sortby='$k'>
                                                $v
                                            </button>
                                        </li>";
                                }
                            ?>
                        </ul>
                    </div>
                    <!--篩選-->
                    <div class="dropdown">
                        <button class="btn dropdown-toggle px-1" type="button" id="itemFilter" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="color-mix(in srgb,var(--primaryColor) 80%,gray 20%)" class="bi bi-funnel-fill" viewBox="0 0 16 16">
                            <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.128.334L10 8.692V13.5a.5.5 0 0 1-.342.474l-3 1A.5.5 0 0 1 6 14.5V8.692L1.628 3.834A.5.5 0 0 1 1.5 3.5z"/>
                            </svg>
                        </button>
                        <div class="dropdown-menu">
                            <?php
                                $minPrice= $_GET['minPrice']??'';
                                $maxPrice= $_GET['maxPrice']??'';
                            ?>
                            <form class="itemFilter">
                                <div>
                                    <p class="fs-5 mb-1 ps-3 priText">指定價格區間</p>
                                    <div class="input-group px-4 mb-3">
                                        <span class="input-group-text"> $ </span>
                                        <input type="number" id="minPrice" class="form-control" name="minPrice" min="0" value="<?=$minPrice?>">
                                        <span class="input-group-text"> ~  $ </span>
                                        <input type="number" id="maxPrice" class="form-control" name="maxPrice" value="<?=$maxPrice?>">
                                    </div>
                                </div>
                                <div class="w-100 px-2 text-end">
                                    <button type="button" class="btn btn-primary ms-1" data-action="filterProducts" data-filter="priceRange" disabled>
                                        go
                                    </button>
                                </div>
                            </form>
                        </div>
                        <!-- <ul class="dropdown-menu" aria-labelledby="itemFilter">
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
                        </ul> -->
                    </div>
                    <!--搜尋-->
                    <div id="productsSearchCollapse" class="collapse collapse-horizontal<?=(isset($_GET['search'])?' show':'')?>">
                        <form id="productsSearch" class="d-flex justify-content-center">
                            <div class="m-1 position-relative">
                                <input name="search" id="search" type="text" class="form-control" autocomplete="on" value="<?=$_GET['search']??''?>" placeholder="輸入產品關鍵字">
                                <button type="button" id="searchReset" class="btn position-absolute top-50 end-0 translate-middle-y" data-action="searchReset">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#c4c0bc" class="bi bi-x-circle" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                    <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                    <button type="button" class="btn ps-0 <?=(isset($_GET['search'])?'':' collapsed')?>" data-bs-toggle="collapse" data-bs-target="#productsSearchCollapse" aria-expanded="false" aria-controls="productsSearchCollapse">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="var(--primaryColor)" class="bi bi-search" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                        </svg>
                    </button>
                </div>                
                <!--商品-->
                <div class="container">
                    <!-- <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 mt-2 mb-5"> -->
                    <?php
                        if(!empty($productCards)){
                            echo "<div class='row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 mt-2 mb-5'>";
                            foreach($productCards as $productCard){
                                require BASE_PATH.'/resource/view/component/productCard.php';
                            }
                            require_once BASE_PATH.'/resource/view/component/pageLink.php';
                        }else{
                            echo "<div class='row'>
                                    <div class='col-12 text-center'>
                                        <h2 class='priText my-5'>沒有商品</h2>
                                    </div>
                                </div>";
                        }
                        
                    ?>
                
                </div>
            </div>
        </div>
    </div>
</main>