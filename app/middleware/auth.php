<?php
    use Src\Controller\Auth;
    if(Auth::checkAuth()){
        require_once BASE_PATH.'/view/layout.php';
    }else{
        switch($page){
            default:
            require_once BASE_PATH.'/view/auth.php';
        }
    }
?>