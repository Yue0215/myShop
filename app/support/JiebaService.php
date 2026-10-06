<?php
    namespace Support;
    use Fukuball\Jieba\Jieba;
    use Fukuball\Jieba\Finalseg;

    class JiebaService{
        private static bool $isInitialized= false;
        private static function initialize(){
            if(!self::$isInitialized){
                Jieba::init();
                Finalseg::init();
                self::$isInitialized= true;
            }
        }
        public static function cutForSearch($words){
            self::initialize();
            return Jieba::cutForSearch($words);
        }
        
    }
?>