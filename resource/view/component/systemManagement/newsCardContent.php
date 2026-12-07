<?php
    $id= $news->get('id');
    $img= (!empty($news->get('img'))? NEWS_IMG_PATH.$news->get('img') : '');
    $status= $news->get('status');
    $allStatus= $news->getAllAvailableStatus($status);
    $title= $news->get('title');
    $hashtag= $news->get('hashtag');
    $content= $news->get('content');
    $launchedTime= $news->get('launchedTime');
    $removedTime= $news->get('removedTime');
    $createdTime= $news->get('createdTime');
    $updatedTime= $news->get('updatedTime');
?>

<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
<div class="modal-body pt-3">
    <form class="">
        <table class="w-100 table table-borderless">
            <caption class="fs-2 fw-bold mb-2">公告資料</caption>
            <tbody class="w-100">
            <?php
                // const NEWS_INFO= ['ID'=>'id','標題'=>'title','狀態'=>'status','照片'=>'img','標籤'=>'hashtag','內容'=>'content','發布時間'=>'launchedTime','下架時間'=>'removedTime','建立時間'=>'createdTime','更新時間'=>'updatedTime'];
                foreach(NEWS_INFO as $k=>$v){
                    if($k==='ID' || $k==='發布時間' || $k==='下架時間' || $k==='建立時間' || $k==='更新時間'){
                        $value= ${$v}??'暫無資料';
                        echo <<<HTML
                            <tr class='my-4'>
                                <th class='h-100'>
                                    <span class='my-auto fs-5 fw-bold priText'>$k</span>
                                </th>
                                <td class='text-start ps-5'>
                                    <span id='$id'>$value</span>
                                </td>
                            </tr>
HTML;
                    continue;
                    }
                    echo "<tr class='my-4'>
                            <th class='h-100'>
                                <label for='$v' class='form-label my-auto fs-5 fw-bold priText'>$k</label>
                            </th>
                            <td class='text-start ps-5'>";
                    if($k==='標題' || $k==='標籤'){
                        $value= ${$v}??'';
                        echo <<<HTML
                        <div class="inputField">
                            <textarea class="form-control-plaintext w-100" id="$v" name="$v" rows="3" required readonly>$value</textarea>
                            <div class="text-end prompt"></div>
                        </div>
HTML;
                    }else if($k==='內容'){
                        $value= ${$v}??'';
                        echo <<<HTML
                        <div class="inputField">
                            <textarea class="form-control-plaintext w-100" id="$v" name="$v" rows="12" required readonly>$value</textarea>
                            <div class="text-end prompt"></div>
                        </div>
HTML;
                    }else if($k==='照片'){
                        echo "<div class='d-flex flex-wrap'>";
                        if(empty(${$v})){
                            echo '暫無資料';
                        }else{
                            $path= ${$v};
                            echo <<<HTML
                            <div class="position-relative py-1 px-2 unitImg">
                                <button type="button" class="btn position-absolute top-0 end-0 py-1 px-2 hide" data-action="delImg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="color-mix(in srgb,red 50%,pink)" class="bi bi-x-circle-fill" viewBox="0 0 16 16">
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293z"/>
                                    </svg>
                                </button>
                                <img src="$path" alt="$k" class="">
                            </div>
HTML;
                        }
                        echo "<div class='inputField'>
                                <input type='file' name='$v' id='$v' class='form-control hide' accept='image/jpeg,image/png'>
                                <div class='text-end prompt'></div>
                            </div>
                        </div>";
                    }else if($k==='狀態'){
                        echo "<div class='inputField'>
                                <select class='form-select' name='$v' id='$v' aria-label='option status' required disabled>";
                        foreach($allStatus as $s){
                            $selected= ($s===${$v}?'selected':'');
                            echo "<option value='$s' $selected>$s</option>";
                        }
                        echo "</select>
                            <div class='text-end prompt'></div>
                        </div>";
                    }
                    echo "</td>
                        </tr>";        
                }
            ?>
            </tbody>    
        </table>
        <div class="w-100 text-center my-2">
            <button type="button" class="btn btn-secondary fs-5 fw-bold editInfo" data-manager="news" data-manager="news" data-action="editNewsInfo" data-newsid=<?=$id?>>編輯</button>
            <div class="hide editOption">
                <button type="button" class="btn btn-secondary me-2" data-manager="news" data-manager="news" data-action="cancleEditNews">取消</button>
                <button type="button" class="btn btn-primary" data-manager="news" data-manager="news" data-action="confirmEditNews" data-newsid="<?=$id?>" disabled>確定</button>
            </div>
        </div>
    </form>
</div>