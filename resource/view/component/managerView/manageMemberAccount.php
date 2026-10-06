<!-- 會員資料 -->
<div class="modal fade" id="memberInfoDetail" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-2">
        </div>
    </div>
</div>
<!-- 啟用 -->
<div class="modal fade manageMemberAccount" id="activateMember" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form class="px-3 py-4 border border-2 rounded-3">
                <h2 class="text-center fw-bold priText mt-3 mb-4">啟用會員帳號</h2>
                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                    <label for="managerPasswordForAct" class="col-12 col-sm-3 form-label fs-4 fw-bold">密碼驗證: </label>
                    <div class="col-12 col-sm-8">
                        <input type="text" class="form-control" name="password" id="managerPasswordForAct" placeholder="請輸入管理者密碼" required>
                        <div class="text-end prompt"></div>
                    </div>
                </div>
                <div class="text-center border-0 modal-footer">
                    <button class="btn btn-primary me-4 py-2 px-4" data-action='activateMember' data-memberid="">確認啟用</a>
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#memberInfoDetail" data-memberid="">取消</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- 註銷 -->
<div class="modal fade manageMemberAccount" id="deleteMember" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form class="px-3 py-4 border border-2 rounded-3">
                <h2 class="text-center fw-bold priText mt-3 mb-4">註銷會員帳號</h2>
                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                    <label for="deleteReason" class="col-12 col-sm-3 form-label fs-4 fw-bold">註銷理由</label>
                    <div class="col-12 col-sm-8">
                        <textarea class="form-control" name="statusChangeReason" id="deleteReason" required></textarea>
                        <div class="text-end prompt"></div>
                    </div>
                </div>
                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                    <label for="managerPasswordForDel" class="col-12 col-sm-3 form-label fs-4 fw-bold">權限驗證: </label>
                    <div class="col-12 col-sm-8">
                        <input type="text" class="form-control" name="password" id="managerPasswordForDel" placeholder="請輸入管理者密碼" required>
                        <div class="text-end prompt"></div>
                    </div>
                </div>
                <div class="text-center border-0 modal-footer">
                    <button class="btn btn-primary me-4 py-2 px-4" data-action="deleteMember" data-memberid="">確認刪除</a>
                    <button type="button" class="btn btn-secondary py-2 px-4" data-bs-dismiss="modal">取消</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- 停權 -->
<div class="modal fade manageMemberAccount" id="suspendMember" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form class="px-3 py-4 border border-2 rounded-3">
                <h2 class="text-center fw-bold priText mt-3 mb-4">會員帳號停權</h2>
                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                    <label for="suspendReason" class="col-12 col-sm-3 form-label fs-4 fw-bold">停權理由</label>
                    <div class="col-12 col-sm-8">
                        <textarea class="form-control" name="statusChangeReason" id="suspendReason" required></textarea>
                        <div class="text-end prompt"></div>
                    </div>
                </div>
                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                    <label for="managerPasswordForSus" class="col-12 col-sm-3 form-label fs-4 fw-bold">權限驗證: </label>
                    <div class="col-12 col-sm-8">
                        <input type="text" class="form-control" name="password" id="managerPasswordForSus" placeholder="請輸入管理者密碼" required>
                        <div class="text-end prompt"></div>
                    </div>
                </div>
                <div class="text-center border-0 modal-footer">
                    <button class="btn btn-primary me-4 py-2 px-4" data-action="suspendMember" data-memberid="">確認停權</button>
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#memberInfoDetail" data-memberid="">取消</a>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- 重設使用者密碼 -->
<div class="modal fade manageMemberAccount" id="resetMemberPassword" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form class="px-3 py-4 border border-2 rounded-3">
                <h2 class="text-center fw-bold priText mt-3 mb-4">重設會員密碼</h2>
                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                    <label for="newMemberPassword" class="col-12 col-sm-3 form-label fs-4 fw-bold">輸入新密碼: </label>
                    <div class="col-12 col-sm-8">
                        <input type="text" class="form-control" name="newMemberPassword" id="newMemberPassword" placeholder="請輸入新的會員密碼" minlength="8" required>
                        <div class="initialilg text-muted mt-1 ps-1">請至少使用8位字符</div>
                        <div class="text-end prompt"></div>
                    </div>
                </div>
                <div class="row g-0 my-2 py-1 justify-content-center inputField">
                    <label for="managerPasswordForReset" class="col-12 col-sm-3 form-label fs-4 fw-bold">權限驗證: </label>
                    <div class="col-12 col-sm-8">
                        <input type="text" class="form-control" name="password" id="managerPasswordForReset" placeholder="請輸入管理者密碼" required>
                        <div class="text-end prompt"></div>
                    </div>
                </div>
                <div class="text-center border-0 modal-footer">
                    <button class="btn btn-primary me-4 py-2 px-4" data-action="resetMemberPassword" data-memberid="">確認重設並通知使用者</button>
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#memberInfoDetail" data-memberid="">取消</a>
                </div>
            </form>
        </div>
    </div>
</div>