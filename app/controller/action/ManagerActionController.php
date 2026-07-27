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
        public function delMember($param){
            if($param['account']===MANAGER_ACCOUNT && $param['password']===MANAGER_PASSWORD){
                $delete= $this->member->deleteInfoById($param['member']);
                echo json_encode(['status'=>($delete?true:false)]);
            }else if($param['account']!==MANAGER_ACCOUNT && $param['password']!==MANAGER_PASSWORD){
                echo json_encode(['status'=>false,'type'=>'bothWrong']);
            }else if($param['account']!==MANAGER_ACCOUNT){
                echo json_encode(['status'=>false,'type'=>'wrongAccount']);
            }else if($param['password']!==MANAGER_PASSWORD){
                echo json_encode(['status'=>false,'type'=>'wrongPwd']);
            }
        }
    }

?>