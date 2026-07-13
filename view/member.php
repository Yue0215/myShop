<?php
    use Src\Http\Session;
    //若未登入則重新導向
    if(Session::get('state')!==true) header('Location: '.BASE_URL.'auth'); 
?>
<header>
    <?php
        use Src\Core\Database;
        use Src\Core\Util;
        use Src\Model\Member;
        use Src\Model\Product;
        $db= new Database();
        require_once(BASE_PATH.'/view/partial/navbar.php');
        echo "<nav aria-label='breadcrumb'>
                <ol class='breadcrumb mx-2 fs-5'>
                    <li class='breadcrumb-item'><a href='".BASE_URL."index'>Home</a></li>
                    <li class='breadcrumb-item active' aria-current='page'>Member</li>
                </ol>
            </nav>";
    ?>
    
</header>
<main>
    <h1 class="visually-hidden">會員頁面</h1>
    <!--會員資料-->
    <div class="container-md">
        <div class="row justify-content-center">
            <?php
                $member= new Member($db);
                if(Session::get('user_id')===0){

                }else{
                    $info= $member->getInfoByIds(['account','img_path','phone','mail','mail_verify','birthday','address','saved_item','pick_info'],[Session::get('user_id')]);
                    $account= $info[0]['account'];
                    $imgPath= BASE_URL.$info[0]['img_path'];
                    $phone= $info[0]['phone'];
                    $mail= $info[0]['mail'];
                    $mailVerify= $info[0]['mail_verify'];
                    $birthday= $info[0]['birthday'];
                    // if(!empty($info[0]['address'])){
                    //     // $address= explode(',',$info[0]['address']);
                    //     $address= json_decode($info[0]['address'],true);
                    //     // $a= json_encode(['432 臺中市大肚區博愛街13號','408 臺中市南屯區大聖街1號'],JSON_UNESCAPED_UNICODE);
                    // }else{
                    //     $address= 'no information';
                    // }
                    $address= (!empty($info[0]['address'])? json_decode($info[0]['address'],true) : null);
                    $savedItem= (!empty($info[0]['saved_item'])? json_decode($info[0]['saved_item'],true) : null);
                    $pickInfo= (empty($info[0]['pick_info'])?'no information':$info[0]['pick_info']);
                }
            ?>
            <!--頭貼-->
            <div class="col-12 col-lg-3 text-center">
                <img src="<?=$imgPath?>" id="memberImg" class="rounded-circle" alt="...">
                <p class="h3 my-3 fw-bold"><?=$account?></p>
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
                                foreach(['account'=>'姓名','birthday'=>'生日','phone'=>'連絡電話','mail'=>'信箱'] as $c=>$n){
                                    $value= (empty(${$c})?'no information':${$c});
                                    echo <<<HTML
                                            <div class="row g-0 my-2 py-1 justify-content-center">
                                                <label for=$c class="col-12 col-sm-3 form-label fs-4 fw-bold priText">$n</label>
                                                <div class="col-12 col-sm-8 showField">    
                                                    <p class="form-control-plaintext ms-2 fs-5">$value</p>
                                                </div>
                                                <div class="col-12 col-sm-8 inputField hide">
                                                    <input type="text" class="form-control fs-5" id="account" name="account" value=$value autocomplete="username" required>
                                                    <div class="text-end prompt"></div>
                                                </div>
                                            </div>
HTML;
                                    if($c==='mail' && !empty($mail)){
                                        if(!$mailVerify){
                                            echo "<button type='button' class='btn rounded-pill text-nowrap priText secBack'>驗證信箱</button>";
                                        }else{
                                            echo "<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='#26ae4c' class='bi bi-check-circle-fill' viewBox='0 0 16 16'>
                                                <path d='M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z'/>
                                                </svg>";
                                        }
                                    }
                                }
                            ?>
                            <div class="row g-0 my-2 py-1 justify-content-center">
                                <!--常用收件地址-->
                                <label for="address" class="col-12 col-sm-3 form-label fs-4 fw-bold priText">常用地址</label>
                                    <ol class="col-12 col-sm-8 showField">
                                    <?php
                                        if(!empty($address)){
                                            $isFirst= true;
                                            foreach($address as $a){
                                                echo "<li class='form-control-plaintext ". ($isFirst?'pt-0 ':'') ."ms-2 fs-5 border-bottom border-2'>$a</li>";
                                                $isFirst= false;
                                            }
                                        }else{
                                            echo "<li class='form-control-plaintext ms-2 fs-5'>no information</li>";
                                        }
                                    ?>
                                </ol>
                                <div class="col-12 col-sm-8 inputField hide">
                                    <?php
                                        if(!empty($address)){
                                            foreach($address as $a){
                                                // echo "<textarea class='col-8 form-control-plaintext fs-5 border-bottom border-2' name='address[]'>$a</textarea>";
                                                echo "<div class='position-relative addressItem'>
                                                        <textarea type='address' class='form-control mb-2 fs-5' name='address[]'>$a</textarea>
                                                        <button type='button' class='btn-close position-absolute top-50 end-0 translate-middle' data-action='delAddress'></button>
                                                    </div>";
                                            }
                                        }else{
                                            echo "<textarea class='col-8 form-control fs-5' id='address'>no information</textarea>";
                                        }
                                    ?>
                                    <div class="position-relative">
                                        <button type="button" class="btn w-100 h-100 addAddress" data-action="addAddress">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <template id="newAddressTemplate">
                                        <div class="input-group mb-3 position-relative newAddress">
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
                                    </template>
                                </div>
                            </div>
                            <!--修改密碼-->
                            <div class="my-2 py-1 pe-sm-3 w-100 text-end inputField hide">
                                <button type="button" class="btn priText secBack fs-5 fw-bold" data-bs-toggle="modal" data-bs-target="#staticBackdrop">修改密碼</button>
                            </div>
                            <div class="col-12 text-center pt-3">
                                <div id="editOpt" class="w-100 text-end hide">
                                    <button type="button" id="submitEdit" class="btn btn-primary w-25 me-2 fs-5" data-action="submitEdit">儲存</a>
                                    <button type="button" id="cancelEdit" class="btn btn-primary w-25 fs-5" data-action="cancelEdit">取消</button>
                                </div>
                                <button type="button" class="btn btn-primary me-2 fs-5" data-action="editInfo">修改個人資料</button>
                            </div>
                        </form>
                        <!--修改密碼-->
                        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <p class="modal-title fw-bold fs-4" id="staticBackdropLabel">身分驗證</p>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="resetPwd">
                                            <div class="row g-0 my-3 align-items-center inputField">
                                                <label for="pastPwd" class="col-5 fs-5">請輸入舊密碼: </label>
                                                <div class="col-7 position-relative">
                                                    <input type="text" class="form-control fs-5" name="pastPwd" id="pastPwd" autofocus>
                                                </div>
                                            </div>
                                            <div class="row g-0 my-3 align-items-center">
                                                <label for="pastPwd" class="col-5 fs-5">請輸入新密碼: </label>
                                                <div class="col-7">
                                                    <input type="text" class="form-control fs-5" name="newPwd" id="newPwd" autofocus>
                                                </div>
                                            </div>
                                            <div class="mt-4 w-100 text-center">
                                                <button type="submit" class="btn btn-primary mx-auto">更改密碼</button>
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
                            <div class="row row-cols-2 row-cols-lg-4 g-2">
                            <?php 
                                if(!empty($savedItem)){
                                    if(count($savedItem)>20){
                                        $overflow= true;
                                        $savedItem= array_slice($savedItem,0,20);
                                    }else{
                                        $overflow= false;
                                    }
                                    $product= new Product($db);
                                    $names= array_column($product->getItemsByIds(['id','name'],$savedItem),'name','id');
                                    $imgs= array_column($product->getImgByPids(['product_id','path'],$savedItem,getOne:true),'path','product_id');
                                    foreach($savedItem as $s){
                                            echo "<article class='col savedItem'>
                                                    <a href='".BASE_URL."/single_product/$s' class='card h-100'>
                                                        <img src='".BASE_URL."{$imgs[$s]}' class='card-img-top' alt='{$names[$s]}商品圖'>";
                                            echo <<<HTML
                                                        <button type="button" class="btn-close" aria-label="deleteSavedItem" data-action="delSavedItem"></button>
                                                        <div class="card-body">
                                                            <p class="card-text fs-5 fw-bold">{$names[$s]}</p>
                                                        </div>
                                                    </a>
                                                </article>
HTML;
                                    }
                                    if($overflow){
                                        echo "<div class='col-12 text-end'>
                                                <button type='button' class='btn btn-primary'>顯示完整收藏</button>
                                            </div>";
                                    }
                                }else{
                                    echo "<div class='col-12'>暫無收藏商品😢</div>";
                                }
                            ?>
                            </div>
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
    <div class="w-100 text-center">
        <button type="button" class="btn btn-primary fw-bold fs-5" data-action="logout">logout</button>
    </div>
</main>
<?php 
    require_once(BASE_PATH.'/view/partial/footer.php');
?>

