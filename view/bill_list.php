<?php
    use Src\Http\Session;
    //若未登入則重新導向
    if(Session::get('state')!==true) header('Location: '.BASE_URL.'auth'); 
?>
                <!-- <div class="row justify-content-center mb-3 mt-lg-4">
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
                                    <h5 class="card-title fw-bold"><?php //echo isset($item_name)?"$item_name":"Something WrongT^T" ?></h5>
                                    <p class="card-text">
                                    <ul class="text-start list-unstyled infoDesc">
                                        <?php
                                        // echo (isset($item_spec) && !empty($item_spec))?"<li class=\"my-3 border-bottom\">
                                        //                         <div class=\"col-3 desTitle\">淨重</div>
                                        //                         <div class=\"col-9 desContent\">$item_spec</div>
                                        //                     </li>":"";
                                        // echo (isset($item_place) && !empty($item_place))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                        //                         <div class=\"col-3\">產地</div>
                                        //                         <div class=\"col-9\">$item_place</div>
                                        //                     </li>":"";
                                        // echo (isset($item_manufacture) && !empty($item_manufacture))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                        //                         <div class=\"col-3\">製造商</div>
                                        //                         <div class=\"col-9\">$item_manufacture</div>
                                        //                     </li>":"";
                                        // echo (isset($item_ingredient) && !empty($item_ingredient))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                        //                         <div class=\"col-3\">成分</div>
                                        //                         <div class=\"col-9\">$item_ingredient</div>
                                        //                     </li>":"";
                                        // echo (isset($item_conserve_time) && !empty($item_conserve_time))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                        //                         <div class=\"col-3\">保存期限</div>
                                        //                         <div class=\"col-9\">$item_conserve_time</div>
                                        //                     </li>":"";
                                        // echo (isset($item_conserve_way) && !empty($item_conserve_way))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                        //                         <div class=\"col-3\">保存方式</div>
                                        //                         <div class=\"col-9\">$item_conserve_way</div>
                                        //                     </li>":"";
                                        // echo (isset($item_deliver) && !empty($item_deliver))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                        //                         <div class=\"col-3\">運送方式</div>
                                        //                         <div class=\"col-9\">".($item_deliver==0?'常溫運送':'冷藏運送')."</div>
                                        //                     </li>":"";
                                        // echo (isset($item_feature) && !empty($item_feature))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                        //                         <div class=\"col-3\">產品特色</div>
                                        //                         <div class=\"col-9\">$item_feature</div>
                                        //                     </li>":"";
                                        // echo (isset($item_apply) && !empty($item_apply))?"<li class=\"row w-auto my-3 border-bottom justify-content-center\">
                                        //                         <div class=\"col-3\">產品用途</div>
                                        //                         <div class=\"col-9\">$item_apply</div>
                                        //                     </li>":"";
                                        // echo (isset($item_warning) && !empty($item_warning))?"<li class=\"row w-auto my-3 justify-content-center\">
                                        //                         <div class=\"col-3\">注意事項</div>
                                        //                         <div class=\"col-9\">$item_warning</div>
                                        //                     </li>":"";
                                        ?>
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
    </article> -->