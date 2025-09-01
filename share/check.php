<!--判斷是否登入-->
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
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        
    </head>

    <body>

        <?php
            $root_account="root";
            $root_password="root123456";
            
            //若無紀錄重置登入狀態
            if (isset($_COOKIE['login'])){
                if($_COOKIE['login']==1){
                    //紀錄為已登入
                    if($_COOKIE['user']=='root'){
                        //header("Location:../index.php");
                    }else{
                        header("Location:../news.php");
                    }
                }else if($_COOKIE['login']==0){
                    if(isset($_COOKIE['type_wrong'])){
                        setcookie('type_wrong',0,time()+1800,'/');
                    }
                    if($_SERVER['PHP_SELF']!="/web/login.php" or $_SERVER['PHP_SELF']!="/login.php"){
                        $try_time=0;
                        header("Location:../login.php");
                    }
                    //輸入帳密
                    //管理者
                    if($_POST["account"]=="root" && $_POST["pwdL"]=="root123456"){
                        $login=1;
                        $keep_time=time()+43200;
                        // $web="index.php";
                        setcookie("login",1,$keep_time,"/");
                        setcookie("user","root",$keep_time,"/");
                        header("Location:../index.php");
                    }else{
                        //使用者
                        $link = mysqli_connect('localhost', 'root', 'root123456', 'baked_goods_website', '3307');
                        mysqli_query($link, 'SET CHARACTER SET utf8');
                        mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
                        echo "1";
                        $table=mysqli_query($link, "SELECT id,phone,password FROM member_info WHERE phone=\"{$_POST['account']}\";");
                        if($record = mysqli_fetch_assoc($table)) {
                            if($_POST['pwdL']==$record['password']){
                                $login=1;
                                $keep_time=time()+43200;
                                // $web="news.php";
                                setcookie("login",1,$keep_time,"/");
                                setcookie("user",$record['id'],$keep_time,"/");
                                // setcookie("web",$web,$keep_time,"/");
                                header("Location:../news.php");
                            }     
                        }else{
                            //錯誤
                            $try_time++;
                            setcookie("try_time",$try_time,time()+1800,"/");  
                            setcookie('type_wrong',1,time()+1800,'/');
                            //header("Location:{$_SERVER['HTTP_REFERER']}");                
                        }
                    }
                    
                }
            
            }else{
                $try_time=0;
                $login=0;
                //紀錄嘗試登入次數錯誤多次須等30mins
                setcookie("login",$login,time()+1800,"/");
                setcookie("try_time",$try_time,time()+1800,"/");
                header("Location:{../login.php}");                
            }
            
        ?>  

            

    </body>
</html>