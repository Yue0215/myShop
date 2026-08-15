<?php
    use Support\Util;
    require_once BASE_PATH.'/resource/view/partial/template.php';
?>
<main>
    <h1 class="visually-hidden">快樂羊烘焙屋｜烘焙材料專賣店</h1>
    <!--幻燈片-->
    <section id="carousel" class="carousel slide carousel-fade m-2 m-lg-5" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?=ASSETS_BASE_PATH?>img/test.jpg" class="d-block" alt="...">
            </div>
            <div class="carousel-item">
                <img src="<?=ASSETS_BASE_PATH?>img/test.jpg" class="d-block" alt="...">
            </div>
            <div class="carousel-item">
                <img src="<?=ASSETS_BASE_PATH?>img/test.jpg" class="d-block" alt="...">
            </div>
        </div>
    </section>

    <!--最新消息-->
    <section class="my-5 pt-3">
        <h2 class="text-center item-title fw-bold m-5">ꕤ 最新消息 ꕤ</h2>
        <div class="container">
            <div class="row row-cols-1 row-cols-lg-2 g-3">
                <?php 
//                     if(!empty($nItems)){
//                         foreach( $nItems as $item){
//                             $id= $item['id'];
//                             $title= Util::escape($item['title']);
//                             $content= Util::escape(explode("\n",$item['content'])[0]);
//                             $img= ASSETS_BASE_PATH.Util::escape($item['img_path']);
//                             $time= Util::escape(mb_substr($item['updated_time'],0,10));
    
//                             echo "<div class='col d-flex align-items-stretch'>
//                                 <a href='".BASE_URL."/news/$id' class='card d-inline-block h-100 w-100 news'>";
//                             echo <<<HTML
//                                     <article class="row h-100">
//                                         <div class="col-12 col-sm-5 col-lg-6 col-xl-5 d-flex align-items-center">
//                                             <img src="$img" alt="最新消息" class="w-100 h-100 p-1">
//                                         </div>
//                                         <div class="col-12 col-sm-7 col-lg-6 col-xl-7 flex-grow-1">
//                                             <div class="card-body h-100 d-flex flex-column justify-content-around"> 
//                                                 <h4 class="card-title fw-bold">$title<br></h4>
//                                                 <p class="card-text">$content</p>
//                                                 <time class="card-text text-end text-muted" datetime="{$time}">$time 發布</time>                            
//                                             </div>
//                                         </div>
//                                     </article>
//                                 </a> 
//                             </div>
// HTML;
//                         }
//                         echo "</div>
//                             <div class='row'>
//                                 <div class='col-12 text-end p-2'>
//                                     <a href='".BASE_URL."/news' class='btn btn-primary'>看更多
//                                         <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor'
//                                             class='bi bi-caret-right-fill' viewBox='0 0 16 16' preserveAspectRatio='xMidYMid meet'>
//                                             <path
//                                                 d='m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z' />
//                                         </svg>
//                                     </a>
//                                 </div>
//                             </div>";
//                     }else{
                        echo "<p class='col showError'>出現錯誤，暫時無法顯示😥</p>";
                    // }
                ?>
        </div>
    </section>

    <!--新品上市-->
    <section class="my-5 pt-3">
        <h2 class="text-center item-title fw-bold m-5">ꕤ 新品上市 ꕤ</h2>
        <div class="container">
            <div class="row row-cols-2 row-cols-lg-4 g-3">
                <?php
                    if(!empty($productCards)){
                        foreach($productCards as $productCard){
                            require BASE_PATH.'/resource/view/component/productCard.php';
                        }    
                        echo "</div>
                            <div class='row'>
                                <div class='col-12 text-end p-2'>
                                    <a href='".BASE_URL."/products/allItems/time' class='btn btn-primary'>看更多
                                        <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor'
                                            class='bi bi-caret-right-fill' viewBox='0 0 16 16' preserveAspectRatio='xMidYMid meet'>
                                            <path
                                                d='m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z' />
                                        </svg>
                                    </a>
                                </div>
                            </div>";
                    }else{
                        echo "<p class='col-12 showError'>出現錯誤，暫時無法顯示😥</p>";
                    }
                ?>
            </div>
        </div>
    </section>
</main>
