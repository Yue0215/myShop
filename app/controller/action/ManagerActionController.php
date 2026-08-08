<?php
    namespace Controller\Action;
    
    use Core\Database;
    use Http\Cookie;
    use Http\Session;
    use Model\Member;
    use Model\Product;
    require_once BASE_PATH.'/app/middleware/auth.php';

    class ManagerActionController{
        private Member $member;
        private Product $product;
        public function __construct(Member $member,Product $product){
            $this->member= $member;
            $this->product= $product;
        }
        private function managerCheck($account,$pwd){
            if($account===MANAGER_ACCOUNT && $pwd===MANAGER_PASSWORD){
                return true;
            }else if($account!==MANAGER_ACCOUNT && $pwd!==MANAGER_PASSWORD){
                return json_encode(['status'=>false,'type'=>'bothWrong']);
            }else if($account!==MANAGER_ACCOUNT){
                return json_encode(['status'=>false,'type'=>'wrongAccount']);
            }else if($pwd!==MANAGER_PASSWORD){
                return json_encode(['status'=>false,'type'=>'wrongPwd']);
            }
        }
        public function delMember($param){
            $check= $this->managerCheck($param['account'],$param['password']);
            if($check===true){
                $delete= $this->member->deleteInfoById($param['member']);
                echo json_encode(['status'=>($delete?true:false)]);
            }else{
                echo $check;
            }
        }
        public function suspendMember($param){
            $check= $this->managerCheck($param['account'],$param['password']);
            if($check===true){
                $suspend= $this->member->updateInfoById($param['member'],['status'=>false,'suspend_reason'=>$param['suspendReason']]);
                echo json_encode(['status'=>($suspend?true:false)]);
            }else{
                echo $check;
            }
        }
    }

?>