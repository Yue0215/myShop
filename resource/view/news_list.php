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
    foreach( $items as $item){
        $id= Util::escape($item['id']);
        $title= Util::escape($item['title']);
        $hashtag= Util::escape($item['hashtag']);
        $content= Util::escape(explode("\n",$item['content'])[0]);
        $img= ASSETS_BASE_PATH.Util::escape($item['img_path']);
        $time= mb_substr(Util::escape($item['updated_time']),0,10);
        echo "<article class='col d-flex align-items-stretch mb-4'>
            <a href='".BASE_URL."/news/$id' class='card d-inline-block mb-3 h-100 w-100 news'>";
        echo <<<HTML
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
        echo "</div>";
?>
</main>
