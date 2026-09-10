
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
                <ul class="nav nav-pills nav-fill" role="tablist">
                    <li class="nav-item text-center">
                        <h2 class="my-auto fs-4 w-100"><button class="w-100 nav-link active" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#shopInfo1" aria-controls="會員管理" aria-selected="true">會員管理</button></h2>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <h2 class="my-auto fs-4 w-100"><button class="w-100 nav-link" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#shopInfo2" aria-controls="商品管理" aria-selected="false">商品管理</button></h2>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <h2 class="my-auto fs-4 w-100"><button class="w-100 nav-link" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#shopInfo3" aria-controls="訂單管理" aria-selected="false">訂單管理</button></h2>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <h2 class="my-auto fs-4 w-100"><button class="w-100 nav-link" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#shopInfo4" aria-controls="張貼公告" aria-selected="false">張貼公告</button></h2>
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
                            <p class="card-text">
                                <div class="row row-cols-2 row-cols-lg-4 g-2">
                                <?php 
                                    foreach($members as $member){
                                        // var_dump($member);
                                        $id= $member['id'];
                                        $img= ASSETS_BASE_PATH.$member['img_path'];
                                        $account= $member['account'];
                                        $status= $member['status']==='使用中';
                                        $borderColor= ($status)?' border-primary':($member['status']==='已停權'?' border-secondary':' border-danger');
                                        // $borderColor= ($status)?' border-primary':' border-secondary';
                                        require BASE_PATH.'/resource/view/component/managerView/memberCardCover.php';
                                    }

                                ?>
                                    <!-- 會員資料 -->
                                    <div class="modal fade" id="memberInfoDetail" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 p-2">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- 啟用 -->
                                    <div class="modal fade manageMemberAccount" id="activateMember" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <form class="px-3 py-4 border border-2 rounded-3">
                                                    <h2 class="text-center fw-bold priText mt-3 mb-4">啟用會員帳號</h2>
                                                    <!-- <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                                        <label for="managerAccountForAct" class="col-12 col-sm-3 form-label fs-4 fw-bold">帳號驗證: </label>
                                                        <div class="col-12 col-sm-8">
                                                            <input type="text" class="form-control" name="account" id="managerAccountForAct" placeholder="請輸入管理者帳號" required>
                                                            <div class="text-end prompt"></div>
                                                        </div>
                                                    </div> -->
                                                    <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                                        <label for="managerPasswordForAct" class="col-12 col-sm-3 form-label fs-4 fw-bold">密碼驗證: </label>
                                                        <div class="col-12 col-sm-8">
                                                            <input type="text" class="form-control" name="password" id="managerPasswordForAct" placeholder="請輸入管理者密碼" required>
                                                            <div class="text-end prompt"></div>
                                                        </div>
                                                    </div>
                                                    <div class="text-center border-0 modal-footer">
                                                        <button class="btn btn-primary me-4 py-2 px-4" data-action='activateAccount' data-memberid="">確認啟用</a>
                                                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#memberInfoDetail" data-memberid="">取消</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- 註銷 -->
                                    <div class="modal fade manageMemberAccount" id="deleteMember" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <form class="px-3 py-4 border border-2 rounded-3">
                                                    <h2 class="text-center fw-bold priText mt-3 mb-4">註銷會員帳號</h2>
                                                    <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                                        <label for="deleteReason" class="col-12 col-sm-3 form-label fs-4 fw-bold">註銷理由</label>
                                                        <div class="col-12 col-sm-8">
                                                            <textarea class="form-control" name="statusChangeReason" id="deleteReason" required></textarea>
                                                            <div class="text-end prompt"></div>
                                                        </div>
                                                    </div>
                                                    <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                                        <label for="managerPasswordForDel" class="col-12 col-sm-3 form-label fs-4 fw-bold">權限驗證: </label>
                                                        <div class="col-12 col-sm-8">
                                                            <input type="text" class="form-control" name="password" id="managerPasswordForDel" placeholder="請輸入管理者密碼" required>
                                                            <div class="text-end prompt"></div>
                                                        </div>
                                                    </div>
                                                    <div class="text-center border-0 modal-footer">
                                                        <button class="btn btn-primary me-4 py-2 px-4" data-action="deleteMember" data-memberid="">確認刪除</a>
                                                        <button type="button" class="btn btn-secondary py-2 px-4" data-bs-dismiss="modal">取消</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- 停權 -->
                                    <div class="modal fade manageMemberAccount" id="suspendMember" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <form class="px-3 py-4 border border-2 rounded-3">
                                                    <h2 class="text-center fw-bold priText mt-3 mb-4">會員帳號停權</h2>
                                                    <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                                        <label for="suspendReason" class="col-12 col-sm-3 form-label fs-4 fw-bold">停權理由</label>
                                                        <div class="col-12 col-sm-8">
                                                            <textarea class="form-control" name="statusChangeReason" id="suspendReason" required></textarea>
                                                            <div class="text-end prompt"></div>
                                                        </div>
                                                    </div>
                                                    <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                                        <label for="managerPasswordForSus" class="col-12 col-sm-3 form-label fs-4 fw-bold">權限驗證: </label>
                                                        <div class="col-12 col-sm-8">
                                                            <input type="text" class="form-control" name="password" id="managerPasswordForSus" placeholder="請輸入管理者密碼" required>
                                                            <div class="text-end prompt"></div>
                                                        </div>
                                                    </div>
                                                    <div class="text-center border-0 modal-footer">
                                                        <button class="btn btn-primary me-4 py-2 px-4" data-action="suspendMember" data-memberid="">確認停權</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#memberInfoDetail" data-memberid="">取消</a>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- 重設使用者密碼 -->
                                    <div class="modal fade manageMemberAccount" id="resetMemberPassword" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <form class="px-3 py-4 border border-2 rounded-3">
                                                    <h2 class="text-center fw-bold priText mt-3 mb-4">重設會員密碼</h2>
                                                    <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                                        <label for="newMemberPassword" class="col-12 col-sm-3 form-label fs-4 fw-bold">輸入新密碼: </label>
                                                        <div class="col-12 col-sm-8">
                                                            <input type="text" class="form-control" name="newMemberPassword" id="newMemberPassword" placeholder="請輸入新的會員密碼" minlength="8" required>
                                                            <div class="initialilg text-muted mt-1 ps-1">請至少使用8位字符</div>
                                                            <div class="text-end prompt"></div>
                                                        </div>
                                                    </div>
                                                    <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                                        <label for="managerPasswordForReset" class="col-12 col-sm-3 form-label fs-4 fw-bold">權限驗證: </label>
                                                        <div class="col-12 col-sm-8">
                                                            <input type="text" class="form-control" name="password" id="managerPasswordForReset" placeholder="請輸入管理者密碼" required>
                                                            <div class="text-end prompt"></div>
                                                        </div>
                                                    </div>
                                                    <div class="text-center border-0 modal-footer">
                                                        <button class="btn btn-primary me-4 py-2 px-4" data-action="resetMemberPassword" data-memberid="">確認重設並通知使用者</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#memberInfoDetail" data-memberid="">取消</a>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row row-cols-2 row-cols-lg-4 g-2 mt-5">
                                    <div class="col">
                                        <!-- <h3 class="priText fw-bold">已註銷帳號</h3> -->
                                    </div>
                                </div>
                            </p>
                        </div>
                    </div>
                    <div class="tab-pane" id="shopInfo2" role="tabpanel">
                        <div class="card-body">
                            <p class="card-text text-center">
                                <div class="row row-cols-2 row-cols-lg-4 g-2">
                                <?php 
                                    // foreach($products as $product){
                                    //     // var_dump($member);
                                    //     $id= $product['id'];
                                    //     $img= isset($member['img_path'])? ASSETS_BASE_PATH.$member['img_path']:'';
                                    //     $account= $product['account'];
                                    //     $status= $product['status']==='上架中';
                                    //     $borderColor= ($status)?' border-success':' border-danger';
                                    //     require BASE_PATH.'/resource/view/component/manageProductCardCover.php';
                                    // }

                                ?>
                                
                                    <!-- 商品資料 -->
                                    <!-- <div class="modal fade" id="ProductnfoDetail" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 p-2">
                                            </div>
                                        </div>
                                    </div> -->
                                    <!-- 刪除 -->
                                    <!-- <div class="modal fade" id="delProduct" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <form class="px-3 py-4 border border-2 rounded-3">
                                                    <h2 class="text-center fw-bold priText mt-3 mb-4">刪除會員帳號</h2>
                                                    <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                                        <label for="managerAccountForDel" class="col-12 col-sm-3 form-label fs-4 fw-bold">帳號驗證: </label>
                                                        <div class="col-12 col-sm-8">
                                                            <input type="text" class="form-control" name="account" id="managerAccountForDel" placeholder="請輸入管理者帳號" required>
                                                            <div class="text-end prompt"></div>
                                                        </div>
                                                    </div>
                                                    <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                                        <label for="managerPasswordForDel" class="col-12 col-sm-3 form-label fs-4 fw-bold">密碼驗證: </label>
                                                        <div class="col-12 col-sm-8">
                                                            <input type="text" class="form-control" name="password" id="managerPasswordForDel" placeholder="請輸入管理者密碼" required>
                                                            <div class="text-end prompt"></div>
                                                        </div> -->
                                                    <!-- </div>
                                                    <div class="text-center border-0 modal-footer">
                                                        <button class="btn btn-primary me-4 py-2 px-4" data-action="delAccount">確認刪除</a>
                                                        <button type="button" class="btn btn-secondary py-2 px-4" data-bs-dismiss="modal">取消</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </p>
                        </div>
                    </div>
                    <div class="tab-pane" id="shopInfo3" role="tabpanel">
                        <div class="card-body">
                            <p class="card-text text-center">
                                訂單管理
                            </p>
                        </div>
                    </div>
                    
                                    
                    <!--張貼公告-->
                    <div class="tab-pane" id="shopInfo4" role="tabpanel">
                        <div class="card-body">
                            <p class="card-text text-center">
                                <form action="">

                                </form>
                            </p>
                        </div>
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
