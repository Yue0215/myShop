
<?php
    use Support\Util;

    //特定消息頁面
    $title= Util::escape($item['title']);
    $hashtag= Util::escape($item['hashtag']);
    $content= Util::escape($item['content']);
    $img= ASSETS_BASE_PATH.Util::escape($item['img_path']);
    $time= mb_substr(Util::escape($item['updated_time']),0,10);
?>


<nav aria-label="breadcrumb">
    <ol class="breadcrumb mx-2 fs-5">
        <li class="breadcrumb-item"><a href="<?=BASE_URL?>/home">Home</a></li>
        <li class="breadcrumb-item"><a href="<?=BASE_URL?>/news">News</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?=Util::escape($item['title'])?></li>
    </ol>
</nav>
<main class="container">
    <article class="row g-2 my-5 align-items-stretch">
        <div class="col-12 col-lg-7 order-1 order-lg-0 pb-4 newsText">
            <div class="h-100 d-flex flex-column justify-content-between m-2"> 
                <header>
                    <h1 class="fw-bold mb-3"><?=$title?></h1>
                    <span class="p-1 fw-bold hashtag"><?=$hashtag?></span>
                </header>
                <p class="fs-5 border-start border-4 px-2 py-1 my-2"><?=$content?></p>
                <time class="text-end initialism text-muted" datetime="<?=$time?>"><?=$time?> 發布</time>                            
            </div>
        </div>
        <figure class="col-12 col-lg-5 order-0 order-lg-1 newsImg">
            <img src="<?=$img?>" alt="<?=$title?>圖片" class="img-fluid w-100 h-100">
        </figure>
    </article>
</main>
