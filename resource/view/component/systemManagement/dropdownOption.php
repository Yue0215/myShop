<?php
    if($editPart==='member'){
        echo <<<HTML
            <li class="p-0">
                <div class="dropdown-item filter">
                    <p class="fs-5 mb-0">帳號狀態</p>
                    <form class="d-flex justify-content-around align-items-center">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="ACTIVE" value="ACTIVE">
                            <label class="form-check-label" for="ACTIVE">使用中</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="SUSPENDED" value="SUSPENDED">
                            <label class="form-check-label" for="SUSPENDED">已停用</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="DELETED" value="DELETED">
                            <label class="form-check-label" for="DELETED">已註銷</label>
                        </div>
                        <button type="button" class="btn btn-secondary ms-1" data-action="filterProducts" data-filter="priceRange">
                            go
                        </button>
                    </form>
                </div>
            </li>
HTML;
    }else if($editPart==='product'){
        echo <<<HTML
            <li class="p-0">
                <div class="dropdown-item filter">
                    <p class="fs-5 mb-0">商品狀態</p>
                    <form class="d-flex justify-content-start align-items-center">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="NOT_YET" value="NOT_YET">
                            <label class="form-check-label" for="NOT_YET">尚未上架</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="ON" value="ON">
                            <label class="form-check-label" for="ON">上架中</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="TEM_OFF" value="TEM_OFF">
                            <label class="form-check-label" for="TEM_OFF">臨時下架</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="OFF" value="OFF">
                            <label class="form-check-label" for="OFF">永久下架</label>
                        </div>
                        <button type="button" class="btn btn-secondary ms-1" data-action="filterProducts" data-filter="priceRange">
                            go
                        </button>
                    </form>
                </div>
            </li>
            <li class="p-0">
                <div class="dropdown-item filter">
                    <p class="fs-5 mb-0">商品類別</p>
                    <form class="d-flex justify-content-start align-items-center">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="POWDERS" value="POWDERS">
                            <label class="form-check-label" for="POWDERS">烘焙用粉</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="SUGAR" value="SUGAR">
                            <label class="form-check-label" for="SUGAR">烘焙用糖</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="DAIRY" value="DAIRY">
                            <label class="form-check-label" for="DAIRY">乳製品</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="CHOCOLATE" value="CHOCOLATE">
                            <label class="form-check-label" for="CHOCOLATE">巧克力</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="ADDITIVES" value="ADDITIVES">
                            <label class="form-check-label" for="ADDITIVES">食品添加劑</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="TOOLS" value="TOOLS">
                            <label class="form-check-label" for="TOOLS">烘焙工具</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="MOLDS" value="MOLDS">
                            <label class="form-check-label" for="MOLDS">烘焙模具</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="PACKAGINGS" value="PACKAGINGS">
                            <label class="form-check-label" for="PACKAGINGS">包裝材料</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="OTHERS" value="OTHERS">
                            <label class="form-check-label" for="OTHERS">其他烘焙原料</label>
                        </div>
                        <button type="button" class="btn btn-secondary ms-1" data-action="filterProducts" data-filter="priceRange">
                            go
                        </button>
                    </form>
                </div>
            </li>
            <li class="p-0">
                <div class="dropdown-item filter">
                    <p class="fs-5 mb-0">商品運送方式</p>
                    <form class="d-flex justify-content-start align-items-center">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="NORMAL" value="NORMAL">
                            <label class="form-check-label" for="NORMAL">一般配送(常溫配送)</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="REFRIGERATION" value="REFRIGERATION">
                            <label class="form-check-label" for="REFRIGERATION">冷藏配送</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="FREEZING" value="FREEZING">
                            <label class="form-check-label" for="FREEZING">冷凍配送</label>
                        </div>
                        <button type="button" class="btn btn-secondary ms-1" data-action="filterProducts" data-filter="priceRange">
                            go
                        </button>
                    </form>
                </div>
            </li>
            <li class="p-0">
                <div class="dropdown-item filter">
                    <p class="fs-5 mb-0">指定價格區間</p>
                    <form class="d-flex justify-content-start align-items-center">
                        <input type="number" class="form-control" name="minPrice" id="minPrice" style="width:8rem;height:2rem;"> ~ 
                        <input type="number" class="form-control" name="maxPrice" id="maxPrice" style="width:8rem;height:2rem;">
                        <button type="button" class="btn btn-secondary ms-1" data-action="filterProducts" data-filter="priceRange">
                            go
                        </button>
                    </form>
                </div>
            </li>
HTML;
    }else if($editPart==='news'){
        echo <<<HTML
            <li class="p-0">
                <div class="dropdown-item filter">
                    <p class="fs-5 mb-0">公告狀態</p>
                    <form class="d-flex justify-content-around align-items-center">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="NOTYET" value="NOT_YET">
                            <label class="form-check-label" for="NOT_YET">尚未發布</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="HOME_AND_NEWS_PAGE" value="HOME_AND_NEWS_PAGE">
                            <label class="form-check-label" for="HOME_AND_NEWS_PAGE">首頁與專頁顯示</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="NEWS_PAGE" value="NEWS_PAGE">
                            <label class="form-check-label" for="NEWS_PAGE">專頁顯示</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="TEM_OFF" value="TEM_OFF">
                            <label class="form-check-label" for="TEM_OFF">臨時下架</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="OFF" value="OFF">
                            <label class="form-check-label" for="OFF">永久下架</label>
                        </div>
                        <button type="button" class="btn btn-secondary ms-1" data-action="filterProducts" data-filter="priceRange">
                            go
                        </button>
                    </form>
                </div>
            </li>
            <li class="p-0">
                <div class="dropdown-item filter">
                    <p class="fs-5 mb-0">指定發布區間</p>
                    <form class="d-flex justify-content-around align-items-center">
                        <input type="date" class="form-control" name="" id=""> ~ 
                        <input type="date" class="form-control" name="" id="">
                        <button type="button" class="btn btn-secondary ms-1" data-action="filterProducts" data-filter="priceRange">
                            go
                        </button>
                    </form>
                </div>
            </li>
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


?>