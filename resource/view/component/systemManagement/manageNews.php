<?php
    use Models\News;
?>
<!-- 公告資料 -->
<div class="modal fade" id="newsInfoDetail" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 p-2">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
            </svg>
        </div>
    </div>
</div>
<!-- 新增公告 -->
 <div class="modal fade" id="addNews" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 p-2">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <form class="">
                <table class="w-100 table table-borderless">
                    <caption class="fs-2 fw-bold mb-2">新增公告</caption>
                    <tbody class="w-100">
                    <?php
                        $allStatus= News::getAllStatus();
                        // const NEWS_INFO= ['ID'=>'id','標題'=>'title','狀態'=>'status','照片'=>'img','標籤'=>'hashtag','內容'=>'content','發布時間'=>'launchedTime','下架時間'=>'removedTime','建立時間'=>'createdTime','更新時間'=>'updatedTime'];
                        foreach(['標題'=>'title','狀態'=>'status','照片'=>'img','標籤'=>'hashtag','內容'=>'content'] as $k=>$v){
                            echo "<tr class='my-4'>
                                    <th class='h-100'>
                                        <label for='$v' class='form-label my-auto fs-5 fw-bold priText'>$k</label>
                                    </th>
                                    <td class='text-start ps-5'>";
                            if($k==='標題' || $k==='標籤'){
                                echo <<<HTML
                                <div class="inputField">
                                    <textarea class="form-control w-100" id="$v" name="$v" rows="3" required></textarea>
                                    <div class="text-end prompt"></div>
                                </div>
HTML;
                            }else if($k==='內容'){
                                echo <<<HTML
                                <div class="inputField">
                                    <textarea class="form-control w-100" id="$v" name="$v" rows="12" required></textarea>
                                    <div class="text-end prompt"></div>
                                </div>
HTML;
                            }else if($k==='照片'){
                                    echo <<<HTML
                                    <div class="d-flex flex-wrap">
                                        <div class="position-relative py-1 px-2 d-none unitImg">
                                            <button type="button" class="btn position-absolute top-0 end-0 py-1 px-2 d-none" data-action="delImg">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="color-mix(in srgb,red 50%,pink)" class="bi bi-x-circle-fill" viewBox="0 0 16 16">
                                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293z"/>
                                                </svg>
                                            </button>
                                            <img alt="$k" class="">
                                        </div>
                                        <div class="inputField">
                                            <input type="file" name="$v" id="$v" class="form-control" accept="image/jpeg,image/png" required>
                                            <div class="text-end prompt"></div>
                                        </div>
                                    </div>
HTML;
                            }else if($k==='狀態'){
                                echo "<div class='inputField'>
                                        <select class='form-select' name='$v' id='$v' aria-label='option status' required>";
                                foreach($allStatus as $name=>$value){
                                    $selected= ($name==='NOT_YET'?'selected':'');
                                    echo "<option value='$value' $selected>$value</option>";
                                }
                                echo "</select>
                                    <div class='text-end prompt'></div>
                                </div>";
                            }else{
                                echo "<div id='$v'> 無 </div>";
                            }
                            echo "</td>
                                </tr>";        
                        }
                    ?>
                    </tbody>    
                </table>
                <div class="w-100 text-center my-2">
                    <button type="reset" class="btn btn-secondary fs-5 fw-bold me-2">清空</button>
                    <button type="button" class="btn btn-primary fs-5 fw-bold" data-manager="news" data-action="addNews">新增</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- 刪除 -->
<div class="modal fade manageNews" id="deleteNews" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <form class="px-3 py-4 border border-2 rounded-3">
                <h2 class="text-center fw-bold priText mt-3 mb-4">刪除最新消息</h2>
                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                    <label for="managerPasswordForDel" class="col-12 col-sm-3 form-label fs-4 fw-bold">權限驗證: </label>
                    <div class="col-12 col-sm-8">
                        <input type="text" class="form-control" name="password" id="managerPasswordForDel" placeholder="請輸入管理者密碼" required>
                        <div class="text-end prompt"></div>
                    </div>
                </div>
                <div class="text-center border-0 modal-footer">
                    <button class="btn btn-primary me-4 py-2 px-4" data-manager="news" data-action="deleteNews" data-newsid="<?=$id??''?>">確認刪除</a>
                    <button type="button" class="btn btn-secondary py-2 px-4" data-bs-dismiss="modal">取消</button>
                </div>
            </form>
        </div>
    </div>
</div>
