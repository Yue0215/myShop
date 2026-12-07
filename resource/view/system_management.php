<nav aria-label="breadcrumb">
    <ol class="breadcrumb mx-2 fs-5">
        <li class="breadcrumb-item"><a href="<?=BASE_URL?>/manager">Manager</a></li>
        <li class="breadcrumb-item active" aria-current="page">System Management</li>
    </ol>
</nav>
<main>
    <!--網站資料-->
    <div class="container-md mt-3">
        <div class="row justify-content-center mb-3 mt-lg-4">
            <!--頭貼-->
            <div class="mx-0 my-5 pt-3">
                <h1 class="fw-bold mx-3">系統管理</h1>
                <div class="mx-3 titleAnimation managerTitle"></div>
            </div>
            <div class="w-100">
                <ul class="list-group list-group-horizontal">
                <?php
                    foreach(['member'=>'會員','product'=>'商品','news'=>'公告','order'=>'訂單'] as $part=>$name){
                        $style= ($part===$editPart?'btn-primary" aria-selected="true':"");
                        $status= ($part===$editPart?' active':'');
                        $href= BASE_URL."/system_management?editPart=$part";
                        echo <<<HTML
                        <li class="list-group-item flex-fill px-2 border-0 rounded-3 text-center editPart$status">
                            <a href="$href" class="d-inline-block w-100 p-2 fs-4 fw-bold rounded-3">
                                $name
                            </a>
                        </li>
    HTML;
                    }
                ?>
                </ul>
            </div>
            <div class="mt-3 px-3">
                <!--搜尋、篩選-->
                <div class="my-3 w-100 d-flex justify-content-between">
                    <div>
                    <?php
                        if($editPart==='product'){
                            echo "<button type='button' class='btn btn-secondary fs-5 fw-bold' data-bs-toggle='modal' data-bs-target='#addProduct'>新增商品</button>";
                        }else if($editPart==='news'){
                            echo "<button type='button' class='btn btn-secondary fs-5 fw-bold' data-bs-toggle='modal' data-bs-target='#addNews'>新增公告</button>";
                        }
                    ?>
                    </div>
                    
                    <div class="d-flex">
                        <!--排序-->
                        <div class="dropdown">
                            <button class="btn dropdown-toggle px-1" type="button" id="itemSortter" data-bs-toggle="dropdown" aria-expanded="false">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="color-mix(in srgb,var(--primaryColor) 80%,gray 20%)" class="bi bi-sort-down" viewBox="0 0 16 16">
                                <path d="M3.5 2.5a.5.5 0 0 0-1 0v8.793l-1.146-1.147a.5.5 0 0 0-.708.708l2 1.999.007.007a.497.497 0 0 0 .7-.006l2-2a.5.5 0 0 0-.707-.708L3.5 11.293zm3.5 1a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5M7.5 6a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1z"/>
                                </svg>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="itemSortter">
                                <?php
                                    $sortBy= match($editPart??'member'){
                                        'member'=> ['timeNto'=>'時間-最近註冊','timeOtn'=>'時間-較早註冊'],
                                        'product'=> PRODUCTS_SORT_BY,
                                        'news'=> ['utimeNto'=>'時間-最近修改','ctimeNto'=>'時間-最近建立','ctimeOtn'=>'時間-較早建立','ltimeNto'=>'時間-最近發布','ltimeOtn'=>'時間-較早發布'],
                                        'order'=> []
                                    };
                                    // $sortAction= match($editPart){
                                    //     'member'=> 'sortMembers',
                                    //     'product'=> 'sortProducts',
                                    //     'news'=> 'sortNews',
                                    //     'order'=> 'sortOrders'
                                    // };
                                    // PRODUCTS_SORT_BY= ['timeNto'=>'時間-較新上市','priceLth'=>'價格-從低到高','priceHtl'=>'價格-從高到低'];
                                    $sortby= ($_GET['sortby'])??'';
                                    foreach($sortBy as $k=>$v){
                                        $isActive= ($k===$sortby)?' active':'';
                                        echo "<li class='p-0'>
                                                <button type='button' class='btn dropdown-item w-100 h-100 fs-5$isActive' data-action='sort' data-sortby='$k'>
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

                            
                                <!-- 指定價格區間 -->
                                <?php require_once BASE_PATH.'/resource/view/component/systemManagement/filterOption.php'; ?>
                            <!-- </form> -->
                        </div>
                    </div>
                </div>

                
                    
                    
                <?php 
                    if(empty($pageContent)){
                        echo "<div class='w-100 my-5 text-center fs-4 content'>無符合資料</div>";
                    }else{
                        $columnNum= ($editPart==='news'?"row-cols-1 row-cols-lg-3":"row-cols-2 row-cols-lg-4");
                        echo "<div class='row $columnNum g-2 content'>";
                        if($editPart==='member'){
                            foreach($pageContent as $member){
                                $id= $member->get('id');
                                $img= (!empty($member->get('img'))? MEMBER_IMG_PATH.$member->get('img') : DEFAULT_MEMBER_IMG);
                                $account= $member->get('account');
                                $status= $member->get('status')==='使用中';
                                $borderColor= ($status)?' border-primary':($member->get('status')==='已停權'?' border-secondary':' border-danger');
                                // $borderColor= ($status)?' border-primary':' border-secondary';
                                require BASE_PATH.'/resource/view/component/systemManagement/memberCardCover.php';
                            }
                            echo "</div>";
                            require_once BASE_PATH.'/resource/view/component/systemManagement/manageMemberAccount.php';
                        }else if($editPart==='product'){
                            foreach($pageContent as $productCard){
                                $id= $productCard->get('id');
                                $name= $productCard->get('name');
                                $img= (!empty($productCard->get('imgs'))? PRODUCT_IMG_PATH.$productCard->get('imgs')[0] : NOIMG_IMG_PATH);
                                $borderColor= ($productCard->get('status')==='上架中'?' border-primary':' border-secondary');
                                require BASE_PATH.'/resource/view/component/systemManagement/productCardCover.php';
                            }
                            echo "</div>";
                            require BASE_PATH.'/resource/view/component/systemManagement/manageProduct.php';
                        }else if($editPart==='news'){
                            foreach($pageContent as $news){
                                $id= $news->get('id');
                                $title= $news->get('title');
                                $img= (!empty($news->get('img'))? NEWS_IMG_PATH.$news->get('img') : NOIMG_IMG_PATH);
                                require BASE_PATH.'/resource/view/component/systemManagement/newsCardCover.php';
                            }
                            echo "</div>";
                            require BASE_PATH.'/resource/view/component/systemManagement/manageNews.php';
                        }else if($editPart==='order'){

                        }
                        echo "<template>";
                        require BASE_PATH."/resource/view/component/systemManagement/{$editPart}CardCover.php";
                        echo "</template>";
                    }
                ?>
                
            </div>
        </div>
    </div>
</main>
