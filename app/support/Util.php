<?php
    namespace Support;

    class Util{
        //字串處理
        public static function escape($str){
            return nl2br(htmlspecialchars($str, ENT_QUOTES, 'UTF-8'));
        }
    
        public static function record($location,$content){
            $file= BASE_PATH."/error_log/$location.txt";
            date_default_timezone_set('Asis/Taipei');
            $time= date('Y-m-d H:i:s A',time());
            file_put_contents($file,$time.PHP_EOL.$content.PHP_EOL,FILE_APPEND);
        }

        public static function view($page,$data=[],$lite_navbar=false){
            if(!empty($data)) extract($data,EXTR_SKIP);
            ob_start();
            if($lite_navbar){
                require_once BASE_PATH.'/resource/view/component/navbar_lite.php';
            }else{
                require_once BASE_PATH.'/resource/view/component/navbar.php';
            }
            require_once BASE_PATH.'/resource/view/'.$page.'.php';
            $content= ob_get_clean();
            require_once BASE_PATH.'/resource/view/layout.php';
        }
    }
?>