<form class="col position-relative p-1 optionInfo">
    <button type="button" class="btn btn-secondary rounded-3 position-absolute top-0 end-0 editInfo" data-manager="product" data-action="editOptionInfo">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="var(--primaryColor)" class="bi bi-pencil-square" viewBox="0 0 16 16">
        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
        </svg>
    </button>
    <table class="w-100 border border-1">
        <tbody class="w-100">
        <?php
            //const PRODUCT_OPTION_INFO= ['規格名稱'=>'optionName','規格狀態'=>'optionStatus','照片'=>'optionImgs','尺寸'=>'optionSize','成分'=>'optionIngredient','價格'=>'optionPrice','庫存數量'=>'optionStock','上架時間'=>'optionLaunchedTime','下架時間'=>'optionRemovedTime','建立時間'=>'optionCreatedTime','更新時間'=>'optionUpdatedTime'];
            foreach(PRODUCT_OPTION_INFO as $k=>$v){
                echo "<tr>
                        <th class='h-100'>
                            <label for='$v' class='form-label my-auto priText'>$k</label>
                        </th>
                        <td class=''>";
                if($k==='規格名稱' || $k==='尺寸'){
                    $value= ${PRODUCT_OPTION_INFO[$k]}??'';
                    $fontSize= ($k==='規格名稱'?' fs-5':'');
                    echo <<<HTML
                    <div class="inputField">
                        <input type="text" class="form-control-plaintext{$fontSize}" id="$v" name="$v" value="$value" required readonly>
                        <div class="text-end prompt"></div>
                    </div>
HTML;
                }else if($k==='成分'){
                    $value= ${PRODUCT_OPTION_INFO[$k]}??'';
                    echo <<<HTML
                    <div class="inputField">
                        <textarea class="form-control-plaintext" id="$v" name="$v" required readonly>$value</textarea>
                        <div class="text-end prompt"></div>
                    </div>
HTML;
                }else if($k==='價格' || $k==='庫存數量'){
                    $prefix= ($k==='價格'?'$ ':'');
                    $value= (int)${PRODUCT_OPTION_INFO[$k]}??null;
                    echo <<<HTML
                    <div class="inputField">
                        <input type="number" class="form-control-plaintext" id="$v" name="$v" value={$value} min="0" required readonly>
                        <div class="text-end prompt"></div>
                    </div>
HTML;
                }else if($k==='規格狀態'){
                    echo "<div class='inputField'>
                            <select class='form-select' aria-label='option status' required disabled>";
                    foreach($allStatus as $s){
                        $selected= ($s===(${PRODUCT_OPTION_INFO[$k]}??'尚未上架')?'selected':'');
                        echo "<option $selected>$s</option>";
                    }
                    echo "</select>
                        <div class='text-end prompt'></div>
                    </div>";
                }else if($k==='規格照片'){
                    echo "<div class='d-flex flex-wrap'>";
                    if(empty(${PRODUCT_OPTION_INFO[$k]})){
                        echo "<span id='noImg'>暫無資料</span>";
                    }else{
                        foreach(${PRODUCT_OPTION_INFO[$k]} as $img){
                            $path= ASSETS_BASE_PATH.$img;
                            echo <<<HTML
                            <div class="position-relative p-1 unitImg">
                                <button type="button" class="btn position-absolute top-0 end-0 py-1 px-2 hide" data-action="delImg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="color-mix(in srgb,red 50%,pink)" class="bi bi-x-circle-fill" viewBox="0 0 16 16">
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293z"/>
                                    </svg>
                                </button>
                                <img src="$path" id="$v" class="" alt="規格照片">
                            </div>
HTML;
                        }
                    }
                    echo "<div class='inputField'>
                            <input type='file' class='form-control hide'>
                            <div class='text-end prompt'></div>
                        </div>
                    </div>";
                }else{
                    echo ${PRODUCT_OPTION_INFO[$k]}??'暫無資料';
                }
                echo "</td>
                    </tr>";        
            }
        ?>
        </tbody>            
    </table>
    <div class="w-100 my-2 text-end hide editOption">
        <button type="button" class="btn btn-secondary me-2" data-manager="product" data-action="cancleEditOption">取消</button>
        <button type="button" class="btn btn-primary" data-manager="product" data-action="confirmEditOption" data-optionid="<?=$optionId?>">確定</button>
    </div>
</form>