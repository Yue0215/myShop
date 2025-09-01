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
    <?php include("share/header.php"); 
        $link = mysqli_connect('localhost', 'root', 'root123456', 'group_23', '3306');

        mysqli_query($link, 'SET CHARACTER SET utf8');
        mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
        $nth = 1;
        if ($table = mysqli_query($link, "SELECT * FROM news WHERE title='{$_GET['news']}';")) {
            while ($row = mysqli_fetch_assoc($table)) {
    
    #消息內容
    
        echo "<div class=\"container-fluid pad\">
            <div class=\"row row-cols-1 row-cols-lg-2\" style=\"margin-top:9rem;\">
                <div class=\"col\">
                    <img src=\"{$row['img']}\" class=\"border rounded-3 img-fluid w-100 h-100\" style=\"object-fit: cover;\" alt=\"消息圖片\">
                </div>
                <div class=\"col\">
                    <div class=\"int_top\">
                        <div class=\"h4 m-3 mt-lg-0\">
                            <h2 class=\"card-title mt-5 mb-4\">{$row['title']}</h2>
                            {$row['subtitle']}
                        </div>
                        <div class=\"h6 m-3 mt-lg-0 d-flex justify-content-end flex-wrap\">";
        $hashtag=explode(',',$row['hashtag']);
        foreach($hashtag as $x){
                echo "<span class=\"border rounded-pill m-2 p-1 px-2\" style=\"background-color: \#ddd;white-space: nowrap;\"># $x</span>";
        };
        echo "
                        
                    </div>
                </div>
                <div class=\"int_bottom h5\">
                    <div class=\"m-3 mb-4 ps-3 py-1 border-start border-2\">
                        詳細介紹：<br>
                        
                        {$row['intro']}
                    </div>
                    <div class=\"m-3 mb-4 ps-3 py-1 border-start border-2\">
                        相關資訊：<br>
                        {$row['info']}
                    </div>
                    
                    <div class=\"m-3 mb-4 ps-3 py-1 border-start border-2\">
                        備註：<br>
                        <div class=\"mt-2\">{$row['note']}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>";
    }}
    ?>



    <?php include("share/footer.php")?>
    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
</body>
</html>