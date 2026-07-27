
<!--內容-->
    <!-- <div class="card bg-dark text-white pad pt-lg-1 coverNoShow">
        <div class="padTop"></div>
        <img src="image/web_design/member.jpg" class="card-img" alt="..." style="opacity: 0.6;">
        <div class="card-img-overlay d-flex justify-content-center align-items-center">
            <p class="titleLogin">管理者介面</p>
        </div>
    </div> -->
    <!--麵包屑-->
    <!-- <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="p-md-5 p-4 primaryText">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none primaryText">首頁</a></li>
            <li class="breadcrumb-item" aria-current="page">類別商品</li>
            <li class="d-inline-block ms-auto">
                <a href="check.php?type=login&logout=1" class="text-decoration-none primaryBack secondaryText rounded-3 p-1 mt-1 h3" style="width:5em;height:1.5em;">登出</a>
            </li>
        </ol> -->
        <!-- <div class="w-100 text-end d-inline-block">
            <a href="check.php?logout=1" class="text-decoration-none primaryBack secondaryText rounded-3 p-1 h3" style="width:5em;height:1.5em;">登出</a>
        </div> -->
    <!-- </nav> -->
    <?php
        // $link = mysqli_connect('localhost', 'root', '', 'group_23', '3306');
        // mysqli_query($link, 'SET CHARACTER SET utf8');
        // mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
    ?>

