<?php
    namespace Src\Http;
    class Session{
        public static function get($name){
            if(!empty($name) && isset($_SESSION[$name])){
                return $_SESSION[$name];
            }else{
                return null;
            }
        }
        public static function set($name,$value){
            $_SESSION[$name]= $value;
        }
        public static function clear(){
            session_unset();
            session_destroy();
        }
    }
?>