<header>
    <?php
        use Src\Core\Database;
        use Src\Core\Util;
        use Src\Model\News;
        
        require_once(BASE_PATH.'/view/partial/navbar.php');
        $news= new News(new Database());
        if(isset($_GET['index']) && ctype_digit($_GET['index'])){
            $id= $_GET['index'];
            $item= [];
            if($id!=NULL){ $item= $news->getNewsById($id); }
            echo "<nav aria-label='breadcrumb'>
                    <ol class='breadcrumb mx-2 fs-5'>
                        <li class='breadcrumb-item'><a href='".BASE_URL."index'>Home</a></li>
                        <li class='breadcrumb-item'><a href='".BASE_URL."news'>News</a></li>
                        <li class='breadcrumb-item active' aria-current='page'>". Util::e($item[0]['title']) ."</li>
                    </ol>
                </nav>";
        }else{
            $id= NULL;
            echo "<nav aria-label='breadcrumb'>
                    <ol class='breadcrumb mx-2 fs-5'>
                        <li class='breadcrumb-item'><a href='".BASE_URL."index'>Home</a></li>
                        <li class='breadcrumb-item active' aria-current='page'>News</li>
                    </ol>
                </nav>";
        }
    ?>
</header>


<main class="container">
<?php
    if(!empty($item)){
        //特定消息頁面
        $item= $item[0];
        $title= Util::e($item['title']);
        $hashtag= Util::e($item['hashtag']);
        $content= Util::e($item['content']);
        $img= ASSETS_BASE_PATH.Util::e($item['img_path']);
        $time= mb_substr(Util::e($item['updated_time']),0,10);
        echo <<<HTML
    <article class="row g-2 my-5 align-items-stretch">
        <div class="col-12 col-lg-7 order-1 order-lg-0 pb-4 newsText">
            <div class="h-100 d-flex flex-column justify-content-between m-2"> 
                <header>
                    <h1 class="fw-bold mb-3">$title</h1>
                    <span class="p-1 fw-bold hashtag">$hashtag</span>
                </header>
                <p class="fs-5 border-start border-4 px-2 py-1 my-2">$content</p>
                <time class="text-end initialism text-muted" datetime="{$time}">$time 發布</time>                            
            </div>
        </div>
        <figure class="col-12 col-lg-5 order-0 order-lg-1 newsImg">
            <img src="$img" alt="{$title}圖片" class="img-fluid w-100 h-100">
        </figure>
    </article>
HTML;
    }else{
        //消息總覽
        echo "<header class='my-3 pt-3'>
                    <h1 class='fw-bold'>最新消息</h1>
                    <div class='titleAnimation newsTitle'></div>
                </header>
                <div class='row row-cols-1 row-cols-lg-2 align-items-stretch'>";
        $items= $news->getNewsByState(['專頁顯示','首頁與專頁顯示']);
        foreach( $items as $item){
            $id= Util::e($item['id']);
            $title= Util::e($item['title']);
            $hashtag= Util::e($item['hashtag']);
            $content= Util::e(explode("\n",$item['content'])[0]);
            $img= ASSETS_BASE_PATH.Util::e($item['img_path']);
            $time= mb_substr(Util::e($item['updated_time']),0,10);
            echo "<article class='col d-flex align-items-stretch mb-4'>
                <a href='".BASE_URL."news/$id' class='card d-inline-block mb-3 h-100 w-100 news'>";
            echo <<<HTML
                    <div class="row h-100">
                        <figure class="col-5 h-100">
                            <img src="$img" alt="最新消息" class="img-fluid w-100 h-100 p-1">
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
    }
?>
    
</main>
