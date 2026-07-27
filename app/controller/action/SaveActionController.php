<?php
    namespace Controller\Action;
    
    use Http\Cookie;
    use Http\Session;
    use Model\Member;
    require_once BASE_PATH.'/app/middleware/auth.php';
    

    Class SaveActionController{
        private Member $member;
        public function __construct(Member $member){
            $this->member= $member;
        }
        public function push($param){
            if(empty($param['savedItem']) || !ctype_digit($param['savedItem'])){
                header('Content-Type: application/json');
                echo json_encode(['status'=>false]);
                exit;
            }
            $savedItems= Cookie::get('savedItems')??[];
            $savedNew= json_decode($param['savedItem']);
            $savedItems[]= $savedNew;
            $this->syncSave(array_unique($savedItems));
            header('Content-Type: application/json');
            echo json_encode(['status'=>true]);
        }
        public function remove($param){
            if(empty($param['savedItem']) || !ctype_digit($param['savedItem'])){
                header('Content-Type: application/json');
                echo json_encode(['status'=>false]);
                exit;
            }
            $savedItems= Cookie::get('savedItems')??[];
            $savedNew= json_decode($param['savedItem']);
            $index= array_search($savedNew,$savedItems);
            if($index!==false){
                array_splice($savedItems,$index,1);
                // print_r($savedItems);
                $this->syncSave($savedItems);
                header('Content-Type: application/json');
                echo json_encode(['status'=>true]);
            }else{
                echo json_encode(['status'=>false]);                
            }
        }
        public function syncSave($savedItems){
            $timeout= Session::get('timeout');
            Cookie::set('savedItems',$savedItems, $timeout, path:'/', httponly:true);
            if(Session::get('status')===true && Session::get('role')==='member'){
                $this->member->updateInfoById(Session::get('user_id'),['saved_item'=>json_encode($savedItems)]);
                extendAuth('member');
            }else if(Session::get('status')===false || Session::get('status')===null){
                extendAuth('visitor',$savedItems);
            }
        }
    }
?>