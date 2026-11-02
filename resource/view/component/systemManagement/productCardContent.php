<?php
    $id= $product->get('id');
    $imgs= $product->get('imgs');
    $status= $product->get('status');
    $allStatus= $product->getAllStatusOptions();
    $name= $product->get('name');
    $searchWords= $product->get('searchWords');
    $category= $product->get('category');
    $allCategory= $product->getAllCategoryOptions();
    $productOptions= $product->get('productOptions');
    $shippingType= $product->get('shippingType');
    $allshippingType= $product->getAllShippingTypeOptions();
    $origin= $product->get('origin');
    $manufacturer= $product->get('manufacturer');
    $description= $product->get('description');
    $createdTime= $product->get('createdTime');
    $updatedTime= $product->get('updatedTime');
?>


            <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" data-action="closeItem" aria-label="Close"></button> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
<div class="modal-body pt-3 px-1">
    <form class="">
        <table class="w-100 table table-borderless">
            <caption class="fs-2 fw-bold mb-2">商品資料</caption>
            <tbody class="w-100">
            <?php
                // const PRODUCT_INFO= ['ID'=>'id','商品狀態'=>'status','商品照'=>'img','名稱'=>'name','搜尋關鍵字'=>'searchWords','商品分類'=>'category','規格'=>'productOptions','寄送方式'=>'shippingType','產地'=>'origin','商品說明'=>'description','建立時間'=>'createdTime','更新時間'=>'updatedTime'];
                foreach(PRODUCT_INFO as $k=>$v){
                    echo "<tr class='my-4'>
                            <th class='h-100'>
                                <label for='$v' class='form-label my-auto fs-5 fw-bold priText'>$k</label>
                            </th>
                            <td class='text-start ps-5'>";
                    if($k==='名稱' || $k==='產地'){
                        $value= ${PRODUCT_INFO[$k]}??'';
                        echo <<<HTML
                        <div class="inputField">
                            <input type="text" class="form-control-plaintext" id="$v" name="$v" value="$value" required readonly>
                            <div class="text-end prompt"></div>
                        </div>
HTML;
                    }else if($k==='商品說明'){
                        $value= ${PRODUCT_INFO[$k]}??'';
                        echo <<<HTML
                        <div class="inputField">
                            <textarea class="form-control-plaintext w-100" id="$v" name="$v" rows="10" required readonly>$value</textarea>
                            <div class="text-end prompt"></div>
                        </div>
HTML;
                    }else if($k==='商品照'){
                        echo "<div class='d-flex flex-wrap'>";
                        if(empty(${PRODUCT_INFO[$k]})){
                            echo '暫無資料';
                        }else{
                            foreach(${PRODUCT_INFO[$k]} as $img){
                                $path= PRODUCT_IMG_PATH .$img;
                                echo <<<HTML
                                <div class="position-relative p-1 unitImg">
                                    <button type="button" class="btn position-absolute top-0 end-0 py-1 px-2 hide" data-action="delImg">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="color-mix(in srgb,red 50%,pink)" class="bi bi-x-circle-fill" viewBox="0 0 16 16">
                                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293z"/>
                                        </svg>
                                    </button>
                                    <img src="$path" alt="$k" id="" class="rounded-2">
                                </div>
HTML;
                            }
                        }
                        echo "<div class='inputField'>
                                <input type='file' class='form-control hide'>
                                <div class='text-end prompt'></div>
                            </div>
                        </div>";
                    }else if($k==='規格'){
                        $names= array_map(fn($option)=>$option->get('name'), ${PRODUCT_INFO[$k]});
                        $nameList= implode(', ',$names);
                        echo "<span>$nameList</span>";
                        echo "<button type='button' class='btn btn-secondary px-2 mx-2' data-bs-toggle='modal' data-bs-target='#productOptionsInfoDetail' data-productid='$id'>查看規格細項</button>";
                    }else if($k==='商品狀態' || $k==='商品分類' ||$k==='寄送方式'){
                        $dataMap=['商品狀態'=>$allStatus,'商品分類'=>$allCategory,'寄送方式'=>$allshippingType];
                        echo "<div class='inputField'>
                                <select class='form-select' aria-label='option status' required disabled>";
                        foreach($dataMap[$k] as $s){
                            $selected= ($s===${PRODUCT_INFO[$k]}?'selected':'');
                            echo "<option $selected>$s</option>";
                        }
                        echo "</select>
                            <div class='text-end prompt'></div>
                        </div>";
                    }else if($k==='搜尋關鍵字'){
                        echo "<div class='d-flex gap-1 flex-wrap'>";
                        foreach(${PRODUCT_INFO[$k]} as $s){
                            echo <<<HTML
                            <div class="position-relative p-1">
                                <button type="button" class="btn position-absolute translate-middle-y p-0 hide" data-manager="product" data-action="delSearchWord">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="gray" class="bi bi-x-circle-fill" viewBox="0 0 16 16">
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293z"/>
                                    </svg>
                                </button>
                                <span class='border border-2 p-1'>$s</span>
                            </div>
HTML;
                        }
                        echo "</div>";
                    }else{
                        echo ${PRODUCT_INFO[$k]}??'暫無資料';
                    }
                    echo "</td>
                        </tr>";        
                }
            ?>
            </tbody>    
        </table>
        <div class="w-100 text-center my-2">
            <button type="button" class="btn btn-secondary fs-5 fw-bold editInfo" data-manager="product" data-action="editProductInfo" data-productid=<?=$id?>>編輯</button>
            <div class="hide editOption">
                <button type="button" class="btn btn-secondary me-2" data-manager="product" data-action="cancleEditProduct">取消</button>
                <button type="button" class="btn btn-primary" data-manager="product" data-action="confirmEditProduct" data-optionid="<?=$id?>">確定</button>
            </div>
        </div>
    </form>
    <!--規格資訊-->
    <div class="modal fade" id="productOptionsInfoDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <button type="button" class="btn position-absolute top-0 start-0" data-bs-toggle='modal' data-bs-target='#productInfoDetail' aria-label="back" data-productid=<?=$id?>>
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#543c26" class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
                        <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z"/>
                    </svg>
                    <!-- #ebe1d6 -->
                </button>
                <div class="modal-body pt-3">
                    <div class="fs-2 fw-bold my-2 priText text-center">商品規格</div>
                    <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3 g-3 justify-content-center">
                    <?php
                        foreach($productOptions as $option){
                            $optionId= $option->get('id');
                            $optionName= $option->get('name');
                            $optionStatus= $option->get('status');
                            $allStatus= $option->getAllStatusOptions();
                            $optionImgs= $option->get('imgs');
                            $optionSize= $option->get('size');
                            $optionIngredient= $option->get('ingredient');
                            $optionPrice= $option->get('price');
                            $optionStock= $option->get('stock');
                            $optionLaunchedTime= $option->get('launchedTime');
                            $optionRemovedTime= $option->get('removedTime');
                            $optionCreatedTime= $option->get('createdTime');
                            $optionUpdatedTime= $option->get('updatedTime');
                            require BASE_PATH.'/resource/view/component/systemManagement/productOptionsInfo.php';
                        }
                    ?>
                    </div>
                    <template id="newOption">
                    <?php
                        $optionId= $optionName= $optionStatus= $optionImgs= $optionSize= $optionIngredient= $optionPrice= $optionStock= $optionLaunchedTime= $optionRemovedTime= $optionCreatedTime= $optionUpdatedTime= null;
                        $allStatus= ['尚未上架','上架中','臨時下架','永久下架'];
                        require BASE_PATH.'/resource/view/component/systemManagement/productOptionsInfo.php'; 
                    ?>
                    </template>
                    <div class="w-100 text-end">
                        <button type="button" class="btn btn-primary" data-manager="product" data-action="addNewOption">新增規格</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
