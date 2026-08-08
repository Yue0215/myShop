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
    <link rel="stylesheet" href="http://localhost/myShop/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="http://localhost/myShop/public/assets/css/style.css">
    <title>Test</title>
    <link rel="icon" type="image/x-icon" href="http://localhost/myShop/public/assets/img/shop/webIcon.jpg">
</head>
<body id="manager">
<?php
    const ASSETS_BASE_PATH= 'http://localhost/myShop/public/assets/';
    $i=0;
    $assetsBasePath= ASSETS_BASE_PATH;
    $m= [];
    $id= 15;
    $img='img/web_design/default_member.jpg';
    $account= 'test';
    $status= true;
    $borderColor= ($status)?' border-success':' border-danger';
    $bir= '2000-01-01';
    $phone= '0912345678';
    $mail= 'lemonpoundcake@gmail.com';
    $address= '台北市內湖區永保街5號';
    $note= '暫無資料';
    $created_time= '2026-01-19 23:57:56';
    echo <<<HTML
        <div class="row row-cols-2 row-cols-lg-4 g-1">
            <div class="memberInfo col border border-3 rounded-2$borderColor">
                <div class="position-relative text-center py-2">
                    <div class="primaryBack secondaryText text-center mb-3 py-1 fw-bold memberID" data-memberid=$id>$id</div>
                    <div class="infoBack position-absolute d-flex flex-column flex-xl-row justify-content-center justify-content-xl-around w-100 h-100 align-items-center px-2">
                        <!-- 更改/刪除鍵 -->
                        <button type="button" class="btn btn-primary fw-bold mb-5 mb-xl-0" data-bs-toggle="modal" data-bs-target="#infoDetail$id">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                            </svg>
                        </button>                                                
                        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#delAccount$id">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                            <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
                            </svg>
                        </button>
                    </div>
                    <img src="$assetsBasePath$img" class="rounded-circle img-fluid w-75" alt="頭貼">
                    <div class="card-body text-center">
                        <p class="card-text fs-4">$account</p>
                    </div>    
                </div>    
            

                <!-- 會員資料 -->
                <div class="modal fade" id="infoDetail$id" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 secondaryBack primaryText p-2">
                            <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" data-action="closeItem" aria-label="Close"></button> -->
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            <div class="modal-body pt-3">
                                <table class="w-100" style="border-collapse:separate;border-spacing: 1em;">
                                    <caption class="fs-2 fw-bold mb-2">會員資料</caption>
                                    <tbody class="w-100">
