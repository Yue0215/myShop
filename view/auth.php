<?php
    use Src\Http\Session;
    //若已登入則重新導向
    if(Session::get('state')===true) header('Location: '.BASE_URL.'member'); 
?>
<header>
    <div class="w-100 d-flex justify-content-center align-items-center priBack py-2">
        <h2 class="secText">快樂羊</h2>
        <a href="<?=BASE_URL?>index" class="text-decoration-none"><img src="<?=BASE_URL?>assets/img/shop/logo.jpg" class="img-fluid d-inline-block navImg" alt="logo"></a>
        <h2 class="secText">烘焙屋</h2>            
    </div>
</header>
<main class="container-fluid">
    <ul class="nav nav-pills my-5 d-flex justify-content-center" role="tablist">
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link active inputType fs-5 fw-bold" data-bs-toggle="pill" data-bs-target="#loginTab" role="tab" aria-controls="loginTab" aria-selected="true" data-action="reset">登入</button>
        </li>
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link inputType fs-5 fw-bold" data-bs-toggle="pill" data-bs-target="#registerTab" role="tab" aria-controls="registerTab" aria-selected="flase" data-action="reset">註冊</button>
        </li>
    </ul>
    <div class="tab-content">
        <!--登入-->
        <div class="tab-pane fade show active" id="loginTab">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-xl-6">
                    <form action="share/state.php?type=login" id="loginForm" class="border border-2 rounded-3 p-3" method="POST" novalidate>
                        <input type="hidden" name="type" value="login">
                        <div class="row g-3">
                            <!--帳號-->
                            <div class="col-12 inputField">
                                <label for="accountL" class="form-label">帳號</label>
                                <input type="text" class="form-control" id="accountL" name="account" autocomplete="username" required>
                                <div class="text-end prompt"></div>
                            </div>
                            <!--密碼-->
                            <div class="col-12 inputField">
                                <label for="pwdL" class="form-label">密碼</label>
                                <div class="position-relative">
                                    <input type="password" class="form-control" id="pwdL" name="password" autocomplete="current-password" placeholder="區分大小寫" required>
                                    <!--密碼顯示切換鍵-->
                                    <div class="togglePwd position-absolute" data-action="togglePwd">
                                        <button type="button" class="btn showPwd hide" aria-label="顯示密碼值">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#aaa" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/>
                                                <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"/>
                                            </svg>
                                        </button>
                                        <button type="button" class="btn hidePwd" aria-label="隱藏密碼值">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#aaa" class="bi bi-eye-slash" viewBox="0 0 16 16">
                                                <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                                                <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                                                <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="text-end prompt"></div>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" id="loginBtn" class="btn btn-primary" data-action="login">登入</button>
                            </div>
                        </div>    
                    </form>
                    <div class="d-flex justify-content-end pt-2">
                        <button type="button" class="pwForget btn btn-primary">忘記密碼</button>
                    </div>
                </div>
            </div>
        </div>
        <!--註冊-->
        <div class="tab-pane fade" id="registerTab">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8">
                    <!--註冊-->
                    <form action="share/state.php?type=register" id="registerForm" class="border border-2 rounded-3 p-3" method="POST">
                        <input type="hidden" name="type" value="register">
                        <div class="row g-3">
                            <!--帳號名稱-->
                            <div class="col-12 col-md-6 inputField">
                                <label for="accountR" class="form-label">帳號名稱</label>
                                <input type="text" class="form-control" id="accountR" name="account" autocomplete="username" required>
                                <div class="text-end prompt"></div>
                            </div>
                            <!--生日-->
                            <div class="col-12 col-md-6 inputField">
                                <label for="birthday" class="form-label">生日</label>
                                <input type="date" class="form-control" id="birthday" name="birthday" min="1911-01-01">
                                <div class="text-end prompt"></div>
                            </div>
                            <!--電話-->
                            <div class="col-12 inputField">
                                <label for="phone" class="form-label">連絡電話</label>
                                <input type="tel" class="form-control" id="phone" name="phone" autocomplete="tel" placeholder="為方便聯繫，請輸入您的手機號碼" required pattern="^\d*$">
                                <div class="text-end prompt"></div>
                            </div>
                            <!--信箱-->
                            <div class="col-12 inputField">
                                <label for="mail" class="form-label">信箱</label>
                                <input type="email" class="form-control" id="mail" name="mail" autocomplete="email">
                                <div class="text-end prompt"></div>
                            </div>
                            <!--密碼-->
                            <div class="col-12 inputField">
                                <label for="pwdR" class="form-label">密碼</label>
                                <div class="position-relative">
                                    <input type="password" class="form-control" id="pwdR" name="password" autocomplete="current-password" required minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).*$">
                                    <!--密碼顯示切換鍵-->
                                    <div class="togglePwd position-absolute" data-action="togglePwd">
                                        <button type="button" class="btn showPwd hide" aria-label="顯示密碼值">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#aaa" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/>
                                                <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"/>
                                            </svg>
                                        </button>
                                        <button type="button" class="btn hidePwd" aria-label="隱藏密碼值">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#aaa" class="bi bi-eye-slash" viewBox="0 0 16 16">
                                                <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                                                <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                                                <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="initialilg text-muted mt-1 ps-1">至少8位(須含數字、英文大小寫字母各一)</div>
                                <div class="text-end prompt"></div>
                            </div>
                            <!--密碼確認-->
                            <div class="col-12 position-relative inputField">
                                <label for="pwdRCheck" class="form-label">確認密碼</label>
                                <div class="position-relative">
                                    <input type="password" class="form-control" id="pwdRCheck" name="passwordCheck" required>
                                    <!--密碼顯示切換鍵-->
                                    <div class="togglePwd position-absolute" data-action="togglePwd">
                                        <button type="button" class="btn showPwd hide" aria-label="顯示密碼值">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#aaa" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/>
                                                <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"/>
                                            </svg>
                                        </button>
                                        <button type="button" class="btn hidePwd" aria-label="隱藏密碼值">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#aaa" class="bi bi-eye-slash" viewBox="0 0 16 16">
                                                <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                                                <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                                                <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="text-end prompt"></div>
                            </div>
                            <div class="col-12 d-flex align-items-start inputField">
                                <input class="form-check-input" type="radio" name="law" id="law" value="" aria-label="agreePolicy" required>
                                <label class="form-check-label ms-1" for="law">
                                    <span class="my-auto align-middle">我已閱讀並同意</span>
                                    <button type="button" class="btn border rounded-pill py-0" data-bs-toggle="modal" data-bs-target="#registerNote" id="registerNoteBtn">
                                        服務條款與隱私權政策
                                    </button>
                                    <span class="text-end prompt"></span>
                                    <div class="modal fade" id="registerNote" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold m-auto">服務條款 & 隱私權政策</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut, nisi quisquam ipsa atque dolore quod recusandae ullam aperiam, aspernatur cum perferendis aliquid. Atque nihil magnam et. Magni autem corporis totam quas fugit, quae esse eveniet animi nesciunt ipsam optio distinctio inventore illo quis debitis voluptate expedita omnis, sint, necessitatibus atque? Quod sapiente dignissimos veritatis reprehenderit voluptatum, laudantium vitae architecto ipsa exercitationem, inventore doloremque, eligendi culpa quaerat cumque sit officia. Provident reiciendis doloribus itaque nobis inventore totam praesentium ullam possimus ea laborum corrupti reprehenderit aliquam, voluptatibus laboriosam fugiat earum? Itaque aliquam alias, atque, consequatur error suscipit impedit voluptatem voluptate rerum tempora a dicta dolore voluptatibus assumenda numquam. Dicta tempore soluta necessitatibus tempora iste. Quibusdam voluptatem iusto molestiae dolore officia quae molestias sit, delectus quas? Cumque quod est enim, iste repellendus amet quia laboriosam quo possimus aliquid repudiandae ut cum alias delectus nam natus harum obcaecati sit voluptatum odio ratione sint, dolore id? Porro pariatur architecto adipisci eligendi, voluptate id repellendus ipsa cumque labore, illum nulla eius assumenda eveniet ipsum alias accusantium corrupti saepe suscipit distinctio excepturi dolore est consequatur quaerat at? Minus nemo provident voluptas rerum enim tempora at dignissimos tenetur consequatur molestias repellat quibusdam, laudantium quod aliquam ipsam, excepturi vitae error! Nulla velit rerum, ipsum amet aperiam nam debitis numquam harum quibusdam magni quis aliquid expedita id illum, deserunt sunt dolore? Dolorem deserunt quas ipsam vero nisi sunt voluptatibus nemo repellat magnam laudantium, dolor, vel asperiores pariatur sint modi nesciunt optio provident autem molestias aspernatur excepturi sapiente est explicabo eum. Inventore tempore repellat excepturi, eum eos quidem, dolores praesentium cum odit dolorum laborum beatae distinctio labore id eius aspernatur qui! Animi dolores error deserunt eveniet labore reprehenderit accusamus et quaerat officiis dicta quidem delectus, quisquam molestias beatae consectetur? Iste maiores ipsa tempora libero expedita adipisci repellendus nisi sunt est iure.
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" id="registerBtn" class="btn btn-primary" data-action="register">註冊</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>