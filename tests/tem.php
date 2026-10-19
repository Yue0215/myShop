<?php use Support\Util; ?>
<!--結帳流程圖示-->
    <div class="d-flex justify-content-center align-items-center my-5">
        <div class="priBack rounded-circle p-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="var(--secondaryColor)" class="bi bi-cart-fill m-2" viewBox="0 0 16 16">
                <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
            </svg>
        </div>
        <div class="priBack mx-1 rounded-2" style="height:0.3rem;width:min(8rem,10vw);"></div>
        <div class="priBack rounded-circle p-1">       
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="var(--secondaryColor)" class="bi bi-person-lines-fill m-2" viewBox="0 0 16 16">
                <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5 6s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zM11 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1zm2 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1z"/>
            </svg>
        </div>
        <div class="secBack mx-1 rounded-2" style="height:0.3rem;width:min(8rem,10vw);"></div>
        <div class="secBack rounded-circle p-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#999" class="bi bi-ui-checks m-2" viewBox="0 0 16 16">
                <path d="M7 2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5zM2 1a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2zm0 8a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2zm.854-3.646a.5.5 0 0 1-.708 0l-1-1a.5.5 0 1 1 .708-.708l.646.647 1.646-1.647a.5.5 0 1 1 .708.708zm0 8a.5.5 0 0 1-.708 0l-1-1a.5.5 0 0 1 .708-.708l.646.647 1.646-1.647a.5.5 0 0 1 .708.708zM7 10.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5zm0-5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0 8a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5"/>
            </svg>
        </div>
    </div>


    <!--結帳資訊-->
    <div class="container">
        <form id="billInfo" class=""> 
            <div class="row g-5">
                <div class="col-12 col-lg-6">
                    <h2 class="text-center mb-5">訂購商品</h2>
                    <div class="row row-cols-1 g-3">
                    <?php
                        if(!empty($cartItems)){
                            foreach($cartItems as $cartItem){
                                $pid= $cartItem->get('id');
                                $name= Util::escape($cartItem->get('name'));
                                $selectedOptions= $cartItem->get('selectedOptions');
                                $availableOptionInfo= $cartItem->get('availableOptionInfo');
                                // $imgPath= Util::escape($availableOptionInfo[$option]['img']);
                                // $optName= Util::escape($availableOptionInfo[$option]['name']);
                                // $price= $availableOptionInfo[$option]['price']*$quantity;
                                // $stock= $availableOptionInfo[$option]['price'];
                                
                                foreach($selectedOptions as $option=>$quantity){
                                    require BASE_PATH.'/resource/view/component/billItem.php';
                                }
                                
                            }
                            echo "<data class='w-100 text-end border-bottom border-2 mb-3 mt-5 fs-5 fw-bold priText' id='totalPrice' value='$totalPrice'>總金額 TWD $totalPrice</data>";
                        }
                    ?>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <h2 class="text-center mb-5">結帳資訊</h2>
                        <!--姓名-->
                        <div class="buyer">
                            <div class="my-4">
                                <label for="name" class="form-label">姓名</label>
                                <input type="text" class="form-control" id="bname" name="bname" value="">
                            </div>
                            <!--電話-->
                            <div class="my-4">
                                <label for="phone" class="form-label">連絡電話</label>
                                <input type="text" class="form-control" id="bphone" name="bphone" placeholder="為方便聯繫，請輸入您的手機號碼">
                            </div>
                            <!--運送方式-->
                            <div class="my-4">
                                <label for="deliver" class="form-label">運送方式</label>
                                <select class="form-select mb-2" name="deliver" aria-label="Default select example">
                                    <option selected disabled>請選擇商品運送方式</option>
                                    <option value="超商">超商</option>
                                    <option value="宅配">宅配</option>
                                    <option value="到店自取">到店自取</option>
                                </select>
                                <button type="button" class="btn fw-bold mb-5 mb-xl-0" data-bs-toggle="modal" data-bs-target="#freight">* 點此查看運費詳情</button>
                            </div>
                            <!--宅配地址-->
                            <div class="my-4 d-none">
                                <label for="homedeliver" class="form-label">宅配地址</label>
                                <input type="text" class="form-control mb-2" name="homedeliver">
                            </div>
                            <!--付款方式-->
                            <div class="my-4">
                                <label for="pay" class="form-label">付款方式</label>
                                <select class="form-select" name="payment" aria-label="Default select example">
                                    <option selected disabled>請選擇付款方式</option>
                                    <option value="貨到付款">貨到付款</option>
                                    <option value="信用卡/金融卡">信用卡/金融卡</option>
                                    <option value="ATM轉帳">ATM轉帳</option>
                                    <option value="超商代碼繳費">超商代碼繳費</option>
                                </select>
                            </div>
                            <!--寄送方式-->
                            <!--備註-->
                            <div class="my-4">
                                <label for="note" class="form-label">備註</label>
                                <textarea rows="5" class="form-control" id="paytype" name="paytype"></textarea>
                            </div>
                        </div>
                        <!--清除-->
                        <div class="text-end">
                            <button type="reset" class="btn btn-primary px-2 py-1 rounded-2 my-5">一鍵清除</button>
                        </div>
                </div>
                
                <!--頁面表單確認-->
                <div class="col-12 text-center">
                    <button type="submit" form="pay_info" class="btn btn-primary py-2 px-4 my-5 rounded-2 fs-5">確認結帳</button>
                </div>
            </div>
            <!--運費資訊-->
            <div class="modal fade" id="freight" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="modal-title priText fs-4 fw-bold">運費價格</div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            ...
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
