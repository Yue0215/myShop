<?php
    use Support\Util;
    $account= Util::escape($member->get('account'));
    $img= (!empty($member->get('img'))? MEMBER_IMG_PATH.$member->get('img') : DEFAULT_MEMBER_IMG);
    $phone= Util::escape($member->get('phone'));
    $mail= Util::escape($member->get('mail'));
    $isMailVerify= $member->get('isMailVerify');
    $birthday= $member->get('birthday');
    // $address= Util::escape($member->get('address'));
    // $savedItems= $member->get('savedItems');
    $pickInfo= Util::escape($member->get('pickInfo'));
    $createdTime= $member->get('createdTime');

?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb mx-2 fs-5">
        <li class="breadcrumb-item"><a href="<?=BASE_URL?>/home">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Member</li>
    </ol>
</nav>
<main>
    <h1 class="visually-hidden">會員頁面</h1>
    <!--會員資料-->
    <div class="container-md">
        <div class="row justify-content-center">
            <!--頭貼-->
            <div class="col-12 col-lg-3 text-center">
                <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#changeMemberImg">
                    <img src="<?=$img?>" id="memberImg" class="rounded-circle" alt="會員照片">
                </button>
                <p class="h3 my-3 fw-bold" id="memberName"><?=$account?></p>
                <div class="w-100 text-center">
                    <button type="button" class="btn btn-secondary fw-bold fs-5" data-action="logout">logout</button>
                </div>
            </div>
            <div class="col-12 col-lg-9 rounded-2">
                <ul class="nav nav-pills nav-fill" role="tablist">
                    <li class="nav-item text-center">
                        <button class="nav-link fs-5 active" data-bs-toggle="pill" data-bs-target="#memberInfo" type="button" role="tab" aria-controls="memberInfo" aria-selected="false">會員資料</button>
                    </li>
                    <li class="nav-item text-center">
                        <button class="nav-link fs-5" data-bs-toggle="pill" data-bs-target="#savedItem" type="button" role="tab" aria-controls="savedItem" aria-selected="true">我的收藏</button>
                    </li>
                    <li class="nav-item text-center">
                        <button class="nav-link fs-5" data-bs-toggle="pill" data-bs-target="#shoppingHistory" type="button" role="tab" aria-controls="shoppingHistory" aria-selected="false">購物紀錄</button>
                    </li>
                </ul>
                <div class="tab-content my-3 p-2 px-3">
                    <!--會員資料-->
                    <section class="tab-pane show active" id="memberInfo" role="tabpanel">
                        <form name="info" id="info" class="px-3 py-4 border border-2 rounded-3">
                            <?php 
                                $mailVerifyIcon;
                                if(!empty($mail)){
                                    if(!$isMailVerify){
                                        $mailVerifyIcon= "<button type='button' class='btn btn-secondary rounded-pill text-nowrap mx-1'>驗證信箱</button>";
                                    }else{
                                        $mailVerifyIcon= 
                                        "<span class='mx-1'>
                                            <svg xmlns='http://www.w3.org/2000/svg' width='20' height='20' fill='#26ae4c' class='bi bi-check-circle-fill' viewBox='0 0 16 16'>
                                                <path d='M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z'/>
                                            </svg>
                                        </span>";
                                    }
                                }
                            ?>
                            <!--帳號名稱-->
                            <div class="row g-0 my-2 py-1 justify-content-center">
                                <label for="account" class="col-12 col-sm-3 form-label fs-4 fw-bold priText">帳號</label>
                                <div class="col-12 col-sm-8 inputField">
                                    <input type="text" class="form-control-plaintext fs-5" id="account" name="account" value="<?=$account?>" required readonly>
                                    <div class="text-end prompt"></div>
                                </div>
                            </div>
                            <!--生日-->
                            <div class="row g-0 my-2 py-1 justify-content-center">
                                <label for="birthday" class="col-12 col-sm-3 form-label fs-4 fw-bold priText">生日</label>
                                <div class="col-12 col-sm-8 inputField">
                                    <input type="date" class="form-control-plaintext fs-5" id="birthday" name="birthday" min="1911-01-01" value="<?=$birthday?>" readonly>
                                    <div class="text-end prompt"></div>
                                </div>
                            </div>
                            <!--電話-->
                            <div class="row g-0 my-2 py-1 justify-content-center">
                                <label for="phone" class="col-12 col-sm-3 form-label fs-4 fw-bold priText">連絡電話</label>
                                <div class="col-12 col-sm-8 inputField">
                                    <input type="tel" class="form-control-plaintext fs-5" id="phone" name="phone" pattern="^\d*$" value="<?=$phone?>" readonly>
                                    <div class="text-end prompt"></div>
                                </div>
                            </div>                            
                            <!--信箱-->
                            <div class="row g-0 my-2 py-1 justify-content-center">
                                <label for="mail" class="col-12 col-sm-3 form-label fs-4 fw-bold priText">信箱</label>
                                <div class="col-12 col-sm-8 inputField">
                                    <input type="email" class="form-control-plaintext fs-5" id="mail" name="mail" value="<?=$mail?>" required readonly>
                                    <div class="text-end prompt"></div>
                                </div>
                            </div>






                            <!-- <div class="row g-0 my-2 py-1 justify-content-center"> -->
                                <!--常用收件地址-->
                                <!-- <label for="address" class="col-12 col-sm-3 form-label fs-4 fw-bold priText">常用地址</label>
                                    <ol class="col-12 col-sm-8 showField"> -->
                                    <?php
                                        // if(isset($address)){
                                        //     $isFirst= true;
                                        //     foreach($address as $a){
                                        //         echo "<li class='form-control-plaintext ". ($isFirst?'pt-0 ':'') ."ms-2 fs-5 border-bottom border-2'>$a</li>";
                                        //         $isFirst= false;
                                        //     }
                                        // }else{
                                        //     echo "<li class='form-control-plaintext ms-2 fs-5'>no information</li>";
                                        // }
                                    ?>
                                <!-- </ol> -->
                                <!-- <div class="col-12 col-sm-8 inputField hide"> -->
                                    <?php
                                        // if(isset($address)){
                                        //     foreach($address as $a){
                                        //         // echo "<textarea class='col-8 form-control-plaintext fs-5 border-bottom border-2' name='address[]'>$a</textarea>";
                                        //         echo "<div class='position-relative addressItem'>
                                        //                 <textarea type='address' class='form-control mb-2 fs-5' name='address[]' id='address'>$a</textarea>
                                        //                 <button type='button' class='btn-close position-absolute top-50 end-0 translate-middle' data-action='delAddress'></button>
                                        //             </div>";
                                        //     }
                                        // }else{
                                        //     echo "<textarea class='col-8 form-control fs-5' name='address[]' id='address'>no information</textarea>";
                                        // }
                                    ?>
                                    <!-- <div class="position-relative mt-2">
                                        <button type="button" class="btn w-100 h-100 addAddress" data-action="addAddress">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <template id="newAddressTemplate">
                                        <div class='position-relative addressItem'>
                                            <textarea type='address' class='form-control mb-2 fs-5' name='address[]'></textarea>
                                            <button type='button' class='btn-close position-absolute top-50 end-0 translate-middle' data-action='delAddress'></button>
                                        </div>
                                    </template>
                                    <div class="input-group mb-3 position-relative newAddress hide">
                                        <button class="btn btn-outline-secondary dropdown-toggle fs-5" type="button" data-bs-toggle="dropdown" aria-expanded="false">高雄市</button>
                                        <ul class="dropdown-menu">
                                            <li><button type="button" class="dropdown-item">Action</button></li>
                                            <li><button type="button" class="dropdown-item">Another action</button></li>
                                            <li><button type="button" class="dropdown-item">Something else here</button></li>
                                        </ul>
                                        <button class="btn btn-outline-secondary dropdown-toggle fs-5" type="button" data-bs-toggle="dropdown" aria-expanded="false">鳳山區</button>
                                        <ul class="dropdown-menu">
                                            <li><button type="button" class="dropdown-item">Action</button></li>
                                            <li><button type="button" class="dropdown-item">Another action</button></li>
                                            <li><button type="button" class="dropdown-item">Something else here</button></li>
                                        </ul>
                                        <button type='button' class='btn-close position-absolute top-50 end-0 translate-middle' data-action=''></button>
                                        <input type="text" class="form-control" aria-label="Text input with dropdown button">
                                    </div>
                                </div>
                            </div> -->
                            <!--修改個人資料-->
                            <div class="my-2 py-1 pe-sm-3 w-100 text-end changePassword hide">
                                <button type="button" class="btn btn-secondary fs-5 fw-bold" data-bs-toggle="modal" data-bs-target="#changePasswordModal">修改密碼</button>
                            </div>
                            <div class="col-12 text-center pt-3">
                                <div id="editOptions" class="w-100 text-end hide">
                                    <button type="button" id="submitEdit" class="btn btn-primary w-25 me-2 fs-5" data-action="confirmEdit">儲存</a>
                                    <button type="button" id="cancelEdit" class="btn btn-primary w-25 fs-5" data-action="cancelEdit">取消</button>
                                </div>
                                <button type="button" class="btn btn-primary me-2 fs-5" data-action="editPersonalInfo">修改個人資料</button>
                            </div>
                        </form>
                        <!--修改密碼-->
                        <div class="modal fade" id="changePasswordModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <p class="modal-title fw-bold fs-4" id="staticBackdropLabel">身分驗證</p>
                                        <button type="button" class="btn-close m-2" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="changePassword">
                                            <div class="row g-0 my-3 align-items-center">
                                                <label for="oldPassword" class="col-5 fs-5">請輸入舊密碼: </label>
                                                <div class="col-7 inputField">
                                                    <input type="text" class="form-control fs-5" name="oldPassword" id="oldPassword" autofocus required>
                                                    <div class="text-end prompt"></div>
                                                </div>
                                            </div>
                                            <div class="row g-0 my-3 align-items-center">
                                                <label for="newPassword" class="col-5 fs-5">請輸入新密碼: </label>
                                                <div class="col-7 inputField">
                                                    <input type="text" class="form-control fs-5" name="newPassword" id="newPassword" autofocus required minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).*$">
                                                    <div class="text-end prompt"></div>
                                                </div>
                                                <div class="initialilg text-end text-muted mt-1 ps-1">至少8位(須含數字、英文大小寫字母各一)</div>
                                            </div>
                                            <div class="mt-4 w-100 text-center">
                                                <button type="submit" class="btn btn-primary mx-auto" data-action="changePassword">更改密碼</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--修改頭貼-->
                        <div class="modal fade" id="changeMemberImg" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <p class="modal-title fw-bold fs-4" id="staticBackdropLabel">修改照片</p>
                                        <button type="button" class="btn-close m-2" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="changePassword">
                                            <div class="row g-0 my-5 align-items-center">
                                                <label for="oldPassword" class="col-5 fs-5">請上傳新照片: </label>
                                                <div class="col-7 inputField">
                                                    <input type="file" class="form-control fs-5" name="newImg" id="newImg" accept="image/*" required>
                                                    <div class="text-end prompt"></div>
                                                </div>
                                            </div>
                                            <div class="mt-4 w-100 text-center">
                                                <button type="submit" class="btn btn-primary mx-auto" data-action="changeMemberImg">確認修改</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!--我的收藏-->
                    <section class="tab-pane" id="savedItem" role="tabpanel">
                        <!--收藏商品-->
                        <div class="px-3 py-4 border border-2 rounded-3">
                            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2">
                            <?php 
                                if(!empty($savedItems)){
                                    foreach($savedItems as $productCard){
                                        require BASE_PATH.'/resource/view/component/productCartSimplified.php';
                                    }
                                }else{
                                    echo "<div class='col-12'>暫無收藏商品😢</div>";
                                }
                            ?>
                            </div>
                            <template id="noSavedItems">
                                <div class="col">
                                    <p class='ms-3'>暫無收藏商品😢</p>
                                </div>
                            </template>
                        </div>
                    </section>
                    <!--購物紀錄-->
                    <section class="tab-pane" id="shoppingHistory" role="tabpanel">
                        <div class="row justify-content-center mb-3 mt-lg-4">
                            <div class="accordion col-lg-10 border rounded-2 px-0 my-2" id="tradeinfo">
                                <div class="card-header">
                                    <ul class="nav nav-fill nav-tabs card-header-tabs" role="tablist">
                                        <?php
                                            $isFirst= true;
                                            foreach(['已下單','已確認訂單','已出貨','已送達','已領貨','訂單完成','訂單出現問題','逾期未領貨','要求退款','訂單撤銷'] as $s){
                                                echo "<li class='nav-item'>
                                                        <button class='nav-link primaryText". ($isFirst? ' active':'') ."' data-bs-toggle='tab' data-bs-target='#trade1' type='button' role='tab'>$s</button>
                                                    </li>";
                                                $isFirst= false;
                                            }
                                        ?>
                                        <!-- <li class="nav-item">
                                            <button class="nav-link primaryText active" data-bs-toggle="tab" data-bs-target="#trade1" type="button" role="tab">訂單待查核</button>
                                        </li>
                                        <li class="nav-item">
                                            <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade2" type="button" role="tab">待出貨</button>
                                        </li>
                                        <li class="nav-item">
                                            <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade3" type="button" role="tab">待收貨</button>
                                        </li>
                                        <li class="nav-item">
                                            <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade4" type="button" role="tab">訂單完成</button>
                                        </li>
                                        <li class="nav-item">
                                            <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade5" type="button" role="tab">訂單不成立</button>
                                        </li> -->
                                    </ul>
                                </div>
                                <div class="tab-content">
                                    <?php  

                                    ?>
                                </div>
                                
                            </div>
                        </div>
                    </section>
                    
                </div>
                
            </div>
        </div>
    </div>
</main>

