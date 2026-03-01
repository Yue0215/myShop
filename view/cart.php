
<header>
    <?php
        use Src\Core\Database;
        use Src\Http\Session;
        use Src\Model\Product;
        require_once(BASE_PATH.'/view/partial/navbar.php');
        echo "<nav aria-label='breadcrumb'>
                <ol class='breadcrumb mx-2'>
                    <li class='breadcrumb-item'><a href='index.php'>Home</a></li>
                    <li class='breadcrumb-item active' aria-current='page'>Cart</li>
                </ol>
            </nav>";
    ?>
    <div class="mx-0 mx-sm-5 my-3 pt-3">
        <h1 class="fw-bold mx-3">購物車</h1>
        <div class="mx-3 titleAnimation cartTitle"></div>
    </div>
</header>
<main class="container my-3">
    <div class="row g-3 content">
        <?php
            if(Session::get('cartItems')!==null && count(Session::get('cartItems'))>0){
                $product= new Product(new Database());
                carts($product,Session::get('cartItems'));
                $totalPrice= Session::get('totalPrice');
                echo "<data class='w-100 text-end border-bottom border-2 mb-3 mt-5 fs-5 fw-bold priText' id='totalPrice' value='$totalPrice'>總金額 TWD $totalPrice</data>";
            }else{
                echo "<div class='col-12'>
                        <p>No Info</p>
                    </div>";
            }
        ?>
    </div>
    <template id="noCart">
        <div class="col-12">
            <p>No Info</p>
        </div>
    </template>
</main>
<div class="w-100 py-3" style="height:1rem"></div>
<a href="bill_list.php" class="btn btn-primary position-fixed<?php echo ((Session::get('state')===true)?' member':'')  ?>" id="checkOut" data-action="checkOut">
    結帳gogo
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#eee" class="bi bi-fast-forward-fill" viewBox="0 0 16 16" preserveAspectRatio="xMidYMid meet">
        <path d="M7.596 7.304a.802.802 0 0 1 0 1.392l-6.363 3.692C.713 12.69 0 12.345 0 11.692V4.308c0-.653.713-.998 1.233-.696z"/>
        <path d="M15.596 7.304a.802.802 0 0 1 0 1.392l-6.363 3.692C8.713 12.69 8 12.345 8 11.692V4.308c0-.653.713-.998 1.233-.696z"/>
    </svg>
</a>