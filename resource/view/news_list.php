<?php
    use Support\Util;
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb mx-2 fs-5">
        <li class="breadcrumb-item"><a href="<?=BASE_URL?>/home">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">News</li>
    </ol>
</nav>
<main class="container">
    <header class="my-3 pt-3">
        <h1 class="fw-bold">最新消息</h1>
        <div class="titleAnimation newsTitle"></div>
    </header>
    <div class="row row-cols-1 row-cols-lg-2 align-items-stretch">
<?php
    foreach($newsList as $news){
        $id= $news->get('id');
        $title= Util::escape($news->get('title'));
        $hashtag= Util::escape($news->get('hashtag'));
        $content= Util::escape($news->get('content'));
        $img= NEWS_IMG_PATH.Util::escape($news->get('img'));
        $time= explode(' ',$news->get('launchedTime'))[0];
        $newsPath= BASE_URL."/news/$id";
        echo <<<HTML
        <article class="col d-flex align-items-stretch mb-4">
            <a href="{$newsPath}" class="card d-inline-block mb-3 h-100 w-100 news">
                <div class="row h-100">
                    <figure class="col-5 h-100">
                        <img src="{$img}" alt="最新消息" class="img-fluid w-100 h-100 p-1">
                    </figure>
                    <div class="col-7 h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-around"> 
                            <h2 class="card-title fs-4 fw-bold">$title<br></h2>
                            <p class="card-text">$content</p>
                            <time class="card-text text-end text-muted" datetime="{$time}">$time 發布</time>                            
                        </div>
                    </div>
                </div>
            </a> 
        </article>
HTML;
    }
?>
    </div>
</main>