HTML;
    const MEMBER_INFO= ['ID'=>'id','帳號狀態'=>'status','頭貼'=>'img','帳號'=>'account','生日'=>'bir','聯絡號碼'=>'phone','信箱'=>'mail','聯絡地址'=>'address','建立時間'=>'created_time'];
    foreach(MEMBER_INFO as $k=>$v){
        echo "<tr>
                <th class='h5 fw-bold'>$k</th>
                <td class='text-start ps-5'>";
        if($k==='頭貼'){
            echo "<img src='$assetsBasePath$img' alt='$k' class='rounded-2'>";
        }else if($k==='帳號狀態'){
            $isActive= ($status?' checked':'');
            $isSuspended= (!$status?' checked':'');
            echo "<div class='d-flex'>
                    <button type='button' class='btn btn-success me-2' data-bs-toggle='modal' data-bs-target='#activateMember' disabled>啟用中</button>
                    <button type='button' class='btn btn-outline-danger' data-bs-toggle='modal' data-bs-target='#suspendMember$id'>停權</button>
                </div>";
        }else{
            echo ${MEMBER_INFO[$k]};
        }
        echo "</td>
            </tr>";        
    }
    echo <<<HTML
                                    </tbody>    
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- 啟用 -->
                <div class="modal fade" id="activateMember$id" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <form class="px-3 py-4 border border-2 rounded-3">

                                <h2 class="text-center fw-bold priText mt-3 mb-4">啟用會員帳號</h2>
                                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                    <label for="managerAccountForAct$id" class="col-12 col-sm-3 form-label fs-4 fw-bold">帳號驗證: </label>
                                    <div class="col-12 col-sm-8">
                                        <input type="text" class="form-control" name="account" id="managerAccountForAct$id" placeholder="請輸入管理者帳號" required>
                                        <div class="text-end prompt"></div>
                                    </div>
                                </div>
                                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                    <label for="managerPasswordForAct$i" class="col-12 col-sm-3 form-label fs-4 fw-bold">密碼驗證: </label>
                                    <div class="col-12 col-sm-8">
                                        <input type="text" class="form-control" name="password" id="managerPasswordForAct$id" placeholder="請輸入管理者密碼" required>
                                        <div class="text-end prompt"></div>
                                    </div>
                                </div>
                                <div class="text-center border-0 modal-footer">
                                    <button class="btn btn-primary me-4 py-2 px-4" data-action='activateAccount'>確認啟用</a>
                                    <button type="button" class="btn btn-secondary py-2 px-4" data-bs-dismiss="modal">取消</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- 刪除 -->
                <div class="modal fade" id="delAccount$id" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <form class="px-3 py-4 border border-2 rounded-3">

                                <h2 class="text-center fw-bold priText mt-3 mb-4">刪除會員帳號</h2>
                                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                    <label for="managerAccountForDel$id" class="col-12 col-sm-3 form-label fs-4 fw-bold">帳號驗證: </label>
                                    <div class="col-12 col-sm-8">
                                        <input type="text" class="form-control" name="account" id="managerAccountForDel$id" placeholder="請輸入管理者帳號" required>
                                        <div class="text-end prompt"></div>
                                    </div>
                                </div>
                                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                    <label for="managerPasswordForDel$id" class="col-12 col-sm-3 form-label fs-4 fw-bold">密碼驗證: </label>
                                    <div class="col-12 col-sm-8">
                                        <input type="text" class="form-control" name="password" id="managerPasswordForDel$id" placeholder="請輸入管理者密碼" required>
                                        <div class="text-end prompt"></div>
                                    </div>
                                </div>
                                <div class="text-center border-0 modal-footer">
                                    <button class="btn btn-primary me-4 py-2 px-4" data-action="delAccount">確認刪除</a>
                                    <button type="button" class="btn btn-secondary py-2 px-4" data-bs-dismiss="modal">取消</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- 停權 -->
                <div class="modal fade" id="suspendMember$id" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <form class="px-3 py-4 border border-2 rounded-3">

                                <h2 class="text-center fw-bold priText mt-3 mb-4">會員帳號停權</h2>
                                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                    <label for="suspendReason" class="col-12 col-sm-3 form-label fs-4 fw-bold">停權理由</label>
                                    <div class="col-12 col-sm-8">
                                        <textarea class="form-control" name="suspendReason" id="suspendReason" required></textarea>
                                        <div class="text-end prompt"></div>
                                    </div>
                                </div>
                                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                    <label for="managerAccountForSus$id" class="col-12 col-sm-3 form-label fs-4 fw-bold">帳號驗證: </label>
                                    <div class="col-12 col-sm-8">
                                        <input type="text" class="form-control" name="account" id="managerAccountForSus$id" placeholder="請輸入管理者帳號" required>
                                        <div class="text-end prompt"></div>
                                    </div>
                                </div>
                                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                                    <label for="managerPasswordForSus$id" class="col-12 col-sm-3 form-label fs-4 fw-bold">密碼驗證: </label>
                                    <div class="col-12 col-sm-8">
                                        <input type="text" class="form-control" name="password" id="managerPasswordForSus$id" placeholder="請輸入管理者密碼" required>
                                        <div class="text-end prompt"></div>
                                    </div>
                                </div>
                                <div class="text-center border-0 modal-footer">
                                    <button class="btn btn-primary me-4 py-2 px-4" data-action="suspendMember">確認停權</button>
                                    <a class="btn btn-secondary py-2 px-4" data-bs-toggle="modal" href="#infoDetail$id" role="button">取消</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
HTML;
?>

    <script src="<?=ASSETS_BASE_PATH?>js/bootstrap.bundle.min.js"></script>
    <script type="module" src="<?=ASSETS_BASE_PATH?>js/main.js"></script>
    <script src="<?=ASSETS_BASE_PATH?>js/sweetalert2.all.min.js"></script>
</body>
</html>