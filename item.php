<?php
     session_start();
    //商品收藏
    if(isset($_GET['type']) && $_GET['type'] == 'like') {
        if (!isset($_SESSION['like'])) {
            $_SESSION['like'] = Array();
        }
        $name = $_GET['like'];

        //若商品未在收藏夾內則加入否則刪除
        if (!in_array($name,$_SESSION['like'])){
            array_push($_SESSION['like'],$name);
        }else{
            $key=array_search($name,$_SESSION['like']);
            unset($_SESSION['like'][$key]);
        }
        session_write_close();
        //返回上一頁
        $url = $_SERVER['HTTP_REFERER'];
        header("Location:$url?like");
    }elseif(isset($_GET["type"]) && $_GET["type"]=='edit'){
        //管理者更改商品資訊
        echo print_r($_POST['itemname']);
        $link=mysqli_connect("localhost", "root", "root123456", "group_23",3306);
        mysqli_query($link, 'SET CHARACTER SET utf8');
        mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");

        $itemname=($_POST['itemname']==NULL)?"":",name=\"{$_POST['itemname']}\"";
        $class=($_POST['img']==NULL)?"":",img=\"{$_POST['img']}\"";
        $img=($_POST['img']==NULL)?"":",img=\"".implode(',',$_POST['img'])."\"";
        $options=($_POST['options']==NULL)?"":",options=\"".implode(',',$_POST['options'])."\"";



        $img=($_POST['img']==NULL)?"":",img=\"{$_POST['img']}\"";
        $bir=($_POST['bir']=='暫無資料')?"":",birthday=\"{$_POST['bir']}\"";
        $phone=($_POST['phone']==NULL)?"":",phone=\"{$_POST['phone']}\"";
        $mail=($_POST['mail']=='暫無資料')?"":",mail=\"{$_POST['mail']}\"";
        $address=($_POST['address']=='暫無資料')?"":",address=\"{$_POST['address']}\"";
        $pwd=($_POST['pwd']==NULL)?"":",password=\"{$_POST['pwd']}\"";
        $note=($_POST['note']=='暫無資料')?"":",note=\"{$_POST['note']}\"";
        //$id=($_POST['id']=='暫無資料')?"NULL":"bir=\"{$_POST['bir']}\"";
        $sql="UPDATE member_info SET id='{$_POST['id']}'".$img.$name.$bir.$phone.$mail.$address.$pwd.$note." WHERE id='{$_POST['id']}'";
        mysqli_query($link, $sql) ;
        header("Location:manager.php");
        
    }elseif(isset($_GET["type"]) && $_GET["type"]=='cart'){
        //商品加入購物車
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [$_GET['cart']=>[$_GET['opt']??0=>['price'=>$_GET['price'],'num'=>$_GET['num']]]];
            print_r($_SESSION['cart']);
        }else{
            $item = $_GET['cart'];

            //選項、價格、數量(若商品未在購物車內則加入否則合併數量)
            //商品有多種選項 
            if(isset($_GET['opt'])){
                $opt=$_GET['opt'];
                //商品已在購物車內
                if (isset($_SESSION['cart'][$item])){
                    //已存在相同選項
                    if(in_array($opt,array_keys($_SESSION['cart'][$item]))){
                        $_SESSION['cart'][$item][$opt]['num']=(int)$_SESSION['cart'][$item]['opt']['num']+(int)$_GET['num'];
                    }else{
                        //否
                        $_SESSION['cart'][$item][$opt]=['price'=>$_GET['price'],'num'=>$_GET['num']];
                    }
                }else{
                    $_SESSION['cart'][$item][$opt]=['price'=>$_GET['price'],'num'=>$_GET['num']];
                }
            }else{
                if (isset($_SESSION['cart'][$item])){
                    $_SESSION['cart'][$item][0]['num']=$_SESSION['cart'][$item][0]['num']+(int)$_GET['num'];
                }else{
                    $_SESSION['cart'][$item]=[0=>['price'=>$_GET['price'],'num'=>$_GET['num']]];
                }
            }
            print_r( $_SESSION['cart'][$name]);
        }
        if(isset($_GET['cold'])){
            if(isset($_SESSION['cartcold'])){
                $_SESSION['cartcold']+=1;
            }else{
                $_SESSION['cartcold']=1;
            }
        };
        session_write_close();
        $url = $_SERVER['HTTP_REFERER'];
        header("Location:$url?cart");
        
        
    }elseif(isset($_GET["type"]) && $_GET["type"]=='cartremove'){
        //商品移出購物車
        $item=$_GET['remove'];
        if(isset($_GET['opt'])){
            unset($_SESSION['cart'][$item][$_GET['opt']]);
        }else{
            unset($_SESSION['cart'][$item]);
        }
        session_write_close();
        $url = $_SERVER['HTTP_REFERER'];
        header("Location:$url");
    }
?>