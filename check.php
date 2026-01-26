<?php session_start();?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <!-- Bootstrap CSS -->
        <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" /> -->
        <link rel="stylesheet" href="assets/style.css">
        <link rel="stylesheet" href="bootstrap_self/bootstrap.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        
    </head>

    <body>
        
        <?php
            //登入檢查
            if(isset($_GET['type']) && $_GET['type'] == 'login') {
                //登出
                if(isset($_GET['logout']) && $_GET['logout']==1){
                    setcookie("login","",time()-60,"/");
                    setcookie("user","",time()-60,"/");
                    header("Location:login.php");
                    exit();
                }
                //管理者帳號
                $root_account="admin";
                $root_password="admin123456";
                if(isset($_COOKIE['login']) && $_COOKIE['login']==1){
                    //紀錄為已登入
                    if($_COOKIE['user']=='root'){
                        header("Location:manager.php");
                    }else{
                        header("Location:member.php");
                    }
                }else{ 
                    //若無紀錄重置登入狀態
                    if(!isset($_COOKIE['login'])){
                        $try_time=0;
                        $login=0;
                        setcookie("login",$login,time()+1800,"/");
                        setcookie("try_time",$try_time,time()+1800,"/");
                    }
                    //若未登入則導向登入畫面
                    if($_SERVER['HTTP_REFERER']!="http://127.0.0.1/web/login.php"){
                        $try_time=0;
                        header("Location:login.php");
                        exit();
                    }
                    //輸入帳密
                    //管理者
                    if($_POST["account"]==$root_account && $_POST["pwdL"]==$root_password){
                        $login=1;
                        $keep_time=time()+43200;
                        setcookie("login",1,$keep_time,"/");
                        setcookie("user","root",$keep_time,"/");
                        header("Location:manager.php");
                        exit();
                    }else{
                        //使用者
                        $link = mysqli_connect('localhost', 'root', 'root123456', 'group_23', '3306');
                        mysqli_query($link, 'SET CHARACTER SET utf8');
                        mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
                        $table=mysqli_query($link, "SELECT id,phone,password FROM member_info WHERE phone=\"{$_POST['account']}\";");
                        if($record = mysqli_fetch_assoc($table)) {
                            if($_POST['pwdL']==$record['password']){
                                $login=1;
                                $keep_time=time()+36000;
                                setcookie("login",1,$keep_time,"/");
                                setcookie("user",$record['id'],$keep_time,"/");
                                header("Location:member.php");
                                exit();
                            }     
                        }else{
                            //錯誤
                            $try_time++;
                            setcookie("try_time",$try_time,time()+1800,"/");  
                            setcookie('type_wrong',1,time()+1800,'/');
                            header("Location:login.php?wrong=1");      
                        }
                    }
                    
                }
            #註冊檢查
            }else if(isset($_GET['type']) && $_GET['type']=='register'){
                $link=mysqli_connect('localhost','root','root123456','group_23',3306);
                mysqli_query($link, 'SET CHARACTER SET utf8');
                mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
                $nth=mysqli_query($link, "SELECT COUNT(*) FROM member_info");
                $nth=mysqli_fetch_row($nth)[0];
                $id = sprintf("00%d", $nth + 1);
                $birthday = (isset($_POST['birthday']) && trim($_POST['birthday']) !== '') ? "'{$_POST['birthday']}'" : "NULL";
                $mail = (isset($_POST['mail']) && trim($_POST['mail']) !== '') ? "'{$_POST['mail']}'" : "NULL";
                $address = (isset($_POST['address']) && trim($_POST['address']) !== '') ? "'{$_POST['address']}'" : "NULL";
                $sql = "INSERT INTO member_info (id, name, birthday, phone, mail, address, password)
                        VALUES ('$id', '{$_POST['name']}', $birthday, '{$_POST['phone']}', $mail, $address, '{$_POST['pwdR']}')";

                mysqli_query($link, $sql) ;
                $login=1;
                $keep_time=time()+36000;
                setcookie("login",1,$keep_time,"/");
                setcookie("user",$id,$keep_time,"/");
                header("Location:index.php");
                exit(); 
            
            //更改會員資料
            }else if(isset($_GET['type']) && $_GET['type']=='edit'){
                $name=($_POST['membername']==NULL)?"":",name='{$_POST['membername']}'";
                $img=($_POST['img']==NULL)?"":",img=\"{$_POST['img']}\"";
                $bir=($_POST['bir']=='暫無資料')?"":",birthday='{$_POST['bir']}'";
                $phone=($_POST['phone']==NULL)?"":",phone='{$_POST['phone']}'";
                $mail=($_POST['mail']=='暫無資料')?"":",mail='{$_POST['mail']}'";
                $address=($_POST['address']=='暫無資料')?"":",address='{$_POST['address']}'";
                $pwd=($_POST['pwd']==NULL)?"":",password='{$_POST['pwd']}'";
                $note=($_POST['note']=='暫無資料')?"":",note='{$_POST['note']}'";
                $link=mysqli_connect('localhost','root','root123456','group_23',3306);
                mysqli_query($link, 'SET CHARACTER SET utf8');
                mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
                $sql= "UPDATE member_info SET id='{$_POST['id']}'".$name.$img.$bir.$phone.$mail.$address.$pwd.$note. "WHERE id='{$_SESSION['edit'][0]}'";
                mysqli_query($link, $sql) ;
                header("Location:manager.php?edit");
            }else if(isset($_GET['type']) && $_GET['type']=='editcheck'){
                $link=mysqli_connect('localhost','root','root123456','group_23',3306);
                mysqli_query($link, 'SET CHARACTER SET utf8');
                mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
                mysqli_query($link, "UPDATE member_info SET id='{$_SESSION['edit'][1]}' WHERE id='{$_SESSION['edit'][0]}'") ;
                header("Location:manager.php");

            //刪除會員資料
            }else if(isset($_GET['type']) && $_GET['type']=='del'){
                $link=mysqli_connect('localhost','root','root123456','group_23',3306);
                mysqli_query($link, 'SET CHARACTER SET utf8');
                mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
                mysqli_query($link, "DELETE member_info WHERE id='{$_GET['id']}'") ;
                header("Location:manager.php");
            }else if(isset($_GET['type']) && $_GET['type']=='address'){
                if($_POST['class']=='city'){
                    
                }
            }else if(isset($_GET['type']) && $_GET['type']=='order'){
                //訂單運送資訊確認
                $_SESSION['order']= ['cost'=>$_GET['order'],'bname'=>$_POST['bname'],'bphone'=>$_POST['bphone'],'deliver'=>$_POST['deliver'],'homedeliver'=>(isset($_POST['homedeliver'])?$_POST['homedeliver']:""),'payment'=>$_POST['payment'],'note'=>(isset($_POST['note'])?$_POST['note']:""),'rname'=>$_POST['rname'],'rphone'=>$_POST['rphone']];
                header("Location:pay_check.php");
            }else if(isset($_GET['type']) && $_GET['type']=='ordercheck'){
                //訂單確認
                $link=mysqli_connect('localhost','root','root123456','group_23',3306);
                mysqli_query($link, 'SET CHARACTER SET utf8');
                mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
                $items='';
                foreach(array_keys($_SESSION['cart']) as $x){
                    if(count($_SESSION['cart'][$x])>1 || array_keys($_SESSION['cart'][$x])[0]!=0){
                        foreach(array_keys($_SESSION['cart'][$x]) as $y){
                            echo $x;
                            $items.=($items=="")?:",";
                            $items.=$x . '"' . $y . '_' . $_SESSION['cart'][$x][$y]['num'];
                        }
                    }else{
                        $items.=($items=="")?:",";
                        $items.=$x.'_'.$_SESSION['cart'][$x][0]['num'];
                    }
                }
                $id=$_SESSION['order']['bname'].date('YmdHi');
                $class=isset($_SESSION['order']['class'])?implode(',',$_SESSION['order']['class']):"NULL";
                $date=date('Y-m-d');
                $cold=(isset($_SESSION['cartcold']) && $_SESSION['cartcold']>0)?1:0;
                $homedeliver=(isset($_SESSION['order']['homedeliver']) && $_SESSION['order']['homedeliver']!="")?$_SESSION['order']['homedeliver']:"NULL";
                $coupon=(isset($_SESSION['order']['coupon']) && $_SESSION['order']['coupon']!="")?$_SESSION['order']['coupon']:"NULL";
                $note=(isset($_SESSION['order']['note']) && $_SESSION['order']['note']!="")?$_SESSION['order']['note']:"NULL";
                mysqli_query($link, "INSERT INTO purchase_order(id,state,item,class,cost,date,buyer,cold_item,deliver_way,homedeliver_address,coupon,receiver,receiver_phone,note) VALUES($id,'訂單待查核','$items','$class',{$_SESSION['order']['cost']},'$date','{$_SESSION['order']['bname']}',$cold,'{$_SESSION['order']['deliver']}','$homedeliver','$coupon','{$_SESSION['order']['rname']}','{$_SESSION['order']['rphone']}','$note')") ;
                $_SESSION['cart']=[];
                header("Location:pay_cart.php?finish");
            }else if(isset($_GET['type']) && $_GET['type']=='progress'){
                $link=mysqli_connect('localhost','root','root123456','group_23',3306);
                mysqli_query($link, 'SET CHARACTER SET utf8');
                mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
                switch($_GET["state"]){
                    case 0:
                        $state='待出貨';
                        break;
                    case 1:
                        $state='待收貨';
                        break;
                    case 2:
                        $state= '訂單已完成';
                        break;
                    case 3:
                        $state= '訂單不成立';
                        break;
                }
                $sql="UPDATE purchase_order SET state='$state' WHERE id='{$_GET['id']}'";
                echo $sql;
                // mysqli_query($link, $sql) ;
            }
        ?>  

    </body>
</html>