<main>
    <!--網站資料-->
    <div class="container-md mt-3">
        <div class="row justify-content-center mb-3 mt-lg-4">
            <!--頭貼-->
            <div class="mx-0 my-5 pt-3">
                <h1 class="fw-bold mx-3">系統管理</h1>
                <div class="mx-3 titleAnimation managerTitle"></div>
            </div>
            <div class="col-12 rounded-2 px-0 mt-4">
                <ul class="nav nav-pills nav-fill" role="tablist">
                    <li class="nav-item text-center">
                        <button class="w-100 nav-link primaryText fs-4 active" data-bs-toggle="tab" data-bs-target="#shopInfo1" type="button" role="tab">會員管理</button>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <button class="w-100 nav-link primaryText fs-4" data-bs-toggle="tab" data-bs-target="#shopInfo2" type="button" role="tab">商品管理</button>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <button class="w-100 nav-link primaryText fs-4" data-bs-toggle="tab" data-bs-target="#shopInfo3" type="button" role="tab">訂單管理</button>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <button class="w-100 nav-link primaryText fs-4" data-bs-toggle="tab" data-bs-target="#shopInfo4" type="button" role="tab">張貼公告</button>
                        <div class="navdash mx-auto"></div>
                    </li>
                    <li class="nav-item text-center">
                        <button class="w-100 nav-link primaryText fs-4" data-bs-toggle="tab" data-bs-target="#shopInfo5" type="button" role="tab">會員反饋</button>
                        <div class="navdash mx-auto"></div>
                    </li>
                </ul>
                <div class="tab-content mt-3 px-3">
                    <!--會員管理-->
                    <div class="tab-pane show active" id="shopInfo1" role="tabpanel">
                        <div class="card-body mx-2 p-0">
                            <p class="card-text">
                                    <div class="row row-cols-2 row-cols-lg-4 g-1">
                                    <?php 
                                        $i=0;
                                        $assetsBasePath= ASSETS_BASE_PATH;
                                        // var_dump($memberInfo);
                                        //min-height:18rem;max-height:20rem;min-width:12rem;max-width:14rem
                                        // if($table=mysqli_query($link, "SELECT * FROM member_info")){
                                        //     while($m=mysqli_fetch_array($table)){
                                            foreach($memberInfo as $m){
                                                // var_dump($m);
                                                $id=$m['id']??"暫無資料";
                                                $img=$m['img_path']??"暫無資料";
                                                // var_dump($img);
                                                $name=$m['account']??"暫無資料";
                                                $bir=$m['birthday']??"暫無資料";
                                                $phone=$m['phone']??"暫無資料";
                                                $mail=$m['mail']??"暫無資料";
                                                $address=$m['address']??"暫無資料";
                                                // $pwd=$m['password']??"暫無資料";
                                                $note=$m['note']??"暫無資料";
                                                echo <<<HTML
                                                <div class="col editInfo p-2" style="">
                                                        <div class="border border-2 rounded-2 position-relative text-center h-100 py-2">
                                                            <!-- 更改 -->
                                                            <div class="modal fade" id="edit_info$i" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true" style="z-index:1090;">
                                                                <div class="modal-dialog modal-dialog-centered">
                                                                    <div class="modal-content border-0 secondaryBack primaryText" style="overflow:auto;">
                                                                        <form action="check.php?type=edit" id="member_edit$i" method="POST" class="valid">
                                                                            <div class="modal-body pt-3">
                                                                                <table class="w-100" style="border-collapse:separate;border-spacing: 1em;">
                                                                                    <tbody class="w-100">
                                                                                        <tr>
                                                                                            <th class="h5 text-center fw-bold">ID</th>
                                                                                            <td class="text-start ps-5"><input type="text" name="id" class="border-0 rounded-pill p-2 text-start" style="background-color: rgba(255,255,255,0.7);" value="$id"></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th class="h5 text-center fw-bold">頭貼</th>
                                                                                            
                                                                                            <td class="text-start ps-5">
                                                                                                <img src="$assetsBasePath$img" alt="會員頭貼" class="rounded-2" style="width:7rem;">
                                                                                                <input type="file" name="img" accept="image/*" class="py-1" style="width:5rem;">
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th  class="h5 text-center fw-bold">名稱</th>
                                                                                            <td class="text-start ps-5"><input type="text" name="membername" class="border-0 rounded-pill p-2" style="background-color: rgba(255,255,255,0.7);" value="$name"></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th  class="h5 text-center fw-bold">生日</th>
                                                                                            <td class="text-start ps-5"><input type="text" name="bir" class="border-0 rounded-pill p-2" style="background-color: rgba(255,255,255,0.7);" value="$bir"></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th  class="h5 text-center fw-bold">聯絡號碼</th>
                                                                                            <td class="text-start ps-5"><input type="text" name="phone" class="border-0 rounded-pill p-2" style="background-color: rgba(255,255,255,0.7);" value="$phone"></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th  class="h5 text-center fw-bold">信箱</th>
                                                                                            <td class="text-start ps-5"><input type="text" name="mail" class="border-0 rounded-pill p-2" style="background-color: rgba(255,255,255,0.7);" value="$mail"></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th  class="h5 text-center fw-bold">聯絡地址</th>
                                                                                            <td class="text-start ps-5"><input type="text" name="address" class="border-0 rounded-pill p-2" style="background-color: rgba(255,255,255,0.7);" value="$address"></td>
                                                                                        </tr>
                                                                                        <!-- <tr>
                                                                                            <th  class="h5 text-center fw-bold">密碼</th>
                                                                                            <td class="text-start ps-5"><input type="text" name="pwd" class="border-0 rounded-pill p-2" style="background-color: rgba(255,255,255,0.7);" value="$pwd"></td>
                                                                                        </tr> -->
                                                                                        <tr>
                                                                                            <th  class="h5 text-center fw-bold">備註</th>
                                                                                            <td class="text-start ps-5"><input type="text" name="note" class="border-0 rounded-pill p-2" style="background-color: rgba(255,255,255,0.7);" value="$note"></td>
                                                                                        </tr>
                                                                                    </tbody>    
                                                                                </table>
                                                                            </div>
                                                                            <div class="modal-footer border-0">
                                                                                <button type="button" class="btn btn-primary py-2 px-4 me-4" onclick='\$(this).parents("form:first").validate();if($(this).parents("form:first").valid()){\$(this).next().next().click();\$(this).next().click();}'>確認</button>
                                                                                <button type="button" class="d-none modalButton" data-bs-toggle="modal" data-bs-target="#edit_check$i"></button>
                                                                                <button type="button" class="btn btn-primary py-2 px-4" onclick="$('button[data-bs-target=&quot;#edit_info$i&quot;]').click()">取消</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal fade" id="edit_check$i" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true" style="z-index:1090;">
                                                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                                                    <div class="modal-content" style="background-color: #eee">
                                                                        <div class="my-3 border-0 text-center">
                                                                            <h4 class="modal-title primaryText fw-bold">確定要更改會員的資料嗎?</h4>
                                                                        </div>
                                                                        <div class="text-center border-0 m-3">
                                                                            <button type="button" form="member_edit$i" class="btn btn-primary me-4 py-2 px-4" data-bs-dismiss="modal" onclick='sessionStorage.setItem("scrollY", scrollY);form.submit();'>確認</a>
                                                                            <button type="button" class="btn btn-primary py-2 px-4" onclick="$('button[data-bs-target=&quot;#edit_check$i&quot;]').click()">取消</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- 刪除 -->
                                                            <div class="modal fade" id="del_info$i" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true" style="z-index:1090;">
                                                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                                                    <div class="modal-content" style="background-color: #eee">
                                                                        <div class="my-3 border-0 text-center">
                                                                            <h4 class="modal-title primaryText fw-bold">確定要刪除會員的資料嗎?</h4>
                                                                        </div>
                                                                        <div class="text-center border-0 m-3">
                                                                            <a href="check.php?type=del&id=$id" class="btn btn-primary me-4 py-2 px-4" data-bs-dismiss="modal">確認</a>
                                                                            <button type="button" class="btn btn-primary py-2 px-4" data-bs-dismiss="modal">取消</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="primaryBack secondaryText text-center mb-3 py-1 fw-bold">$id</div>
                                                            <div class="editInfoBack position-absolute d-flex flex-column flex-xl-row justify-content-center justify-content-xl-around w-100 h-100 align-items-center px-2" style="left:0px;top:0px;background-color:rgba(40,40,40,0.8);visibility:hidden;">
                                                                <!-- 更改/刪除鍵 -->
                                                                <button type="button" class="btn btn-primary fw-bold mb-3 mb-xl-0" data-bs-toggle="modal" data-bs-target="#edit_info$i" style="background-color:#0a9a05;height:2em;font-size:20px;">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                                                    </svg>
                                                                </button>                                                
                                                                <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#del_info$i" style="background-color:#b6003b;height:2em;font-size:20px;">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                                                    <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                            <img src="$assetsBasePath$img" class="rounded-circle img-fluid w-75" alt="..." style="object-fit:cover;aspect-ratio:1/1;">
                                                            <div class="card-body text-center">
                                                                <p class="card-text h4" style="word-break:break-all;">$name</p>
                                                            </div>    
                                                                
                                                        </div>    
                                                    </div>
HTML;
                                                        $i++;
                                            }
                                        
                                    ?>
                                    
                                </div>
                            </p>
                        </div>
                    </div>
                    
                    
                                    
                    <!--張貼公告-->
                    <div class="tab-pane" id="shopInfo4" role="tabpanel">
                        <div class="card-body">
                            <p class="card-text text-center">
                                <form action="">

                                </form>
                            </p>
                        </div>
                    </div>
                    <!--會員反饋-->
                    <div class="tab-pane" id="shopInfo5" role="tabpanel">
                        <div class="card-body">
                            <p class="card-text text-center h5 primaryText">
                                功能仍待開發中🥲
                            </p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    
</main>
