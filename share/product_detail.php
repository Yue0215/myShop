<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="bootstrap_self/bootstrap.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <title>商品內容頁</title>
</head>

<body>
    <?php include("header.php") ?>
    <!--目前位置-->
    <?php include("current_place.php") ?>
    <!--商品細項-->
    <div class="container text-center">
        <div class="row">
            <div class="col">
                <div class="container text-center mb-3">
                    <!--圖片+介紹-->
                    <div class="row g-0 justify-content-center">
                        <div class="col-lg-4 mb-md-3 position-relative">
                            <img src="assets/image/all_items/水手牌_超級蛋糕粉低筋麵粉.jpg" alt="..." class="img-fluid border border-3 rounded-2">
                            <button href="#" class="align-middle heart d-lg-none position-absolute pt-1" style="right:-10px;bottom:-8px;"><svg xmlns="http://www.w3.org/2000/svg" width="54" height="54" fill="#ccc" class="bi bi-heart-fill" viewBox="0,0,16,16" preserveAspectRatio="xMidYMid meet">
                                <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                            </svg>
                        </button>
                        </div>
                        <div class="col-lg-6 mt-1 mb-5">
                            <div class="card-body">
                                <?php
                                    $link = mysqli_connect('localhost', 'root', 'root123456', 'baked_goods_website', '3307');
                                    mysqli_query($link, 'SET CHARACTER SET utf8');
                                    mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
                                    //判斷是從哪個連結來的
                                    $item=$_SESSSION["item_name"]
                                    $item_info=mysqli_query($link, "SELECT * FROM goods_item WHERE name LIKE '%$item%';")??                            
                                    echo "
                                <h3 class=\"card-title text-start mb-4 fw-bolder\">{}</h3>
                                <div class="d-flex justify-content-start flex-wrap px-2">
                                    <button type="button" class="itemType me-2 mb-1">如果商品有選項</button>
                                    <button type="button" class="itemType">會放在這裡</button>
                                </div>
                                <div class="d-flex justify-content-between my-3">
                                    <!--商品單價-->
                                    <div class="card-text my-auto h5">NT $60</div>
                                    <!--商品數量-->
                                    <div class="d-flex justify-content-between" role="group">
                                        <button type="button" class="btn btn-primary me-3 minus">-</button>
                                        <span class="my-auto amount">1</span>
                                        <button type="button" class="btn btn-primary mx-3 plus">+</button>
                                    </div>
                                </div>
                                <!--操作選項-->
                                <div class="d-flex justify-content-around my-2 mx-auto itemRWD">
                                    <div class="w-100 d-flex justify-content-end">
                                        <a class="btn btn-primary me-3 mb-2 p-2 d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#f94" class="bi bi-bag-fill me-1" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                                <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z"/>
                                            </svg>
                                            直接購買
                                        </a>
                                        <button type="button" class="btn btn-primary me-3 mb-2 p-2 d-flex align-items-center joinCart">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart me-1" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                                <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                                            </svg>
                                            加入購物車
                                        </button>
                                        <button type="button" class="btn btn-primary me-lg-3 mb-2 p-2 d-none d-md-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ccc" class="bi bi-heart-fill me-1" viewBox="0,0,16,16" preserveAspectRatio="xMidYMid meet">
                                                <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                                            </svg>
                                            放入收藏
                                        </button>
                                    </div>
                                </div> 
                                
                            </div>
                        </div>
                    </div>
                    <!--細項說明-->
                    <div class="row justify-content-center mb-3 mt-lg-4">
                        <div class="accordion col-lg-10 border rounded-2 px-0 my-2" id="itemIntro">
                            <div class="card-header">
                                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                    <li class="nav-item">
                                        <button class="nav-link primaryText active" data-bs-toggle="tab" data-bs-target="#itemIntro1" type="button" role="tab">商品介紹</button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#itemIntro2" type="button" role="tab">運送資訊</button>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="itemIntro1" role="tabpanel">
                                    <div class="card-body mx-2">
                                        <h5 class="card-title fw-bold">水手牌 超級蛋糕粉低筋麵粉</h5>
                                        <p class="card-text">
                                        <ul class="text-start list-unstyled">
                                            <li class="row w-auto my-3 border-bottom justify-content-center">
                                                <div class="col-3">淨重</div>
                                                <div class="col-9">1kg±5%</div>
                                            </li>
                                            <li class="row w-auto my-3 border-bottom justify-content-center">
                                                <div class="col-3">產地</div>
                                                <div class="col-9">台灣</div>
                                            </li>
                                            <li class="row w-auto my-3 border-bottom justify-content-center">
                                                <div class="col-3">製造商</div>
                                                <div class="col-9">聯華製粉食品股份有限公司</div>
                                            </li>
                                            <li class="row w-auto my-3 border-bottom justify-content-center">
                                                <div class="col-3">成分</div>
                                                <div class="col-9">小麥麵粉、小麥澱粉、山藥粉、脂肪酸蔗糖酯<br>
                                                    蛋白質: 6.0~7.0(%)<br>
                                                    濕筋值: 18.0~19.5(%)<br>
                                                    灰　份: 0.35~0.38(%) </div>
                                            </li>
                                            <li class="row w-auto my-3 border-bottom justify-content-center">
                                                <div class="col-3">保存期限</div>
                                                <div class="col-9">12個月(未開封)</div>
                                            </li>
                                            <li class="row w-auto my-3 border-bottom justify-content-center">
                                                <div class="col-3">保存方式</div>
                                                <div class="col-9">請置於常溫乾燥陰涼處保存，避免高溫潮濕；開封後請盡速用畢，未用完部份請密封後冷藏保存。
                                                </div>
                                            </li>
                                            <li class="row w-auto my-3 border-bottom justify-content-center">
                                                <div class="col-3">運送方式</div>
                                                <div class="col-9">常溫配送</div>
                                            </li>
                                            <li class="row w-auto my-3 border-bottom justify-content-center">
                                                <div class="col-3">產品特色</div>
                                                <div class="col-9">全國唯一日本規格蛋糕專用麵粉，擁有超強保水性，完美呈現蛋糕蓬鬆組織。
                                                    不易出筋，操作時更加便利
                                                    保水性佳，不易老化
                                                    成品組織細緻，口感綿密柔軟</div>
                                            </li>
                                            <li class="row w-auto my-3 border-bottom justify-content-center">
                                                <div class="col-3">產品用途</div>
                                                <div class="col-9">西點蛋糕、手工餅乾、和菓子、銅鑼燒、天婦羅粉</div>
                                            </li>
                                            <li class="row w-auto my-3 justify-content-center">
                                                <div class="col-3">注意事項</div>
                                                <div class="col-9">
                                                    過敏原：本產品含有麩質(小麥)製品，生產此產品之廠房亦處理含大豆成分之產品，對其過敏體質者請避免食用</div>
                                            </li>
                                        </ul>
                                        </p>
                                    </div>
                                </div>
                                <div class="tab-pane" id="itemIntro2" role="tabpanel">
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold">運費說明</h5>
                                        <p class="card-text">
                                            <table class="w-100 transInfo">
                                                <tr>
                                                    <th>配送方式</th>
                                                    <th>運費計算(單次/元)</th>
                                                    <th>免運門檻</th>
                                                </tr>
                                                <tr>
                                                    <td>超商常溫</td>
                                                    <td>運費$120元</td>
                                                    <td rowspan="2" style="border-left: 2px solid #543c26;">滿$1500元免運費</td>
                                                </tr>
                                                <tr>
                                                    <td>宅配常溫</td>
                                                    <td>運費$180元</td>
                                                </tr>
                                                <tr>
                                                    <td>超商冷藏</td>
                                                    <td>運費$290元</td>
                                                    <td rowspan="2" style="border-left: 2px solid #543c26;">滿$2000元免運費</td>
                                                </tr>
                                                
                                                <tr>
                                                    <td>宅配冷藏</td>
                                                    <td>運費$400元</td>
                                                </tr>
                                                <tr>
                                                    <td>自取</td>
                                                    <td>不須運費</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" class="text-start ps-2 pe-2"><strong>免運排除條件</strong><br>為了維持出貨品質，部份大材積商品將調整成整箱購，不再單售，造成您的不便，敬請見諒，快樂羊食品感謝您的支持與愛護。<br>
                                                        ※大材積商品、玻璃品因物流運送限制，故不在此免運門檻優惠中。<br>
                                                        ※外島及特定地區(參考特定出貨地區表)不在此優惠條件，需加收費用將由客服人員聯繫後額外收取。<br>
                                                        ※常溫單筆訂單西部限40公斤、東部限20公斤以內，超過需加收費用將由客服人員聯繫後額外收取。<br>
                                                        ※若商品溫層不同，運費無法合併計算。<br>
                                                        ※冷藏冷凍單筆訂單限20公斤以內，超過需加收費用將由客服人員聯繫後額外收取。
                                                    </td>
                                                </tr>
                                            </table>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <!--相關商品-->
            <div class="itemSet">
                <div class="h3 text-center item-title"><a class="text-decoration-none primaryText" href="#">相關商品</a></div>
                <div class="container">
                    <div class="row row-cols-2 row-cols-lg-4 g-2 mb-2">
                        <div class="col">
                            <div class="border border-2 rounded-2 item h-100 d-flex flex-column justify-content-between"
                                style="color:black">
                                <a href="product.html" class="text-decoration-none">
                                    <img src="assets/image/all_items/水手牌_特級粉心粉中筋麵粉.jpg" class="card-img-top" alt="商品圖">
                                </a>
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">水手牌 特級粉心粉中筋麵粉1kg</h5>
                                    <p class="card-text pb-2">NT$75</p>
                                    <div class="btnSet d-flex justify-content-between">
                                        <button href="#" class="btn btn-primary cartBtn" data-bs-toggle="modal"
                                            data-bs-target="#WAllProposeFlour">加入購物車</button>
                                        <!--彈出視窗-->
                                        <div class="modal fade modalInfo" id="WAllProposeFlour" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered mx-auto">
                                                <div class="modal-content position-relative p-2">
                                                    <div class="container open">
                                                        <button type="button" class="btn-close position-absolute top-0 end-0"
                                                            data-bs-dismiss="modal"></button>
                                                        <!--內容-->
                                                        <div class="row gx-3 pt-3 pe-2 border-2 mx-auto">
                                                            <div class=" col-12 col-lg-4 py-lg-2 position-relative p-1">
                                                                <img src="assets/image/all_items/水手牌_特級粉心粉中筋麵粉.jpg" alt="..."
                                                                    class="img-fluid border border-2 rounded-2 me-5">
        
                                                                <button href="#"
                                                                    class="align-middle heart d-lg-none position-absolute pt-1"
                                                                    style="right:-10px;bottom:-8px;"><svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="40"
                                                                        height="40" fill="#ccc" class="bi bi-heart-fill"
                                                                        viewBox="0,0,16,16" preserveAspectRatio="xMidYMid meet">
                                                                        <path fill-rule="evenodd"
                                                                            d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                                                    </svg>
                                                                </button>
        
                                                            </div>
                                                            <div class="col-12 col-lg-8 mt-lg-3 pt-2 mb-lg-2">
                                                                <h5 class="h4 fw-bold ms-2">水手牌 特級粉心粉中筋麵粉1kg</h5>
                                                                <p class="mt-lg-1">
                                                                    <!--商品選項-->
                                                                <div class="d-flex justify-content-start px-2">
                                                                    <button type="button" class="itemType me-2">11</button>
                                                                    <button type="button" class="itemType">22</button>
                                                                </div>
                                                                <div
                                                                    class="d-flex justify-content-between align-items-top mt-lg-5 mt-2 mb-lg-2">
                                                                    <!--商品單價-->
                                                                    <div class="card-text mt-2 ms-2 my-lg-auto">NT $75</div>
                                                                    <!--商品數量-->
                                                                    <div class="d-lg-flex justify-content-between px-2"
                                                                        role="group">
                                                                        <button type="button"
                                                                            class="btn btn-primary me-3">-</button>
                                                                        <span class="my-auto">1</span>
                                                                        <button type="button"
                                                                            class="btn btn-primary ms-3 mx-lg-3">+</button>
                                                                         
                                                                    </div>
                                                                </div>
                                                                </p>
                                                                <!--操作選項-->
                                                                <div class="d-flex justify-content-around my-2 mx-auto itemRWD">
                                                                    <div class="w-100 d-flex justify-content-end">
                                                                        <a
                                                                            class="btn btn-primary me-3 mb-2 p-2 d-flex align-items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="#f94"
                                                                                class="bi bi-bag-fill me-1" viewBox="0 0 16 16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path
                                                                                    d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z" />
                                                                            </svg>
                                                                            直接購買
                                                                        </a>
                                                                        <button type="button"
                                                                            class="btn btn-primary me-lg-3 mb-2 p-2 d-flex align-items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="currentColor"
                                                                                class="bi bi-cart me-1" viewBox="0 0 16 16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path
                                                                                    d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                                                                            </svg>
                                                                            加入購物車
                                                                        </button>
                                                                        <button type="button"
                                                                            class="btn btn-primary me-lg-1 mb-2 d-none d-lg-block">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="#ccc" class="bi bi-heart-fill"
                                                                                viewBox="0,0,16,16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path fill-rule="evenodd"
                                                                                    d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                                                            </svg>
                                                                            放入收藏
                                                                        </button>
                                                                    </div>
                                                                </div>
        
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="align-middle heart"><svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                height="32" fill="#ccc" class="bi bi-heart-fill" viewBox="0,0,16,16"
                                                preserveAspectRatio="xMidYMid meet">
                                                <path fill-rule="evenodd"
                                                    d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="border border-2 rounded-2 item h-100 d-flex flex-column justify-content-between"
                                style="color:black">
                                <a href="product.html" class="text-decoration-none">
                                    <img src="assets/image/all_items/水手牌_特級強力粉高筋麵粉.jpg" class="card-img-top" alt="商品圖">
                                </a>
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">水手牌 特級強力粉高筋麵粉1kg</h5>
                                    <p class="card-text pb-2">NT$90</p>
                                    <div class="btnSet d-flex justify-content-between">
                                        <button href="#" class="btn btn-primary cartBtn" data-bs-toggle="modal"
                                            data-bs-target="#WBreadFlour">加入購物車</button>
                                        <!--彈出視窗-->
                                        <div class="modal fade modalInfo" id="WBreadFlour" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered mx-auto">
                                                <div class="modal-content position-relative p-2">
                                                    <div class="container open">
                                                        <button type="button" class="btn-close position-absolute top-0 end-0"
                                                            data-bs-dismiss="modal"></button>
                                                        <!--內容-->
                                                        <div class="row gx-3 pt-3 pe-2 border-2 mx-auto">
                                                            <div class=" col-12 col-lg-4 py-lg-2 position-relative p-1">
                                                                <img src="assets/image/all_items/水手牌_特級強力粉高筋麵粉.jpg" alt="..."
                                                                    class="img-fluid border border-2 rounded-2 me-5">
        
                                                                <button href="#"
                                                                    class="align-middle heart d-lg-none position-absolute pt-1"
                                                                    style="right:-10px;bottom:-8px;"><svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="40"
                                                                        height="40" fill="#ccc" class="bi bi-heart-fill"
                                                                        viewBox="0,0,16,16" preserveAspectRatio="xMidYMid meet">
                                                                        <path fill-rule="evenodd"
                                                                            d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                                                    </svg>
                                                                </button>
        
                                                            </div>
                                                            <div class="col-12 col-lg-8 mt-lg-3 pt-2 mb-lg-2">
                                                                <h5 class="h4 fw-bold ms-2">水手牌 特級強力粉高筋麵粉1kg</h5>
                                                                <p class="mt-lg-1">
                                                                    <!--商品選項-->
                                                                <div class="d-flex justify-content-start px-2">
                                                                    <button type="button" class="itemType me-2">11</button>
                                                                    <button type="button" class="itemType">22</button>
                                                                </div>
                                                                <div
                                                                    class="d-flex justify-content-between align-items-top mt-lg-5 mt-2 mb-lg-2">
                                                                    <!--商品單價-->
                                                                    <div class="card-text mt-2 ms-2 my-lg-auto">NT $90</div>
                                                                    <!--商品數量-->
                                                                    <div class="d-lg-flex justify-content-between px-2"
                                                                        role="group">
                                                                        <button type="button"
                                                                            class="btn btn-primary me-3">-</button>
                                                                        <span class="my-auto">1</span>
                                                                        <button type="button"
                                                                            class="btn btn-primary ms-3 mx-lg-3">+</button>
                                                                         
                                                                    </div>
                                                                </div>
                                                                </p>
                                                                <!--操作選項-->
                                                                <div class="d-flex justify-content-around my-2 mx-auto itemRWD">
                                                                    <div class="w-100 d-flex justify-content-end">
                                                                        <a
                                                                            class="btn btn-primary me-3 mb-2 p-2 d-flex align-items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="#f94"
                                                                                class="bi bi-bag-fill me-1" viewBox="0 0 16 16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path
                                                                                    d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z" />
                                                                            </svg>
                                                                            直接購買
                                                                        </a>
                                                                        <button type="button"
                                                                            class="btn btn-primary me-lg-3 mb-2 p-2 d-flex align-items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="currentColor"
                                                                                class="bi bi-cart me-1" viewBox="0 0 16 16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path
                                                                                    d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                                                                            </svg>
                                                                            加入購物車
                                                                        </button>
                                                                        <button type="button"
                                                                            class="btn btn-primary me-lg-1 mb-2 d-none d-lg-block">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="#ccc" class="bi bi-heart-fill"
                                                                                viewBox="0,0,16,16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path fill-rule="evenodd"
                                                                                    d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                                                            </svg>
                                                                            放入收藏
                                                                        </button>
                                                                    </div>
                                                                </div>
        
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="align-middle heart"><svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                height="32" fill="#ccc" class="bi bi-heart-fill" viewBox="0,0,16,16"
                                                preserveAspectRatio="xMidYMid meet">
                                                <path fill-rule="evenodd"
                                                    d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="border border-2 rounded-2 item h-100 d-flex flex-column justify-content-between"
                                style="color:black">
                                <a href="product.html" class="text-decoration-none">
                                    <img src="/image/all_items/水手牌_全力粉全麥麵粉.jpg" class="card-img-top" alt="商品圖">
                                </a>
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">水手牌 全力粉全麥麵粉1kg</h5>
                                    <p class="card-text pb-2">NT$90</p>
                                    <div class="btnSet d-flex justify-content-between">
                                        <button href="#" class="btn btn-primary cartBtn" data-bs-toggle="modal"
                                            data-bs-target="#WWheatFlour">加入購物車</button>
                                        <!--彈出視窗-->
                                        <div class="modal fade modalInfo" id="WWheatFlour" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered mx-auto">
                                                <div class="modal-content position-relative p-2">
                                                    <div class="container open">
                                                        <button type="button" class="btn-close position-absolute top-0 end-0"
                                                            data-bs-dismiss="modal"></button>
                                                        <!--內容-->
                                                        <div class="row gx-3 pt-3 pe-2 border-2 mx-auto">
                                                            <div class=" col-12 col-lg-4 py-lg-2 position-relative p-1">
                                                                <img src="assets/image/all_items/法芙娜_瓜納拉黑巧克力鈕扣200g.jpg" alt="..."
                                                                    class="img-fluid border border-2 rounded-2 me-5">
        
                                                                <button href="#"
                                                                    class="align-middle heart d-lg-none position-absolute pt-1"
                                                                    style="right:-10px;bottom:-8px;"><svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="40"
                                                                        height="40" fill="#ccc" class="bi bi-heart-fill"
                                                                        viewBox="0,0,16,16" preserveAspectRatio="xMidYMid meet">
                                                                        <path fill-rule="evenodd"
                                                                            d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                                                    </svg>
                                                                </button>
        
                                                            </div>
                                                            <div class="col-12 col-lg-8 mt-lg-3 pt-2 mb-lg-2">
                                                                <h5 class="h4 fw-bold ms-2">水手牌 全力粉全麥麵粉1kg</h5>
                                                                <p class="mt-lg-1">
                                                                    <!--商品選項-->
                                                                <div class="d-flex justify-content-start px-2">
                                                                    <button type="button" class="itemType me-2">11</button>
                                                                    <button type="button" class="itemType">22</button>
                                                                </div>
                                                                <div
                                                                    class="d-flex justify-content-between align-items-top mt-lg-5 mt-2 mb-lg-2">
                                                                    <!--商品單價-->
                                                                    <div class="card-text mt-2 ms-2 my-lg-auto">NT $90</div>
                                                                    <!--商品數量-->
                                                                    <div class="d-lg-flex justify-content-between px-2"
                                                                        role="group">
                                                                        <button type="button"
                                                                            class="btn btn-primary me-3">-</button>
                                                                        <span class="my-auto">1</span>
                                                                        <button type="button"
                                                                            class="btn btn-primary ms-3 mx-lg-3">+</button>
                                                                         
                                                                    </div>
                                                                </div>
                                                                </p>
                                                                <!--操作選項-->
                                                                <div class="d-flex justify-content-around my-2 mx-auto itemRWD">
                                                                    <div class="w-100 d-flex justify-content-end">
                                                                        <a
                                                                            class="btn btn-primary me-3 mb-2 p-2 d-flex align-items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="#f94"
                                                                                class="bi bi-bag-fill me-1" viewBox="0 0 16 16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path
                                                                                    d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z" />
                                                                            </svg>
                                                                            直接購買
                                                                        </a>
                                                                        <button type="button"
                                                                            class="btn btn-primary me-lg-3 mb-2 p-2 d-flex align-items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="currentColor"
                                                                                class="bi bi-cart me-1" viewBox="0 0 16 16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path
                                                                                    d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                                                                            </svg>
                                                                            加入購物車
                                                                        </button>
                                                                        <button type="button"
                                                                            class="btn btn-primary me-lg-1 mb-2 d-none d-lg-block">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="#ccc" class="bi bi-heart-fill"
                                                                                viewBox="0,0,16,16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path fill-rule="evenodd"
                                                                                    d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                                                            </svg>
                                                                            放入收藏
                                                                        </button>
                                                                    </div>
                                                                </div>
        
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="align-middle heart"><svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                height="32" fill="#ccc" class="bi bi-heart-fill" viewBox="0,0,16,16"
                                                preserveAspectRatio="xMidYMid meet">
                                                <path fill-rule="evenodd"
                                                    d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="border border-2 rounded-2 item h-100 d-flex flex-column justify-content-between"
                                style="color:black">
                                <a href="product.html" class="text-decoration-none">
                                    <img src="/image/all_items/水手牌_法國麵包粉.jpg" class="card-img-top" alt="商品圖">
                                </a>
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">水手牌 法國麵包粉1kg</h5>
                                    <p class="card-text pb-2">NT$90</p>
                                    <div class="btnSet d-flex justify-content-between">
                                        <button href="#" class="btn btn-primary cartBtn" data-bs-toggle="modal"
                                            data-bs-target="#WBreadCrumb">加入購物車</button>
                                        <!--彈出視窗-->
                                        <div class="modal fade modalInfo" id="WBreadCrumb" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered mx-auto">
                                                <div class="modal-content position-relative p-2">
                                                    <div class="container open">
                                                        <button type="button" class="btn-close position-absolute top-0 end-0"
                                                            data-bs-dismiss="modal"></button>
                                                        <!--內容-->
                                                        <div class="row gx-3 pt-3 pe-2 border-2 mx-auto">
                                                            <div class=" col-12 col-lg-4 py-lg-2 position-relative p-1">
                                                                <img src="assets/image/all_items/水手牌_法國麵包粉.jpg" alt="..."
                                                                    class="img-fluid border border-2 rounded-2 me-5">
        
                                                                <button href="#"
                                                                    class="align-middle heart d-lg-none position-absolute pt-1"
                                                                    style="right:-10px;bottom:-8px;"><svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="40"
                                                                        height="40" fill="#ccc" class="bi bi-heart-fill"
                                                                        viewBox="0,0,16,16" preserveAspectRatio="xMidYMid meet">
                                                                        <path fill-rule="evenodd"
                                                                            d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                                                    </svg>
                                                                </button>
        
                                                            </div>
                                                            <div class="col-12 col-lg-8 mt-lg-3 pt-2 mb-lg-2">
                                                                <h5 class="h4 fw-bold ms-2">水手牌 法國麵包粉1kg</h5>
                                                                <p class="mt-lg-1">
                                                                    <!--商品選項-->
                                                                <div class="d-flex justify-content-start px-2">
                                                                    <button type="button" class="itemType me-2">11</button>
                                                                    <button type="button" class="itemType">22</button>
                                                                </div>
                                                                <div
                                                                    class="d-flex justify-content-between align-items-top mt-lg-5 mt-2 mb-lg-2">
                                                                    <!--商品單價-->
                                                                    <div class="card-text mt-2 ms-2 my-lg-auto">NT $90</div>
                                                                    <!--商品數量-->
                                                                    <div class="d-lg-flex justify-content-between px-2"
                                                                        role="group">
                                                                        <button type="button"
                                                                            class="btn btn-primary me-3">-</button>
                                                                        <span class="my-auto">1</span>
                                                                        <button type="button"
                                                                            class="btn btn-primary ms-3 mx-lg-3">+</button>
                                                                         
                                                                    </div>
                                                                </div>
                                                                </p>
                                                                <!--操作選項-->
                                                                <div class="d-flex justify-content-around my-2 mx-auto itemRWD">
                                                                    <div class="w-100 d-flex justify-content-end">
                                                                        <a
                                                                            class="btn btn-primary me-3 mb-2 p-2 d-flex align-items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="#f94"
                                                                                class="bi bi-bag-fill me-1" viewBox="0 0 16 16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path
                                                                                    d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z" />
                                                                            </svg>
                                                                            直接購買
                                                                        </a>
                                                                        <button type="button"
                                                                            class="btn btn-primary me-lg-3 mb-2 p-2 d-flex align-items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="currentColor"
                                                                                class="bi bi-cart me-1" viewBox="0 0 16 16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path
                                                                                    d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                                                                            </svg>
                                                                            加入購物車
                                                                        </button>
                                                                        <button type="button"
                                                                            class="btn btn-primary me-lg-1 mb-2 d-none d-lg-block">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                                height="16" fill="#ccc" class="bi bi-heart-fill"
                                                                                viewBox="0,0,16,16"
                                                                                preserveAspectRatio="xMidYMid meet">
                                                                                <path fill-rule="evenodd"
                                                                                    d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                                                            </svg>
                                                                            放入收藏
                                                                        </button>
                                                                    </div>
                                                                </div>
        
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="align-middle heart"><svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                height="32" fill="#ccc" class="bi bi-heart-fill" viewBox="0,0,16,16"
                                                preserveAspectRatio="xMidYMid meet">
                                                <path fill-rule="evenodd"
                                                    d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="itemLink text-end p-2">
                        <a href="#" class="btn btn-primary">看更多
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-right-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                <path d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z"/>
                            </svg>
                        </a>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <!--頁尾-->
    <div class="position-relative pad">
        <div class="coverFooter position-absolute bottom-0 start-0 vw-100" style="background-color: #fff;z-index: 1080;"></div>
        <div class="footer secondaryText">
            <div class="position-relative d-flex flex-column justify-content-center">
                <img src="assets/image/web_design/footer.jpg" class="img-fluid" alt="...">
                
                <span class="position-absolute top-50 start-50 translate-middle">用心選材 用愛烘焙</span>
                
            </div>
            <div class="text-start primaryText secondaryBack pb-2">
            © Copyright 2025 快樂羊食品有限公司
            </div>
            
        </div>
    </div>
    
    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
</body>