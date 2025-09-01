<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap_self/bootstrap.css">
    <link rel="stylesheet" href="CSS/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
    <script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.14.0/jquery.validate.min.js"></script>
    <script src="http://jqueryvalidation.org/files/dist/additional-methods.min.js"></script>
    <style type="text/css">
        .error {
            margin-top: 0.5rem;
            color: red;
            font-size: medium;
            font-weight: normal;
        }
    </style>
    <title>註冊/登入頁</title>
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
<!--內容-->
    <!--標題-->
    <div class="card bg-dark text-white">
        <div class="padTop"></div>
        <img src="image/web_design/login.jpg" class="card-img" alt="..." style="opacity: 0.7;">
        <div class="card-img-overlay d-flex justify-content-center align-items-center">
            <p class="titleLogin">會員註冊/登入</p>
        </div>
    </div>
    <!--表單-->
    <div class="container pad mt-5 mb-2">
        <div class="row row-cols-1 justify-content-center">
            <!--標題-->
            <div class="col-12"></div>
            <!--切換鍵-->
            <div class="col-12 text-center coverNoShow">
                <div class="btn-group" role="group" aria-label="Basic example">
                    <button type="button" class="btn btn-primary btn-lg active" id="registerBtn">註冊</button>
                    <button type="button" class="btn btn-primary btn-lg" id="loginBtn">登入</button>
                </div>
            </div>
            <div class="col-12 col-lg-6 p-4 my-4">
                <!--註冊-->
                <form action="check.php?type=register" class="row g-3 p-4 border border-2 rounded-3" id="register" role="form" method="POST">
                    <!--姓名-->
                    <div class="col-md-6">
                        <label for="name" class="form-label">姓名 *</label>
                        <input type="text" class="form-control" id="name" name="name">
                    </div>
                    <!--生日-->
                    <div class="col-md-6">
                        <label for="birthday" class="form-label">生日</label>
                        <input type="text" class="form-control" id="birthday" name="birthday" placeholder="YYYY/MM/DD">
                    </div>
                    <!--電話-->
                    <div class="col-12">
                        <label for="phone" class="form-label">連絡電話 *</label>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder="為方便聯繫，請輸入您的手機號碼">
                    </div>
                    <!--信箱-->
                    <div class="col-12">
                        <label for="mail" class="form-label">信箱</label>
                        <input type="text" class="form-control" id="mail" name="mail">
                    </div>
                    <!--地址-->
                    <script>
                        $(function(){
                            $.ajax({
                                url:"check.php?type=address",
                                //傳送資料
                                data:{class:'city'},
                                type:'POST',
                                dataType: 'json',
                                success: function(city){
                                    for(let i=0;i<city_num;i++){
                                        
                                    }
                                    $("#address>div:first>select").append()
                                }
                            })
                        })
                    </script>
                    <div class="col-12">
                        <label for="address" class="form-label">地址</label>
                        <div id="address" class="d-flex justify-content-between align-items-stretch flex-wrap">
                            <div>
                                <select name="city" class="border rounded-2">
                                    <option selected>&emsp;&emsp;&emsp;</option>
                                    <option>高雄</option>
                                </select>
                            </div>
                            <div>
                                <select name="district" class="border rounded-2">
                                    <option selected>&emsp;&emsp;</option>
                                    <option>鳳山</option>
                                </select>
                                區
                            </div>    
                            <div>
                            <input type="text" name="road" size="5" class="border rounded-2" placeholder="里/號/樓">
                                路
                            </div>
                            <input type="text" name="rest" size="15" class="border rounded-2" placeholder="里/號/樓">
                        
                        </div>
                        
                    </div>
                    <!--密碼-->
                    <div class="col-md-6">
                        <label for="pwdR" class="form-label">密碼 *</label>
                        <input type="password" class="form-control" id="pwdR" name="pwdR" placeholder="請使用8到15位字符">
                    </div>
                    <!--密碼確認-->
                    <div class="col-md-6">
                        <label for="pwdCheck" class="form-label">確認密碼 *</label>
                        <input type="password" class="form-control" id="pwdCheck" name="pwdCheck">
                    </div>
                    <div class="col-12 d-flex justify-content-center h5 mt-4">
                        <div class="d-flex align-items-top">
                            <input class="form-check-input my-auto me-2" type="radio" name="law" id="law" value="" aria-label="...">
                            <label class="form-check-label" for="law">
                                我已閱讀並同意<a href="#" alt="" class="">服務條款</a>與<a href="#" alt="" class="">隱私權政策</a>
                            </label>
                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary w-25 mt-2">註冊</button>
                    </div>
                </form>
                <div id="login">
                    <!--登入-->
                    <form action="check.php?type=login" class="row g-3 p-4 border border-2 rounded-3" id="loginForm" role="form" method="POST">
                        <!--帳號-->
                        <div class="col-12">
                            <label for="account" class="form-label">帳號</label>
                            <input type="text" class="form-control" id="account" name="account" placeholder="信箱地址/連絡電話">
                        </div>
                        <!--密碼-->
                        <div class="col-12">
                            <label for="pwdL" class="form-label">密碼</label>
                            <input type="password" class="form-control" id="pwdL" name="pwdL" placeholder="區分大小寫">
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary loginbtn">登入</button>
                        </div>
                        
                    </form>
                    <div class="d-flex justify-content-end pt-2">
                        <button type="button" class="pwForget btn btn-primary">忘記密碼</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!--頁尾-->
    <?php include("share/footer.php");?>
    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
</body>

</html>