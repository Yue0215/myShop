<?php
    $id= $member->get('id');
    $img= (!empty($member->get('img'))? MEMBER_IMG_PATH.$member->get('img') : DEFAULT_MEMBER_IMG);
    $account= $member->get('account');
    $status= $member->get('status')==='使用中';
    $statusChangeReason= $member->get('statusChangeReason');
    $birthday= $member->get('birthday');
    $phone= $member->get('phone');
    $mail= $member->get('mail');
    $managerNote= $member->get('managerNote');
    $createdTime= $member->get('createdTime');
?>

<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
<div class="modal-body pt-3">
    <table class="w-100 table table-borderless">
        <caption class="fs-2 fw-bold mb-2">會員資料</caption>
        <tbody class="w-100">
        <?php
            // const MEMBER_INFO= ['ID'=>'id','帳號狀態'=>'status','頭貼'=>'img','帳號'=>'account','生日'=>'birthday','聯絡號碼'=>'phone','信箱'=>'mail','聯絡地址'=>'address','建立時間'=>'createdTime'];
            foreach(MEMBER_INFO as $k=>$v){
                echo "<tr>
                        <th class='h-100 fs-5 fw-bold'>$k</th>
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
                            <button type='button' class='btn $activateBtnAppearance me-2$activateBtnStatus'$activateBtnAction data-memberid='$id' data-membername='$account'>$activateBtnText</button>
                            <button type='button' class='btn {$suspendBtnAppearance}{$suspendBtnStatus}'$suspendBtnAction data-memberid='$id' data-membername='$account'>$suspendBtnText</button>
                        </div>";
                }else if($k==='備註'){ //備註編輯按鈕
                    $content= ${MEMBER_INFO[$k]}??'無';
                    
                    echo <<<HTML
                    <form class="row g-1 noteField">
                        <div class="col-9">
                            <textarea class="w-100 h-100 form-control-plaintext" name="note" id="note" readonly>$content</textarea>
                        </div>
                        <div class="col-3">
                            <!-- 確認 -->
                            <button type="button" class="btn p-0 m-1 hide" data-manager="member" data-action="confirmEditNote" data-memberid='$id'  data-membername='$account'>
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="#543c26" class="bi bi-check-square-fill" viewBox="0 0 16 16">
                                    <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm10.03 4.97a.75.75 0 0 1 .011 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.75.75 0 0 1 1.08-.022z"/>
                                </svg>
                            </button>
                            <!-- 取消 -->
                            <button type="button" class="btn p-0 m-1 hide" data-manager="member" data-action="cancleEditNote">
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="#ebe1d6" class="bi bi-x-square-fill" viewBox="0 0 16 16">
                                    <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708"/>
                                </svg>
                            </button>
                            <button type="button" class="btn btn-secondary align-baseline mx-1 px-2 py-1" data-manager="member" data-action="editNote">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#543c26" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                </svg>
                            </button>
                        </div>
                    </form>
HTML;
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
        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#resetMemberPassword" data-memberid=<?=$id?>  data-membername=<?=$account?>>重設會員密碼</button>
    </div>
</div>
