<!-- 商品資料 -->
<div class="modal fade" id="productInfoDetail" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 p-2">
        </div>
    </div>
</div>
<!-- 刪除 -->
<div class="modal fade manageProduct" id="deleteProduct" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
