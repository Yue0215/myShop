<?php
    namespace Src\Core;
    class Util{
        //字串處理
        public static function e($str){
            return nl2br(htmlspecialchars($str, ENT_QUOTES, 'UTF-8'));
        }
    
        public static function record($location,$content){
            $file= BASE_PATH."/error_log/$location.txt";
            date_default_timezone_set('Asis/Taipei');
            $time= date('Y-m-d H:i:s A',time());
            file_put_contents($file,$time.PHP_EOL.$content.PHP_EOL,FILE_APPEND);
        }

    }
?>