<?php
    echo "<div class='dropdown-menu'>
            <form class='itemFilter d-flex flex-column gap-3 p-1 pt-2' aria-labelledby='itemFilter'>";
    if($editPart==='member'){
        $status= (empty($_GET['status'])?['active','suspended','deleted']:explode(',',$_GET['status']));
        $activeBtn= (in_array('active',$status)?'checked':'');
        $suspendedBtn= (in_array('suspended',$status)?'checked':'');
        $deletedBtn= (in_array('deleted',$status)?'checked':'');
        echo <<<HTML
                <div>
                    <p class="fs-5 mb-1 ps-2 priText">帳號狀態</p>
                    <div class="ps-4">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="active" name="status[]" value="active" $activeBtn>
                            <label class="form-check-label" for="active">使用中</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="suspended" name="status[]" value="suspended" $suspendedBtn>
                            <label class="form-check-label" for="suspended">已停用</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="deleted" name="status[]" value="deleted" $deletedBtn>
                            <label class="form-check-label" for="deleted">已註銷</label>
                        </div>
                    </div>
                    <div class="w-100 d-flex justify-content-end gap-2 border-top px-1 pt-1">
                        <button type="button" class="btn btn-secondary ms-1" data-action="clearOptions">clear</button>
                        <button type="button" class="btn btn-primary ms-1" data-manager="member" data-action="filterMembers" data-filter="status" disabled>
                            go
                        </button>
                    </div>
                </div>
HTML;
    }else if($editPart==='product'){
        $status= (empty($_GET['status'])?['active','suspended','deleted']:explode(',',$_GET['status']));
        $notYetBtn= (in_array('active',$status)?'checked':'');
        $onBtn= (in_array('suspended',$status)?'checked':'');
        $temOffBtn= (in_array('deleted',$status)?'checked':'');
        $offBtn= (in_array('deleted',$status)?'checked':'');
        $minPrice= (int)($_GET['minPrice']??'');
        $maxPrice= (int)($_GET['maxPrice']??'');
        echo <<<HTML
            <div>
                <p class="fs-5 mb-1 ps-3 priText">商品狀態</p>
                <div class="ps-4">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="not_yet" value="not_yet" $notYetBtn>
                        <label class="form-check-label" for="not_yet">尚未上架</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="on" value="on" $onBtn>
                        <label class="form-check-label" for="on">上架中</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="tem_off" value="tem_off" $temOffBtn>
                        <label class="form-check-label" for="tem_off">臨時下架</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="off" value="off" $offBtn>
                        <label class="form-check-label" for="off">永久下架</label>
                    </div>
                </div>
            </div>
            <div>
                <p class="fs-5 mb-1 ps-3 priText">商品類別</p>
                <div class="ps-4">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="powders" value="powders">
                        <label class="form-check-label" for="powders">烘焙用粉</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="sugar" value="sugar">
                        <label class="form-check-label" for="sugar">烘焙用糖</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="dairy" value="dairy">
                        <label class="form-check-label" for="dairy">乳製品</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="chocolate" value="chocolate">
                        <label class="form-check-label" for="chocolate">巧克力</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="additives" value="additives">
                        <label class="form-check-label" for="additives">食品添加劑</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="tools" value="tools">
                        <label class="form-check-label" for="tools">烘焙工具</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="molds" value="molds">
                        <label class="form-check-label" for="molds">烘焙模具</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="packagings" value="packagings">
                        <label class="form-check-label" for="packagings">包裝材料</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="others" value="others">
                        <label class="form-check-label" for="others">其他烘焙原料</label>
                    </div>
                </div>
            </div>
            <div>
                <p class="fs-5 mb-1 ps-3 priText">商品運送方式</p>
                <div class="ps-4">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="normal" value="normal">
                        <label class="form-check-label" for="normal">一般配送(常溫配送)</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="refrigeration" value="refrigeration">
                        <label class="form-check-label" for="refrigeration">冷藏配送</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="freezing" value="freezing">
                        <label class="form-check-label" for="freezing">冷凍配送</label>
                    </div>
                </div>
            </div>
            <div>
                <p class="fs-5 mb-1 ps-3 priText">指定價格區間</p>
                <div class="input-group px-4 mb-3">
                    <span class="input-group-text"> $ </span>
                    <input type="number" id="minPrice" class="form-control" name="minPrice" value="$minPrice">
                    <span class="input-group-text"> ~  $ </span>
                    <input type="number" id="maxPrice" class="form-control" name="maxPrice" value="$maxPrice">
                </div>
            </div>
            <div class="w-100 d-flex justify-content-end gap-2 px-1 pt-1 border-top">
                <button type="button" class="btn btn-secondary" data-action="clearOptions">clear</button>
                <button type="button" class="btn btn-primary" data-manager="product" data-action="filterProduct" disabled>
                    go
                </button>
            </div>
HTML;
    }else if($editPart==='news'){
        $status= (empty($_GET['status'])?['not_yet','home_and_news_page','news_page','tem_off','off']:explode(',',$_GET['status']));
        $notYetBtn= (in_array('not_yet',$status)?'checked':'');
        $hanBtn= (in_array('home_and_news_page',$status)?'checked':'');
        $nBtn= (in_array('news_page',$status)?'checked':'');
        $temOffBtn= (in_array('tem_off',$status)?'checked':'');
        $offBtn= (in_array('off',$status)?'checked':'');
        $minDate= $_GET['minDate']??'';
        $maxDate= $_GET['maxDate']??'';
        echo <<<HTML
                <div>
                    <p class="fs-5 mb-1 ps-3 priText">公告狀態</p>
                    <div class="ps-4">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="not_yet" name="status[]" value="not_yet" $notYetBtn>
                            <label class="form-check-label" for="not_yet">尚未發布</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="home_and_news_page" name="status[]" value="home_and_news_page" $hanBtn>
                            <label class="form-check-label" for="home_and_news_page">首頁與專頁顯示</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="news_page" name="status[]" value="news_page" $nBtn>
                            <label class="form-check-label" for="news_page">專頁顯示</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="tem_off" name="status[]" value="tem_off" $temOffBtn>
                            <label class="form-check-label" for="tem_off">臨時下架</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="off" name="status[]" value="off" $offBtn>
                            <label class="form-check-label" for="off">永久下架</label>
                        </div>
                    </div>
                </div>
                <div>
                    <p class="fs-5 mb-1 ps-3 priText">指定發布區間</p>
                    <div class="input-group px-4 mb-3">
                        <input type="date" id="minDate" class="form-control" name="minDate" value="$minDate">
                        <span class="input-group-text"> ~ </span>
                        <input type="date" id="maxDate" class="form-control" name="maxDate" value="$maxDate">
                    </div>
                </div>
                <div class="w-100 d-flex justify-content-end gap-2 px-1 pt-1 border-top">
                    <button type="button" class="btn btn-secondary" data-action="clearOptions">clear</button>
                    <button type="button" class="btn btn-primary" data-manager="news" data-action="filterNews" disabled>
                        go
                    </button>
                </div>
HTML;
    }else if($editPart==='order'){
//         echo <<<HTML
//             <li class="p-0">
//                 <div class="dropdown-item filter">
//                     <p class="fs-5 mb-0">指定價格區間</p>
//                     <form class="d-flex justify-content-around align-items-center">
//                         <input type="number" class="form-control" name="minPrice" id="minPrice" style="width:8rem;height:2rem;"> ~ 
//                         <input type="number" class="form-control" name="maxPrice" id="maxPrice" style="width:8rem;height:2rem;">
//                         <button type="button" class="btn btn-secondary ms-1" data-action="filterProducts" data-filter="priceRange">
//                             go
//                         </button>
//                     </form>
//                 </div>
//             </li>
// HTML;
    }

echo "</form>
    </div>";
?>