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
    <?php 
        include("share/toTop.php");
        include("share/header.php");
    ?>
    <!--最新消息區-->
    <div class="container pad">
        <div class="mb-5 titlefont fw-bold primaryText" style="margin-top:12rem;">
            最新消息
            <div class="secondaryBack span" style="width:0px;height:0.3em;"></div>
        </div>
        <div class="row row-cols-1 row-cols-lg-2 d-flex align-items-stretch">
        <?php
            $link = mysqli_connect('localhost', 'root', 'root123456', 'group_23', '3306');

            mysqli_query($link, 'SET CHARACTER SET utf8');
            mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
            if ($table = mysqli_query($link, "SELECT * FROM news ORDER BY date DESC limit 8;")) {
                while ($row = mysqli_fetch_assoc($table)) {
                    $title= $row["title"];
                    $img= $row["img"];
                    $date=$row['date'];
                    echo "<div class=\"col mb-4\">
                    <div class=\"h-100 border border-2\">
                        <img src=\"$img\" class=\"card-img-top\" alt=\"...\" style=\"height:70%;\">
                        <div class=\"card-body d-flex flex-column justify-content-between\" style=\"height:30%;\">
                            <h5>$title</h5>
                            <div class=\"d-flex justify-content-between mt-2\">
                                <a href=\"news_detail.php?news=$title\" class=\"text-decoration-none\">read more</a>
                                <p class=\"card-text text-end\"><small class=\"text-muted\">$date 發布</small></p>                            
                            </div>
                        </div>
                     </div>
                    </div>";

                }
            }
        ?>
            <!-- <div class="col">
                <div class="card mb-4">
                    <img src="image/carousel/1.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h3 class="card-title"><b>泡芙實作挑戰課｜</b><br></h3>
                        <h5>想做出外酥內餡滑順、完美膨脹的泡芙？<br>
                            這堂課，曾老師將手把手教你征服烘焙界的“膨膨王者”——法式泡芙！<br></h5>
                        <div class="d-flex justify-content-between mt-2">
                            <a href="news_detail.html" class="text-decoration-none">read more</a>
                            <p class="card-text text-end"><small class="text-muted">兩天前發布</small></p>                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="col pad">
                <div class="card mb-4">
                    <img src="image/carousel/1.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4 class="card-title"><b>酥脆泡芙實作課｜</b><br>跟著曾老師征服經典法式甜點！</h4>
                        <p class="card-text text-end"><small class="text-muted">兩天前發布</small></p>                            
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card mb-4">
                    <img src="image/carousel/1.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4 class="card-title"><b>酥脆泡芙實作課｜</b><br>跟著曾老師征服經典法式甜點！</h4>
                        <p class="card-text text-end"><small class="text-muted">兩天前發布</small></p>                            
                    </div>
                </div>
            </div> -->
            
        </div>
    </div>
    <?php include("share/footer.php"); ?>
    <script src="bootstrap_self/bootstrap.js"></script>
    <script src="javascript.js"></script>
</body>
</html>