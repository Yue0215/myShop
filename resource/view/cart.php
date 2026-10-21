<nav aria-label="breadcrumb">
    <ol class="breadcrumb mx-2">
        <li class="breadcrumb-item"><a href="<?=BASE_URL?>/home">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Cart</li>
    </ol>
</nav>
<main class="container my-3">
    <div class="mx-0 my-3 pt-3">
        <h1 class="fw-bold mx-3">購物車</h1>
        <div class="mx-3 titleAnimation cartTitle"></div>
    </div>
    <div class="row row-cols-1 g-3 content">
        <?php
            if(!empty($cartItems)){
                foreach($cartItems as $cartItem){
                    require BASE_PATH.'/resource/view/component/cartItemUnit.php';
                }
                echo "<data class='w-100 text-end border-bottom border-2 mb-3 mt-5 fs-5 fw-bold priText' id='totalPrice' value='$totalPrice'>總金額 TWD $totalPrice</data>";
            }else{
                $path= BASE_URL.'/products';
                echo "<div class='col'>
                        <p class='ms-3 fs-5'>目前購物車沒有商品</p>
                        <a href='$path' class='btn btn-primary ms-3 my-3' role='button'>點我逛逛 !</a>
                    </div>";
            }
        ?>
    </div>
    <template id="noCart">
        <div class="col">
            <p class='ms-3 fs-5'>目前購物車沒有商品</p>
            <a href="<?=BASE_URL ?>/products" class="btn btn-primary ms-3 my-3" role="button">點我逛逛 !</a>
        </div>
    </template>
</main>
<div class="w-100 py-3" style="height:1rem"></div>
<?php
    if(!empty($cartItems)){
        echo "<a href='".BASE_URL."/bill_check' class='btn btn-primary position-fixed' id='checkOut'>
            結帳gogo
            <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' fill='#eee' class='bi bi-fast-forward-fill' viewBox='0 0 16 16' preserveAspectRatio='xMidYMid meet'>
                <path d='M7.596 7.304a.802.802 0 0 1 0 1.392l-6.363 3.692C.713 12.69 0 12.345 0 11.692V4.308c0-.653.713-.998 1.233-.696z'/>
                <path d='M15.596 7.304a.802.802 0 0 1 0 1.392l-6.363 3.692C8.713 12.69 8 12.345 8 11.692V4.308c0-.653.713-.998 1.233-.696z'/>
            </svg>
        </a>";
    }
?>