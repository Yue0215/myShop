<?php
    session_set_cookie_params([
        // 'lifetime' => 43200, //12小時後過期
        'lifetime' => 120,
        'path'     => '/',
        'httponly' => true,
    ]);
    session_start();
    
    $limit= 120; //登入資料保存時間限制

    //帳號資訊檢查
    function login($account,$pwd){
        //管理者帳號
        $root_account="root";
        $root_password="root123456";

        if($account==$root_account && $pwd==$root_password){
            return ["success"=>true, "role"=>"manager"];
        }else{
            $link= new mysqli('localhost','root','','shop_info',3306);
            $stmt= $link->prepare("SELECT id,password FROM member WHERE name=?");
            $stmt->bind_param("s",$account);
            if($stmt->execute()){
                $result= $stmt->get_result();
                if($result->num_rows!=1)return ["success"=>false];
                while($item= $result->fetch_assoc()){
                    if(password_verify($pwd,$item["password"])){
                        return ["success"=>true, "role"=>"member", "user_id"=>$item["id"]];
                    }else{
                        return ["success"=>false];
                    }
                }
            }else{
                return ["success"=>false];
            }
        }
    }

    $type= (isset($_GET["type"]) && !empty($_GET["type"]))?$_GET["type"]:"check";
    if($type=="login"){
        // echo "SESSION: {$_SESSION["state"]}, {$_SESSION["role"]}, {$_SESSION["timeout"]}  now:".time();
        if(isset($_SESSION["state"]) && !empty($_SESSION["state"]) && $_SESSION["state"]==true){
            echo "already login";
            return;
        }else if((!isset($_POST["account"]) || empty($_POST["account"])) || (!isset($_POST["password"]) || empty($_POST["password"]))){
            echo "miss info";
            return;
        }
        $l= login($_POST["account"],$_POST["password"]);

        if($l["success"]){
            session_regenerate_id(true);
            if($l["role"]=='manager'){
                $_SESSION["state"]= true;
                $_SESSION["role"]= "manager";
                $_SESSION["user_id"]= 0;
                $_SESSION["timeout"]= time()+$limit;
            }else{
                $_SESSION["state"]= true;
                $_SESSION["role"]= "member";
                $_SESSION["user_id"]= $l["user_id"];
                $_SESSION["timeout"]= time()+$limit;
            }
            echo "success! Hello, {$_SESSION["role"]} {$_SESSION["user_id"]}";
            echo "<br>timeout: {$_SESSION["timeout"]}";
        }else{
            echo "fail";
        }
    }else if($type=="logout"){
        $sp= session_get_cookie_params();
        setcookie(session_name(),'',time()-60,$sp["path"],$sp["domain"],$sp["secure"],$sp["httponly"]);
        session_unset();
        session_destroy();
    }else if($type=="check"){
        if(isset($_SESSION["state"]) && !empty($_SESSION["state"]) && $_SESSION["state"]==true){
            if($_SESSION["timeout"]<=time()){
                echo "time:".time()."<br>";
                echo "timeout";
                $sp= session_get_cookie_params();
                setcookie(session_name(),'',time()-60,$sp["path"],$sp["domain"],$sp["secure"],$sp["httponly"]);
                session_unset();
                session_destroy();
            }else{
                echo "already login";
            }
        }else{
            echo "not logged in"; 
        }
    }
?>  