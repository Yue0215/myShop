
<?php
    use Support\Util;
    $title= Util::escape($news->get('title'));
    $hashtag= Util::escape($news->get('hashtag'));
    $content= nl2br(Util::escape($news->get('content')));
    $img= NEWS_IMG_PATH.Util::escape($news->get('img'));
    $time= explode(' ',$news->get('launchedTime'))[0];
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb mx-2 fs-5">
        <li class="breadcrumb-item"><a href="<?=BASE_URL?>/home">Home</a></li>
        <li class="breadcrumb-item"><a href="<?=BASE_URL?>/news">News</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?=$title?></li>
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
        <?php
            if(!empty($img)){
                echo <<<HTML
                    <figure class="col-12 col-lg-5 order-0 order-lg-1 newsImg">
                        <img src="{$img}" alt="<?=$title?>圖片" class="img-fluid w-100 h-100">
                    </figure>
HTML;
            }
        ?>
    </article>
</main>
