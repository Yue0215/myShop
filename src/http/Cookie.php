<?php
    namespace Src\Http;
    class Cookie{
        public static function get($name){
            if(!empty($name) && isset($_COOKIE[$name])){
                return json_decode($_COOKIE[$name],true)??$_COOKIE[$name];
            }else{
                return null;
            }
        }
        public static function set($name,$value,$time,$path='/',$domain='',$httponly=false){
            if(is_array($value) || is_object($value)){
                $value= json_encode($value);
            }
            setcookie($name, $value, $time, path:$path, httponly:$httponly);
        }
    }
?>