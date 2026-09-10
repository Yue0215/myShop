<?php
    $id= $member->get('id');
    $img= ASSETS_BASE_PATH.$member->get('img');
    $account= $member->get('account');
    $status= $member->get('status')==='使用中';
    $statusChangeReason= $member->get('statusChangeReason');
    $birthday= $member->get('birthday');
    $phone= $member->get('phone');
    $mail= $member->get('mail');
    $createdTime= $member->get('createdTime');
?>



            <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" data-action="closeItem" aria-label="Close"></button> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
<div class="modal-body pt-3">
    <table class="w-100" style="border-collapse:separate;border-spacing: 1em;">
        <caption class="fs-2 fw-bold mb-2">會員資料</caption>
        <tbody class="w-100">
        <?php
            // const MEMBER_INFO= ['ID'=>'id','帳號狀態'=>'status','頭貼'=>'img','帳號'=>'account','生日'=>'birthday','聯絡號碼'=>'phone','信箱'=>'mail','聯絡地址'=>'address','建立時間'=>'createdTime'];
            foreach(MEMBER_INFO as $k=>$v){
                echo "<tr>
                        <th class='h5 fw-bold'>$k</th>
                        <td class='text-start ps-5'>";
                if($k==='頭貼'){
                    echo "<img src='$img' alt='$k' class='rounded-2'>";
                }else if($k==='帳號狀態'){
                    // $isActive= ($status?' checked':'');
                    // $isSuspended= (!$status?' checked':'');
                    $activateBtnAppearance= ($status?'btn-success':'btn-outline-success');
                    $suspendBtnAppearance= (!$status?'btn-danger':'btn-outline-danger');
                    $activateBtnStatus= ($status?" active' aria-pressed='true":'');
                    $suspendBtnStatus= (!$status?" active' aria-pressed='true":'');
                    $activateBtnAction= ($status?'': " data-bs-toggle='modal' data-bs-target='#activateMember'");
                    $suspendBtnAction= (!$status?" data-bs-toggle='popover' title='停權理由' data-bs-content='$statusChangeReason'":" data-bs-toggle='modal' data-bs-target='#suspendMember'");
                    $activateBtnText= ($status?'使用中':'啟用');
                    $suspendBtnText= (!$status?'停用中':'停用');
                    // $suspendReasonToolTip= (!$status?" data-bs-toggle='tooltip' data-bs-placement='right' title='$statusChangeReason'":'' );
                    $suspendReasonToolTip= (!$status?" data-bs-toggle='popover' title='停權理由' data-bs-content='$statusChangeReason'":'' );
                    
                    echo "<div class='d-flex'>
                            <button type='button' class='btn $activateBtnAppearance me-2$activateBtnStatus'$activateBtnAction data-memberid='$id'>$activateBtnText</button>
                            <button type='button' class='btn {$suspendBtnAppearance}{$suspendBtnStatus}'$suspendBtnAction data-memberid='$id'>$suspendBtnText</button>
                        </div>";
                }else{
                    echo ${MEMBER_INFO[$k]}??'暫無資料';
                }
                echo "</td>
                    </tr>";        
            }
        ?>
        </tbody>    
    </table>
    <div class="w-100 text-center my-2">
        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#resetMemberPassword" data-memberid=<?=$id?>>重設會員密碼</button>
    </div>
</div>
        