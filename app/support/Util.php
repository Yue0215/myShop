<?php
    namespace Support;

    use Repository\CartRepository;
    class Util{
        //字串處理
        public static function escape($str){
            return htmlspecialchars($str??'', ENT_QUOTES, 'UTF-8');
        }
    
        public static function record($fileName,$content){
            $file= BASE_PATH."/storage/system_log/$fileName.txt";
            date_default_timezone_set('Asia/Taipei');
            $time= date('Y-m-d H:i:s A',time());
            file_put_contents($file,$time.PHP_EOL.$content.PHP_EOL,FILE_APPEND);
        }

        public static function view($page,$data=[],$lite_navbar=false){
            $nowCart= CartRepository::getNowCartInfo();
            $cartItemQuantity= array_sum(array_map('count',$nowCart));
            if(!empty($data)) extract($data,EXTR_SKIP);
            ob_start();
            if($lite_navbar){
                require_once BASE_PATH.'/resource/view/component/navbar_lite.php';
            }else{
                require_once BASE_PATH.'/resource/view/component/navbar.php';
            }
            require_once BASE_PATH.'/resource/view/'.$page.'.php';
            require_once BASE_PATH.'/resource/view/component/errorToast.php';
            $content= ob_get_clean();
            require_once BASE_PATH.'/resource/view/layout.php';
        }

        public static function noPage(){
            http_response_code(404);
            self::view('404',lite_navbar:true);
            exit;
        }
    }
?>