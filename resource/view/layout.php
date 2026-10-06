<?php header('Content-Type:text/html; charset=utf-8'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- google字體 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+JP:wght@300;400;500;600;700&family=Yusei+Magic&family=Zen+Maru+Gothic:wght@300;400;500;700&family=Zen+Old+Mincho&display=swap" rel="stylesheet">
    <!--CSS-->
    <link rel="stylesheet" href="<?=ASSETS_BASE_PATH?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?=ASSETS_BASE_PATH?>css/style.css">
    <title><?=$page?></title>
    <link rel="icon" type="image/x-icon" href="<?=ASSETS_BASE_PATH?>img/shop/icon.jpg">
</head>
<body id=<?=$page?>>
    <div id="pageMask" class="hide"></div>
    <?php 
        // require_once(BASE_PATH.'/resource/view/partial/template.php');
        echo $content;
        include_once(BASE_PATH.'/resource/view/component/footer.php');
    ?>


    <!--JS-->
    <script src="<?=ASSETS_BASE_PATH?>js/bootstrap.bundle.min.js"></script>
    <script type="module" src="<?=ASSETS_BASE_PATH?>js/main.js"></script>
    <script src="<?=ASSETS_BASE_PATH?>js/sweetalert2.all.min.js"></script>
</body>

</html>