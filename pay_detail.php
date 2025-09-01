<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" /> -->
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="bootstrap_self/bootstrap.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    


    <title>快樂羊烘焙屋</title>
</head>
<body>
    <!--頁首-->
    <nav class="navbar opa  w-100 top-0 rounded-2" style="padding-bottom: 2rem;padding-top: 2rem;">
        <div class="container-fluid d-flex justify-content-center">
            <h2 class="secondaryText">快樂羊</h2>
            <a href="index.php" class="text-decoration-none"><img src="image/shop/logo.png" class="img-fluid d-inline-block" alt="logo" style="width:75px;"></a>
            <h2 class="secondaryText">烘焙屋</h2>            
        </div>
    </nav>
    <!--結帳流程圖示-->
    <div class="d-flex justify-content-center align-items-center mt-5 px-5">
        <div class="paystep done">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#ebe1d6" class="bi bi-cart-fill m-2" viewBox="0 0 16 16">
                <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
            </svg>
        </div>
        <span class="primaryBack mx-1 rounded-2" style="height:0.3em;width:6em;"></span>
        <div class="paystep yet">       
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#555" class="bi bi-person-lines-fill m-2" viewBox="0 0 16 16">
                <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5 6s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zM11 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1zm2 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1z"/>
            </svg>
        </div>
        <span class="secondaryBack mx-1 rounded-2" style="height:0.3em;width:6em;"></span>
        <div class="paystep yet">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#999" class="bi bi-ui-checks m-2" viewBox="0 0 16 16">
                <path d="M7 2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5zM2 1a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2zm0 8a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2zm.854-3.646a.5.5 0 0 1-.708 0l-1-1a.5.5 0 1 1 .708-.708l.646.647 1.646-1.647a.5.5 0 1 1 .708.708zm0 8a.5.5 0 0 1-.708 0l-1-1a.5.5 0 0 1 .708-.708l.646.647 1.646-1.647a.5.5 0 0 1 .708.708zM7 10.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5zm0-5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0 8a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5"/>
            </svg>
        </div>
    </div>
    <!--結帳資訊-->
       
    <div class="container pad">
        <form action="check.php?type=order&order=<?php echo $_GET['order']; ?>" id="pay_info" method="POST"> 
            <div class="row g-5">
                <div class="col-12 col-lg-6">
                    <!--訂購人資訊-->
                    <script>
                        function reset_buyer(){
                            $(".buyer input,.buyer select,.buyer textarea").value("");
                        }
                        $(function(){
                            $("select[name=\"deliver\"]").change(function(){
                                if($(this).val()==='宅配'){
                                    $("input[name=\"homedeliver\"]").parent().removeClass("d-none");
                                }else{
                                    $("input[name=\"homedeliver\"]").parent().addClass("d-none");
                                }
                            })
                        })
                    </script>
                    <h4 class="text-center mb-5">訂購人資訊</h4>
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
                                <a href="" target="_blank" class="text-decoration-none primaryText px-1">* 點此查看運費詳情</a>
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
                                    <option selected disabled>請選擇商品付款方式</option>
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
                            <button type="button" class="btn-primary px-2 py-1 rounded-2 mb-5" onclick="reset_buyer()">一鍵清除</button>
                        </div>
                    
                </div>
                <div class="col-12 col-lg-6">
                    <!--收件人資訊-->
                    <h4 class="text-center mb-5 mt-5 mt-md-0">收件人資訊</h4>
                    <!--同購買者-->
                    <div class="my-2 w-100 text-end">
                        <input class="form-check-input" type="checkbox" value="" name="receiver" id="receiver">
                        <label class="form-check-label">
                        同訂購人
                        </label>
                    </div>
                    <script>
                        function reset_receiver(){
                            $("#rname").val("");
                            $("#rphone").val("");
                        }
                        $(function(){
                            $("#receiver").change(function(){
                                // $(this).attr("select",)
                                $("#rname").val(($("#rname").val()===null || $("#rname").val()!==$("#bname").val())  ?$("#bname").val():"");
                                $("#rphone").val(($("#rphone").val()===null || $("#rphone").val()!==$("#bphone").val())  ?$("#bphone").val():"");                        })
                        })
                    </script>
                    <!--姓名-->
                    <div class="my-4">
                        <label for="name" class="form-label">姓名</label>
                        <input type="text" class="form-control" id="rname" name="rname" value="">
                    </div>
                    <!--電話-->
                    <div class="my-4">
                        <label for="phone" class="form-label">連絡電話</label>
                        <input type="text" class="form-control" id="rphone" name="rphone" placeholder="為方便聯繫，請輸入手機號碼">
                    </div>
                    <!--清除-->
                    <div class="text-end">
                        <button type="button" class="btn-primary px-2 py-1 rounded-2 mb-5" onclick="reset_receiver()">一鍵清除</button>
                    </div>
                </div>
                <!--頁面表單確認-->
                <div class="col-12 text-center">
                    <button type="submit" form="pay_info" class="btn-primary py-2 px-4 my-5 rounded-2 h5">確認</button>
                </div>
            </div>
        </form>
    </div>
        
    
    
    <!--頁尾-->
    <?php include("share/footer.php"); ?>
    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
</body>
</html>