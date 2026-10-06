<table class="w-100 border border-1">
    <caption class=""><?=$optionName?></caption>
    <tbody class="w-100">
    <?php
        //const PRODUCT_OPTION_INFO= ['規格名稱'=>'optionName','規格狀態'=>'optionStatus','照片'=>'optionImgs','尺寸'=>'optionSize','成分'=>'optionIngredient','價格'=>'optionPrice','庫存數量'=>'optionStock','上架時間'=>'optionLaunchedTime','下架時間'=>'optionRemovedTime','建立時間'=>'optionCreatedTime','更新時間'=>'optionUpdatedTime'];
        foreach(PRODUCT_OPTION_INFO as $k=>$v){
            echo "<tr>
                    <th class=''>$k</th>
                    <td class=''>";
            // if($k==='頭貼'){
            //     echo "<img src='$img' alt='$k' class='rounded-2'>";
            // }else if($k==='帳號狀態'){
            //     // $isActive= ($status?' checked':'');
            //     // $isSuspended= (!$status?' checked':'');
            //     $activateBtnAppearance= ($status?'btn-success':'btn-outline-success');
            //     $suspendBtnAppearance= (!$status?'btn-danger':'btn-outline-danger');
            //     $activateBtnStatus= ($status?" active' aria-pressed='true":'');
            //     $suspendBtnStatus= (!$status?" active' aria-pressed='true":'');
            //     $activateBtnAction= ($status?'': " data-bs-toggle='modal' data-bs-target='#activateMember'");
            //     $suspendBtnAction= (!$status?" data-bs-toggle='popover' title='停權理由' data-bs-content='$statusChangeReason'":" data-bs-toggle='modal' data-bs-target='#suspendMember'");
            //     $activateBtnText= ($status?'使用中':'啟用');
            //     $suspendBtnText= (!$status?'停用中':'停用');
            //     // $suspendReasonToolTip= (!$status?" data-bs-toggle='tooltip' data-bs-placement='right' title='$statusChangeReason'":'' );
            //     $suspendReasonToolTip= (!$status?" data-bs-toggle='popover' title='停權理由' data-bs-content='$statusChangeReason'":'' );
            
            //     echo "<div class='d-flex'>
            //             <button type='button' class='btn $activateBtnAppearance me-2$activateBtnStatus'$activateBtnAction data-memberid='$id'>$activateBtnText</button>
            //             <button type='button' class='btn {$suspendBtnAppearance}{$suspendBtnStatus}'$suspendBtnAction data-memberid='$id'>$suspendBtnText</button>
            //         </div>";
            // }else{
                echo ${PRODUCT_OPTION_INFO[$k]}??'暫無資料';
            // }
            echo "</td>
                </tr>";        
        }
    ?>
    </tbody>    
</table>