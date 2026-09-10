<?php
    namespace Controller\Action;
    
    use Core\Database;
    use Http\Cookie;
    use Http\Session;
    use Model\Member;
    use Model\Product;

    class MemberActionController{
        private Member $member;
        private Product $product;
        public function __construct(Member $member,Product $product){
            $this->member= $member;
            $this->product= $product;
        }
        public function changePassword($param){
            $member= $this->member->getInfoByName(['id','password'],$param['member'])[0];
            $check= password_verify($param['oldPwd'],$member['password']);
            if(!$check){
                echo json_encode(['status'=>false,'type'=>'wrongPwd']);
            }else{
                $update= $this->member->updateInfoById($member['id'],['password'=>password_hash($param['newPwd'],PASSWORD_BCRYPT)]);
                echo json_encode(['status'=>($update?true:false)]);
            }
        }
        public function removeSavedItem(){
            
        }

    }
?>