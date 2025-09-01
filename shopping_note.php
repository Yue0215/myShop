<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" /> -->
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="bootstrap_self/bootstrap.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    


    <title>快樂羊烘焙屋</title>
</head>
<body>
    <?php include("share/header.php"); ?>    

    <!--購物需知區-->
    <div class="container pad">
        <div class="mb-5 titlefont fw-bold primaryText" style="margin-top:12rem;">
            購物須知
            <div class="secondaryBack span" style="width:0px;height:0.3em;"></div>
        </div>
        <div class="row justify-content-center mb-3 mt-4">
            <div class="accordion col-lg-10 border rounded-2 px-0 my-2" id="itemIntro">
                <div class="card-header">
                    <ul class="nav nav-tabs nav-fill card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link primaryText active" data-bs-toggle="tab" data-bs-target="#itemIntro1" type="button" role="tab">購物資訊</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#itemIntro2" type="button" role="tab">會員條款</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#itemIntro3" type="button" role="tab">課程報名</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#itemIntro4" type="button" role="tab">常見問題</button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content">
                    <!--購物資訊-->
                    <div class="tab-pane show active" id="itemIntro1" role="tabpanel">
                        <div class="card-body mx-2">
                            <h4 class="fw-bold mt-4 primaryText">購物流程</h4>
                            <p class="card-text mb-4">
                                <ul class="list-unstyled ps-2 h5">
                                    <li class="m-2">
                                        &nbsp;登入會員（畫面右上角）
                                    </li>
                                    <li class="m-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-return-right" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M1.5 1.5A.5.5 0 0 0 1 2v4.8a2.5 2.5 0 0 0 2.5 2.5h9.793l-3.347 3.346a.5.5 0 0 0 .708.708l4.2-4.2a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 8.3H3.5A1.5 1.5 0 0 1 2 6.8V2a.5.5 0 0 0-.5-.5"/>
                                        </svg>
                                        &nbsp;選擇您要購買的物品（可複選）
                                    </li>
                                    <li class="m-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-return-right" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M1.5 1.5A.5.5 0 0 0 1 2v4.8a2.5 2.5 0 0 0 2.5 2.5h9.793l-3.347 3.346a.5.5 0 0 0 .708.708l4.2-4.2a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 8.3H3.5A1.5 1.5 0 0 1 2 6.8V2a.5.5 0 0 0-.5-.5"/>
                                        </svg>
                                        &nbsp;確認購物車內的購買物品右上角結帳
                                    </li>
                                    <li class="m-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-return-right" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M1.5 1.5A.5.5 0 0 0 1 2v4.8a2.5 2.5 0 0 0 2.5 2.5h9.793l-3.347 3.346a.5.5 0 0 0 .708.708l4.2-4.2a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 8.3H3.5A1.5 1.5 0 0 1 2 6.8V2a.5.5 0 0 0-.5-.5"/>
                                        </svg>
                                        &nbsp;選擇運費金額（請確認選擇的物流體積與重量規範，如不清楚請參照:運送/付款資訊）
                                    </li>
                                    <li class="m-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-return-right" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M1.5 1.5A.5.5 0 0 0 1 2v4.8a2.5 2.5 0 0 0 2.5 2.5h9.793l-3.347 3.346a.5.5 0 0 0 .708.708l4.2-4.2a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 8.3H3.5A1.5 1.5 0 0 1 2 6.8V2a.5.5 0 0 0-.5-.5"/>
                                        </svg>
                                        &nbsp;填寫運送資料
                                    </li>
                                    <li class="m-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-return-right" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M1.5 1.5A.5.5 0 0 0 1 2v4.8a2.5 2.5 0 0 0 2.5 2.5h9.793l-3.347 3.346a.5.5 0 0 0 .708.708l4.2-4.2a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 8.3H3.5A1.5 1.5 0 0 1 2 6.8V2a.5.5 0 0 0-.5-.5"/>
                                        </svg>
                                        &nbsp;選擇付款方式（用匯款時請填寫匯款帳號未5碼）
                                    </li>
                                    <li class="m-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-return-right" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M1.5 1.5A.5.5 0 0 0 1 2v4.8a2.5 2.5 0 0 0 2.5 2.5h9.793l-3.347 3.346a.5.5 0 0 0 .708.708l4.2-4.2a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 8.3H3.5A1.5 1.5 0 0 1 2 6.8V2a.5.5 0 0 0-.5-.5"/>
                                        </svg>
                                        &nbsp;訂購完成，若您有設定帳號信箱將會收到一封訂購資料信(可能擋至垃圾信箱)
                                    </li>
                                </ul>
                            </p>
                            <h4 class="fw-bold mt-4 my-3 primaryText">訂單資訊</h4>
                            <div class="accordion accordion-flush" id="terms">
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#payDeliver1" aria-expanded="false">
                                        <h5 class="mb-2">運費說明</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="payDeliver1" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            <ul class="list-unstyled">
                                                <li>
                                                    <h5 class="fw-bold">超商 配送運費</h5>
                                                    <p>
                                                        <ul class="list-unstyled">
                                                            <li class="h5" style="text-indent:2em">常溫 運費NT$120元<small class="text-muted ms-2">消費滿NT$1500免運費</small></li>
                                                            <li class="h5" style="text-indent:2em">冷藏 運費NT$290元<small class="text-muted ms-2">消費滿NT$2000免運費</small></li>
                                                        </ul>
                                                    </p>
                                                </li>
                                                <li>
                                                    <h5 class="fw-bold">宅配 配送運費</h5>
                                                    <p>
                                                        <ul class="list-unstyled">
                                                            <li class="h5" style="padding-left: 2em;">常溫 運費NT$180元<small class="text-muted ms-2">消費滿NT$1500免運費</small></li>
                                                            <li class="h5" style="padding-left: 2em;">冷藏 運費NT$400元<small class="text-muted ms-2">消費滿NT$2000免運費</small></li>
                                                        </ul>
                                                    </p>
                                                </li>
                                                <li>
                                                    <h5>*到店自取不須運費</h5>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#payDeliver2" aria-expanded="false">
                                        <h5 class="mb-2">運送注意事項</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="payDeliver2" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            <ul class="list-unstyled">
                                                <li>
                                                    <p>
                                                        <ol>
                                                            <li class="h5 mb-3">配送範圍限台灣本島各縣市(不含郵政信箱)</li>
                                                            <li class="h5 mb-3">物流配送情況以物流配送時間為準，無法保證到貨時間</li>
                                                            <li class="h5 mb-3">請訂購人保持電話暢通，方便告知訂單狀況</li>
                                                            <li class="h5 mb-3">不同溫層商品無法倂單寄送，週六日及國定例假日不出貨</li>
                                                            <li class="h5 mb-3">若遇天災等特殊狀況（颱風/淹水/路面坍塌），出現商品延誤配達，敬請見諒</li>

                                                        </ol>
                                                    </p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#payDeliver3" aria-expanded="false">
                                        <h5 class="mb-2">付款相關事項</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="payDeliver3" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            <ul class="list-unstyled">
                                                <li>
                                                    <h5 class="fw-bold">折價劵使用規則</h5>
                                                    <p>
                                                        <ol>
                                                            <li class="mb-3" style="padding-left: 1em;">每次線上結帳，只能使用一張折價券，門市及櫃點使用則以另行公告為主</li>
                                                            <li class="mb-3" style="padding-left: 1em;">若結帳商品標註為「不適用折價券」，則該商品不能使用折價券進行折抵</li>
                                                            <li class="mb-3" style="padding-left: 1em;">折價券僅能使用一次且不找零，一經使用無法恢復</li>
                                                            <li class="mb-3" style="padding-left: 1em;">使用折價券的訂單如退貨或取消部分商品，折價券將失效不會歸還</li>
                                                            <li class="mb-3" style="padding-left: 1em;">折價券有使用效期，逾期後則無法使用，且無法恢復</li>
                                                            <li style="padding-left: 1em;">折價券不可折抵運費</li>
                                                        </ol>
                                                    </p>
                                                </li>
                                                <li>
                                                    <h5 class="fw-bold mt-2">付款方式</h5>
                                                    <p>
                                                        <ol>
                                                            <li class="mb-3" style="padding-left: 1em;">信用卡/金融卡付款: 作業流程透過SSL加密機制與3D驗證，保障您的個人隱私資料</li>
                                                            <li class="mb-3" style="padding-left: 1em;">ATM轉帳: 按下結帳後系統會產生虛擬付款帳號，將款項轉入後系統會在一小時內更新付款狀態，若未在指定時效內完成付款，訂單會自動取消</li>
                                                            <li style="padding-left: 1em;">超商取貨付款: 支援全家、7-11便利商店的取貨付款服務，商品到達選擇的門市後，取貨時付款即可</li>
                                                        </ol>
                                                    </p>
                                                </li>
                                                
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h4 class="fw-bold mt-4 my-3 primaryText">網購條款</h4>
                            <div class="accordion accordion-flush" id="terms">
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#term1" aria-expanded="false">
                                        <h5 class="mb-2">交易注意事項</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="term1" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            本網站所提供之商品數量有限，請您於挑選後儘速完成訂購程序，放入購物車不代表您已完成訂購，若有其他使用者在您完成訂購程序前完成程序，系統會通知您該筆商品已售畢，請您自購物車移除。<br><br>
                                            本網站商品之運送依您訂購時選擇及指定之方式為之，商品定價不含運費。若您因部分商品退貨致不符合運費優惠條件時，本公司將自您解約退款之金額中收取該筆訂單之原始運送費用(運送費用依下單時網站公告為準)。<br><br>
                                            您得依消費者保護法第19條規定於貨到後7日內之猶豫期間內，行使解除契約的權利。請注意猶豫期間並非試用期，僅供您評估是否購買該商品之用，若您實際使用該商品，可能會影響您解約退款的權利。<br>                                        
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#term2" aria-expanded="false">
                                        <h5 class="mb-2">智慧財產權</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="term2" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            本網站所有內容，包括但不限：<br>
                                            商品攝影、模特兒照片、美術插圖、商標、其他標示或資訊等，均屬本公司或相關權利人依法擁有智慧財產權之客體，受著作權法、商標法、專利法、營業秘密法及公平交易法之保護，非經本公司或權利人事先許可或授權，不得任意使用，以免涉侵權或違法之責任。                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#term3" aria-expanded="false">
                                        <h5 class="mb-2">服務中止及免責聲明</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="term3" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            本公司將以符合目前一般可合理期待安全性之方式及技術，維護本網站的正常運作。下列情形本公司有權暫停提供本網站服務的全部或部分，且不負事先通知您的義務，本公司對因而產生任何直接或間接的損害，均不負任何賠償或補償的義務：
                                            <ol>
                                                <li>對本網站相關軟硬體設備進行搬遷、更換、升級、保養或維修；</li>
                                                <li>天災或其他不可抗力因素所導致的服務停止或中斷；</li>
                                                <li>因電信或網站公司服務中斷或其他不可歸責於本公司事由所致的服務停止或中斷；</li>
                                                <li>本網站遭外力影響致資訊顯示不正確、或遭偽造、竄故、刪除或擷取，或致系統中斷或不能正常運作；</li>
                                                <li>使用者有違反本網站使用條款或法令之情形而對該使用者暫停或終止服務；</li>
                                                <li>其他本公司認為有需要暫停或終止服務之情形。
                                            </ol>
                                            本公司針對可預知的軟硬體維護計畫，有可能導致網站暫停或終止服務時，將盡可能地於該狀況發生前，以適當方式於本網站公告。                                        
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#term4" aria-expanded="false">
                                        <h5 class="mb-2">違約處理</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="term4" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            為維護本網站全體使用者之權益，若您有下列情形之一者，本公司得暫停或終止您的購物資格或拒絕您使用本網站全部或部分服務：
                                            <ol >
                                                <li>提供錯誤或不實資料進行登錄；</li>
                                                <li>未經本人許可而有盜刷信用卡或其他盜用金融帳號情形；</li>
                                                <li>無故未在通知期限內至該指定門市取貨或未完成貨到付款之取貨，超過本公司所定次數之情形；</li>
                                                <li>經本公司認定有惡意退貨之情事；</li>
                                                <li>對本公司客服部門為騷擾或不當言行；</li>
                                                <li>其他違反本網站使用條款或違法之情事。</li>
                                            </ol>
                                            您同意本公司依本網站使用條款暫停或終止您的購動資格，或拒絕您使用本網站全部或部分服務時，均無須得到您的同意，且本公司對您或任何第三人均不負任何義務或責任。
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#term5" aria-expanded="false">
                                        <h5 class="mb-2">產品訂單</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="term5" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            對於任何透過不正當手段下訂單者，本公司有權在不事先通知的前提下取消其訂單
                                            本公司將會在法律允許的範圍內對活動規則給予必要的說明和解釋。如遇不可抗力因素，本公司擁有取消活動的權利
                                            本公司有保留、修改、變更及一切最终活動解釋的權利
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#term6" aria-expanded="false">
                                        <h5 class="mb-2">本同意書效力、準據法與管轄法院</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="term6" class="accordion-collapse collapse">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            本網站使用條款任何條款的全部或一部份無效時，並不影響其他約定的效力。您與本公司的權利義務關係，應依本網站使用條款及相關適用的本網站公告或規範定之。若有發生任何爭議，您可以向本網站上所記載的客服聯絡方式提出申訴或反應，雙方均應秉持最大誠意，依誠實信用、平等互惠原則協商解決之。若仍未能協商解決，除法律另有規定者外，雙方同意以台灣高雄地方法院為第一審管轄法院。<br>
                                            <b>本同意書若有未盡之處，依中華民國法律解釋、補充及辦理。</b>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--會員條款-->
                    <div class="tab-pane" id="itemIntro2" role="tabpanel">
                        <div class="card-body">
                            <h4 class="fw-bold mt-4 my-3 primaryText">會員條款</h4>
                            <div class="accordion accordion-flush" id="mterms">
                                <h5 class="p-2">快樂羊食品有限公司（以下簡稱快樂羊食品）會依據以下條款提供快樂羊食品官網相關服務：</h5>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#mterm1" aria-expanded="false">
                                        <h5 class="mb-2">會員服務條款簡介</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="mterm1" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            <ol>
                                                <li>本會員服務條款所稱之「會員」，為依照本站所定之加入會員程序加入完成並通過認證者。</li>
                                                <li>當您使用本站服務時，即表示您同意及遵守本服務條款的規定事項及相關法律之規定。</li>
                                                <li>本站保留有審核加入會員資格之權利，另外已加入會員者，本站亦保留有解除其會員資格之權利。</li>
                                                <li>本會員服務條款之修訂，適用於所有會員，當本站修訂本服務條款時，將於本站上公告。</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#mterm2" aria-expanded="false">
                                        <h5 class="mb-2">隱私權保護</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="mterm2" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            尊重並依據本網站「隱私權保護聲明」保護您的隱私(請參閱「隱私權保護聲明」條款)。
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#mterm3" aria-expanded="false">
                                        <h5 class="mb-2">關於會員</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="mterm3" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            本公司將以符合目前一般可合理期待安全性之方式及技術，維護本網站的正常運作。下列情形本公司有權暫停提供本網站服務的全部或部分，且不負事先通知您的義務，本公司對因而產生任何直接或間接的損害，均不負任何賠償或補償的義務：
                                            <ol>
                                                <li>使用本站所提供之會員服務時，於加入會員時所登錄之帳號及密碼使用之。</li>
                                                <li>會員須善盡帳號及密碼的使用與管理之責任。對於使用該會員之帳號及密碼(無關於會員本身或其他人)利用本站服務所造成或衍生之所有行為及結果，會員須自行負擔全部責任。</li>
                                                <li>會員之帳號及密碼遺失，或發現無故遭第三者盜用時，應立即通知本站連絡掛失，因未即時通知，導致本站無法有效防止及修改時，所造成的所有損失，會員應自負全責。</li>
                                                <li>每次結束使用本服務，執行會員之登出並關閉視窗，以確保您的會員權益。</li>
                                                <li>盜用第三者會員之帳號及密碼，導致第三者或本公司遭其他第三人或行政機關之調查或追訴時，第三者會員或本公司有權向您請求損害賠償，包括但不限於訴訟費用、律師費及商譽損失等。</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#mterm4" aria-expanded="false">
                                        <h5 class="mb-2">會員登錄資料</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="mterm4" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            <ol>
                                                <li>會員登錄資料須提供您本人正確、最新及完整的資料。</li>
                                                <li>會員登錄資料不得有偽造、不實等之情事(ex如個人資料及信用卡資料)，一經發現本公司可拒絕其加入會員資格之權利。並得以暫停或終止其會員資格，若違反中華民國相關法律，亦將依法追究。</li>
                                                <li>會員基本資料(ex:住址，電話及其他登錄資料)有變更時，請不定期更新相關個人資料，確保其正確及完整性。若您提供的資料有錯誤或不符等現象，本網站有權暫停或終止您的帳號，並拒絕您繼續使用本服務。</li>
                                                <li>未經會員本人同意，本公司原則上不會將涉及個人隱私之資料開示給第三者，唯資料共用原則...等不在此限(請參閱本站「隱私權保護聲明」相關規定)。</li>
                                                <li>會員應妥善保管密碼，不可將密碼洩露或提供給他人知道或使用；以同一個會員身分證字號和密碼使用本服務所進行的所有行為，都將被認為是該會員本人和密碼持有人的行為。</li>
                                                <li>會員如果發現或懷疑有第三人使用其會員身分證字號或密碼，應該立即通知本公司，採取必要的必要的防範措施。但上述通知不得解釋為本公司對會員負有任何形式之賠償或補償之責任或義務。</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#mterm5" aria-expanded="false">
                                        <h5 class="mb-2">使用行為</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="mterm5" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            <ol>
                                                <li>您使用本服務之一切行為必須符合當地或國際相關法令規範；對於使用者的一切行為，您須自行負擔全部責任。</li>
                                                <li>您同意絕不為非法之目的或以非法方式使用本服務，與確實遵守中華民國相關法規及網際網路之國際慣例，並保證不得利用本服務從事侵害他人權益或違法之行為。</li>
                                                <li>
                                                    您於使用本站會員服務時應遵守以下限制：
                                                    <ol class="list-unstyled">
                                                        <li>有損他人人格或商標權、著作權等智慧財產權或其他權利內容</li>
                                                        <li>使用違反公共秩序或善良風俗或其他不法之文字</li>
                                                        <li>強烈政治、宗教色彩的偏激言論</li>
                                                        <li>未經本公司許可，不得利用本服務或本網站所提供其他資源，包括但不限於圖文資料庫、編寫製作網頁之軟體等，從事任何商業交易行為，或招攬廣告商或贊助人</li>
                                                        <li>其他違反本站「會員服務條款」的內容</li>
                                                    </ol>
                                                </li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#mterm6" aria-expanded="false">
                                        <h5 class="mb-2">本公司專有權利</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="mterm6" class="accordion-collapse collapse">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            <ol>
                                                <li>本服務所載，或本服務所連結之一切軟體或內容，或本公司之廣告商或合夥人所提供之內容，均受其著作權或其他專有權利或法律所保障。</li>
                                                <li>當您傳輸資料至本公司提供之服務時，您即同意此一資料為全開放性(任何人均可瀏覽)。您授權並許可本公司得以重製、修飾、改編或以其他形式使用該內容之全部或一部分，及利用該內容製作衍生著作。衍生著作之著作權悉歸本公司所有。</li>
                                                <li>本公司同意除依本使用條款約定，將前述您的資料及衍生著作置於本網站供網路使用者瀏覽，以及本公司所屬相關媒體外，絕不非法轉供其他直接營利目的或侵害您的權利之使用。</li>
                                                <li>所有網頁之頁面出現之廣告看板與活動訊息，所有權及經營權均為本公司所有，使用者除事先取得本公司同意外，不得自行使用所有訊息。</li>
                                                <li>會員同意並授權本網站，得為提供個人化服務或相關加值服務之目的，提供所需之會員資料給合作單位(第三者)做約定範圍內之運用，如會員不同意將其資料列於合作單位(第三者)產品或服務名單內，可通知本網站於名單中刪除其資料，並同時放棄其本網站以外之購物優惠或獲獎權利。</li>
                                                <li>同時為提供行銷、市場分析、統計或研究、或為提供會員個人化服務或加值服務之目的，會員同意本公司、或本公司之策略合作夥伴，得記錄、保存、並利用會員在本網站所留存或產生之資料及記錄，同時在不揭露各該資料之情形下得公開或使用統計資料。</li>
                                                <li>對於會員所登錄之個人資料，會員同意本網站得於合理之範圍內蒐集、處理、保存、傳遞及使用該等資料，以提供使用者其他資訊或服務、或作成會員統計資料、或進行關於網路行為之調查或行銷研究。</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#mterm7" aria-expanded="false">
                                        <h5 class="mb-2">終止授權</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="mterm7" class="accordion-collapse collapse">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            您使用本服務之行為若有任何違反法令或本使用條款或危害本網站或第三者權益之虞時，本公司有權不經告知您，立即暫時或永久終止您使用本服務之授權。
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#mterm8" aria-expanded="false">
                                        <h5 class="mb-2">修改權</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="mterm8" class="accordion-collapse collapse">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            <ol>
                                                <li>當您開始使用本服務時，即表示您已充分閱讀、瞭解與同意接受本條款之內容。
                                                    本公司有權於任何時間修改與變更本條款之內容，並將不個別通知會員，建議您定期查閱本服務條款。如您於本條款修改與變更後仍繼續使用本服務，則視為您已閱讀、瞭解與同意接受本條款修改或變更。</li>
                                                <li>本公司有權暫時或永久修改或中止提供本服務給您，您不得因此要求任何賠償。</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#mterm9" aria-expanded="false">
                                        <h5 class="mb-2">會員身份終止與本公司通知之義務</h5>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                        </svg>
                                    </button>
                                    <div id="mterm9" class="accordion-collapse collapse">
                                        <div class="accordion-body px-4 border border-2 rounded-3">
                                            <ol>
                                                <li>本公司具有更改各項服務內容或終止任一會員帳戶服務之權利。</li>
                                                <li>若會員決定終止本公司會員資格，可直接以電子郵件的方式通知本公司或是由本公司所提供之機制進行取消，本公司將儘快註銷您的會員資料。</li>
                                                <li>會員有通知取消本公司會員資格之義務，並自停止本公司會員身份之日起（以本公司電子郵件發出日期為準），喪失所有本服務所提供之優惠及權益。</li>
                                                <li>為避免惡意情事發生致使會員應享權益損失，當會員通知本公司停止會員身份時，本公司將再次以電子郵件確認無誤後，再進行註銷會員資格。</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--課程報名-->
                    <div class="tab-pane" id="itemIntro3" role="tabpanel">
                        <div class="accordion accordion-flush" id="terms">
                            <!--報名流程-->
                            <div class="accordion-item">
                                <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#shoppingNote1" aria-expanded="false">
                                    <h5 class="mb-2">報名流程</h5>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                        <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                    </svg>
                                </button>
                                <div id="shoppingNote1" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                    <div class="accordion-body px-4 border border-2 rounded-3">
                                        <ol>
                                            <li>現場報名流程</li>
                                            <li>線上報名流程</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            <!--繳費需知-->
                            <div class="accordion-item">
                                <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#shoppingNote2" aria-expanded="false">
                                    <h5 class="mb-2">報名流程</h5>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                        <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                    </svg>
                                </button>
                                <div id="shoppingNote2" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                    <div class="accordion-body px-4 border border-2 rounded-3">
                                        <ol>
                                            <li>現場報名流程</li>
                                            <li>線上報名流程</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            <!--請假辦法-->
                            <div class="accordion-item">
                                <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#shoppingNote3" aria-expanded="false">
                                    <h5 class="mb-2">報名流程</h5>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                        <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                    </svg>
                                </button>
                                <div id="shoppingNote3" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                    <div class="accordion-body px-4 border border-2 rounded-3">
                                        <ol>
                                            <li>現場報名流程</li>
                                            <li>線上報名流程</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            <!--退費辦法-->
                            <div class="accordion-item">
                                <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#shoppingNote4" aria-expanded="false">
                                    <h5 class="mb-2">報名流程</h5>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                        <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                    </svg>
                                </button>
                                <div id="shoppingNote4" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                    <div class="accordion-body px-4 border border-2 rounded-3">
                                        <ol>
                                            <li>現場報名流程</li>
                                            <li>線上報名流程</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            <!--需知-->
                            <div class="accordion-item">
                                <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#shoppingNote5" aria-expanded="false">
                                    <h5 class="mb-2">報名流程</h5>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#543c26" class="bi bi-caret-down-square-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
                                        <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z"/>                                            
                                    </svg>
                                </button>
                                <div id="shoppingNote5" class="accordion-collapse collapse" aria-labelledby="flush-headingOne">
                                    <div class="accordion-body px-4 border border-2 rounded-3">
                                        <ol>
                                            <li>現場報名流程</li>
                                            <li>線上報名流程</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--常見問題-->
                    <div class="tab-pane" id="itemIntro4" role="tabpanel">
                        <div class="card-body">
                            <p class="card-text">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <div class="noteQ mb-2 ms-2">請問實體店面商品買錯可以退換貨嗎？</div>
                                        <div class="noteA mb-2 ms-2 primaryText fw-bold">實體店面無鑑賞期，一律不提供退換貨。<br>
                                            結帳時請當場確認商品再離開，感謝您的配合。</div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="noteQ m-2">我可以在門市購買，再請你們幫我宅配嗎？</div>
                                        <div class="noteA m-2 primaryText fw-bold">可以的，告知門市人員就會請人為您做後續處理。</div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="noteQ m-2">請問付款方式有哪些？</div>
                                        <div class="noteA m-2 primaryText fw-bold">我們提供貨到付款、ATM匯款、信用卡/金融卡，如想要更詳細內容請至“購物流程”查詢。</div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="noteQ m-2">我不太會網路操作下單，請問可以電話訂購嗎？</div>
                                        <div class="noteA m-2 primaryText fw-bold">可以的，請撥打07-722603，會有專人為您服務。</div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="noteQ m-2">我已經下訂單了，但我想修改內容怎麼辦？</div>
                                        <div class="noteA m-2 primaryText fw-bold">請在營業時間內致電洽詢變更，如已出貨則僅能下次訂購。</div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="noteQ m-2">請問我下單了之後，最快什麼時候可以收到包裹？</div>
                                        <div class="noteA m-2 primaryText fw-bold">商品到貨日為繳款確認（貨到付款除外）後3-7個工作天內送達(不含例假日、國定假日)。</div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="noteQ m-2">請問我的商品有瑕庛和異常要怎麼處理？</div>
                                        <div class="noteA m-2 primaryText fw-bold">請您先行拍照錄影存證並迅速通知本公司客服人員，我們會盡快為您處理。</div>
                                    </li>
                                    
                                </ul>
                                <button type="button" class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#stillQ" aria-expanded="false" aria-controls="stillQ"></button>
                            </p>
                            <div class="collapse" id="stillQ">
                                <div class="pad fw-bold h5">仍有未解決的問題嗎? 歡迎回報或洽詢客服!</div>
                                    <form action="#" class="row g-3 p-4 my-4" role="form" method="POST">
                                        <!--名-->
                                        <div class="col-md-12">
                                            <input type="text" class="form-control" id="subject" name="subject" placeholder="姓名">
                                        </div>
                                        <!--相關-->
                                        <div class="col-md-12">
                                            <div class="my-1">類別</div>
                                            <div class="form-check form-check-inline my-2">
                                                <input class="form-check-input" type="checkbox" value="" id="relatedPodcut">
                                                <label class="form-check-label" for="relatedPodcut">
                                                  產品相關
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" value="" id="relatedClass">
                                                <label class="form-check-label" for="relatedClass">
                                                  課程相關
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" value="" id="relatedOperate">
                                                <label class="form-check-label" for="relatedOperate">
                                                  營運相關
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" value="" id="relatedSold">
                                                <label class="form-check-label" for="relatedSold">
                                                  售貨流程相關
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" value="" id="relatedOther">
                                                <label class="form-check-label" for="relatedOther">
                                                  其他
                                                </label>
                                            </div>
                                        </div>
                                        <!--內容-->
                                        <div class="col-12 my-2">
                                            <textarea class="form-control" id="adviceContent" name="adviceContent" rows="8" cols="20" placeholder="內容"></textarea>
                                        </div>
                                        
                                        <div class="col-12 text-center">
                                            <button type="submit" class="btn btn-primary w-25 mt-2">送出</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        
                    </div>
                </div>
                
            </div>
        </div>
        
    </div>
    

    <!--頁尾-->
    <?php include("share/footer.php"); ?>
        






    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
</body>
</html>



