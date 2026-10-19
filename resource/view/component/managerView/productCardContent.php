<?php
    $id= $product->get('id');
    $imgs= $product->get('imgs');
    $status= $product->get('status');
    $name= $product->get('name');
    $searchWords= $product->get('searchWords');
    $category= $product->get('category');
    $productOptions= $product->get('productOptions');
    $shippingType= $product->get('shippingType');
    $origin= $product->get('origin');
    $manufacturer= $product->get('manufacturer');
    $description= nl2br($product->get('description'));
    $createdTime= $product->get('createdTime');
    $updatedTime= $product->get('updatedTime');
?>


            <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" data-action="closeItem" aria-label="Close"></button> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
<div class="modal-body pt-3">
    <table class="w-100 table table-borderless">
        <caption class="fs-2 fw-bold mb-2">商品資料</caption>
        <tbody class="w-100">
        <?php
            // const PRODUCT_INFO= ['ID'=>'id','商品狀態'=>'status','商品照'=>'img','名稱'=>'name','搜尋關鍵字'=>'searchWords','商品分類'=>'category','規格'=>'productOptions','寄送方式'=>'shippingType','產地'=>'origin','商品說明'=>'description','建立時間'=>'createdTime','更新時間'=>'updatedTime'];
            foreach(PRODUCT_INFO as $k=>$v){
                echo "<tr class='my-4'>
                        <th class='h5 fw-bold'>$k</th>
                        <td class='text-start ps-5'>";
                if($k==='照片'){
                    if(empty(${PRODUCT_INFO[$k]})){
                        echo '暫無資料';
                    }else{
                        foreach(${PRODUCT_INFO[$k]} as $img){
                            echo "<img src='". PRODUCT_IMG_PATH ."$img' alt='$k' class='rounded-2'>";
                            // echo "img: ";
                            // var_dump($img);
                        }
                    }
                    // echo 123;
                    // echo "<img src='$img' alt='$k' class='rounded-2'>";
                
                }else if($k==='規格'){
                    $names= array_map(fn($option)=>$option->get('name'), ${PRODUCT_INFO[$k]});
                    // var_dump($names);
                    $nameList= implode(', ',$names);
                    echo "<span>$nameList</span>";
                    // foreach(${PRODUCT_INFO[$k]} as $option){
                    //     $name= $option->get('name');
                    //     echo "<span>$name</span>";
                    // }
                    echo "<button type='button' class='btn btn-secondary px-2 mx-2' data-bs-toggle='modal' data-bs-target='#productOptionsInfoDetail' data-productid='$id'>查看規格細項</button>";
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
        <button type="button" class="btn btn-secondary fs-5 fw-bold" data-action="editProductInfo" data-productid=<?=$id?>>編輯</button>
    </div>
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
                    <div class="row row-cols-1 row-cols-lg-2 g-3">
                    <?php
                        foreach($productOptions as $option){
                            $optionId= $option->get('id');
                            $optionName= $option->get('name');
                            $optionStatus= $option->get('status');
                            $allStatus= $option->getAvailableStatus();
                            $optionImgs= $option->get('imgs');
                            $optionSize= $option->get('size');
                            $optionIngredient= $option->get('ingredient');
                            $optionPrice= $option->get('price');
                            $optionStock= $option->get('stock');
                            $optionLaunchedTime= $option->get('launchedTime');
                            $optionRemovedTime= $option->get('removedTime');
                            $optionCreatedTime= $option->get('createdTime');
                            $optionUpdatedTime= $option->get('updatedTime');

                            // 名稱'=>'optionName','規格狀態'=>'optionStatus','照片'=>'optionImgs','尺寸'=>'optionSize','成分'=>'optionIngredient','價格'=>'optionPrice','庫存數量'=>'optionStock','上架時間'=>'launchedTime','下架時間'=>'removedTime','建立時間'=>'createdTime','更新時間'=>'updatedTime'];
            
                            require BASE_PATH.'/resource/view/component/managerView/productOptionsInfo.php';
                        }                
                    ?>
                    </div>
                    <div class="w-100 text-end">
                        <button type="button" class="btn btn-primary" data-action="addNewOption">新增規格</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
