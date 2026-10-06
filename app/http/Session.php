<?php
    namespace Http;

    use Support\Util;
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
        //關閉Session寫入權限+釋放Session檔案鎖(仍可讀)
        public static function close(){
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }
            
        }
    }
?>