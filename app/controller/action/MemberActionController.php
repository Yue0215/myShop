<?php
    namespace Controller\Action;
    
    // use Core\Database;
    // use Http\Cookie;
    // use Http\Session;
    use Service\AuthProcessing;
    use Repository\MemberRepository;
    use Repository\ProductRepository;
    // use Model\Member;
    // use Model\Product;

    class MemberActionController{
        private AuthProcessing $ap;
        private MemberRepository $mr;
        private ProductRepository $pr;
        public function __construct(AuthProcessing $ap,MemberRepository $mr, ProductRepository $pr){
            $this->ap= $ap;
            $this->mr= $mr;
            $this->pr= $pr;
        }
        public function changePassword($param){
            // $member= $this->member->getInfoByName(['id','password'],$param['member'])[0];
            // $check= password_verify($param['oldPwd'],$member['password']);
            // if(!$check){
            //     echo json_encode(['status'=>false,'type'=>'wrongPwd']);
            // }else{
            //     $update= $this->member->updateInfoById($member['id'],['password'=>password_hash($param['newPwd'],PASSWORD_BCRYPT)]);
            //     echo json_encode(['status'=>($update?true:false)]);
            // }
            if(empty($this->ap->getId())) return;
            $member= $this->mr->getById($this->ap->getId());
            if(password_verify($param['oldPassword'],$member->get('password'))){

                $update= $this->mr->updateInfoById($this->ap->getId(),['password'=>password_hash($param['newPassword'],PASSWORD_BCRYPT)]);
                echo json_encode(['status'=>($update?true:false)]);
            }else{
                echo json_encode(['status'=>false,'type'=>'wrongPwd']);
            }

            

            
        }
        public function editInfo($param){
            // $member= $this->member->getInfoByName(['id','password'],$param['member'])[0];
            // $this->member->updateInfoById($param['memberId'],[])
            // $check= password_verify($param['oldPwd'],$member['password']);
            // if(!$check){
            //     echo json_encode(['status'=>false,'type'=>'wrongPwd']);
            // }else{
            if(empty($this->ap->getId())) return;
            $update= $this->mr->updateInfoById($this->ap->getId(),['account'=>$param['account'],'birthday'=>$param['birthday'],'phone'=>$param['phone'],'mail'=>$param['mail']]);
            echo json_encode(['status'=>($update?true:false)]);
            // }
        }
        public function removeSavedItem($param){
            
        }

    }
?>