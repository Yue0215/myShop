<?php
    namespace Controller\Action;
    
    use Core\Database;
    use Http\Cookie;
    use Http\Session;
    use Repository\MemberRepository;
    use Repository\ProductRepository;

    class ManagerActionController{
        private MemberRepository $mr;
        private ProductRepository $pr;
        public function __construct(MemberRepository $mr,ProductRepository $pr){
            $this->mr= $mr;
            $this->pr= $pr;
        }
        private function managerCheck($pwd){
            if($pwd===MANAGER_PASSWORD){
                return true;
            }else if($pwd!==MANAGER_PASSWORD){
                return json_encode(['status'=>false,'type'=>'wrongPwd']);
            }
        }
        public function fillMemberInfo($param){
            $id= (int)$param['member'];
            $member= $this->mr->getById($id);
            // if(!empty($data)) extract($data,EXTR_SKIP);
            require_once BASE_PATH.'/resource/view/component/managerView/memberCardContent.php';
        }
        public function editNote($param){
            $result= $this->mr->updateInfoById($param['member'],['managerNote'=>$param['note']]);
            echo json_encode(['status'=>($result?true:false)]);
        }
        public function manageMemberAccount($param){
            $action= $param['action'];
            $check= $this->managerCheck($param['password']);
            if($check===true){
                switch($action){
                    case 'deleteMember':
                        // $result= $this->mr->updateInfoById($param['member'],['status'=>'已註銷','statusChangeReason'=>$param['statusChangeReason']]);
                        //清空收藏、購物車紀錄
                        $result= $this->mr->updateInfoById($param['member'],['status'=>'已註銷','statusChangeReason'=>$param['statusChangeReason'],'savedItems'=>null,'cart'=>null]);
                        break;
                    case 'suspendMember':
                        $result= $this->mr->updateInfoById($param['member'],['status'=>'已停權','statusChangeReason'=>$param['statusChangeReason']]);
                        break;
                    case 'activateMember':
                        $result= $this->mr->updateInfoById($param['member'],['status'=>'使用中','statusChangeReason'=>'']);
                        break;
                    case 'resetMemberPassword':
                        $result= $this->mr->updateInfoById($param['member'],['password'=>password_hash($param['newMemberPassword'],PASSWORD_BCRYPT)]);
                        break;
                }
                // $delete= $this->mr->updateInfoById($param['member'],['status'=>'已註銷','statusChangeReason'=>$param['statusChangeReason']]);
                echo json_encode(['status'=>($result?true:false)]);
            }else{
                echo $check;
            }

        }
        public function fillProductInfo($param){
            $id= (int)$param['product'];
            $product= $this->pr->getById($id);
            // if(!empty($data)) extract($data,EXTR_SKIP);
            require_once BASE_PATH.'/resource/view/component/managerView/productCardContent.php';
        }
        // public function manageProductInfo($param){
        //     $action= $param['action'];
        //     $check= $this->managerCheck($param['password']);
        //     if($check===true){
        //         switch($action){
        //             case 'deleteMember':
        //                 // $result= $this->mr->updateInfoById($param['member'],['status'=>'已註銷','statusChangeReason'=>$param['statusChangeReason']]);
        //                 //清空收藏、購物車紀錄
        //                 $result= $this->mr->updateInfoById($param['member'],['status'=>'已註銷','statusChangeReason'=>$param['statusChangeReason'],'savedItems'=>null,'cart'=>null]);
        //                 break;
        //             case 'suspendMember':
        //                 $result= $this->mr->updateInfoById($param['member'],['status'=>'已停權','statusChangeReason'=>$param['statusChangeReason']]);
        //                 break;
        //             case 'activateMember':
        //                 $result= $this->mr->updateInfoById($param['member'],['status'=>'使用中','statusChangeReason'=>'']);
        //                 break;
        //             case 'resetMemberPassword':
        //                 $result= $this->mr->updateInfoById($param['member'],['password'=>password_hash($param['newMemberPassword'],PASSWORD_BCRYPT)]);
        //                 break;
        //         }
        //         // $delete= $this->mr->updateInfoById($param['member'],['status'=>'已註銷','statusChangeReason'=>$param['statusChangeReason']]);
        //         echo json_encode(['status'=>($result?true:false)]);
        //     }else{
        //         echo $check;
        //     }

        // }
        // public function manageProductOptionInfo($param){
        //     $action= $param['action'];
        //     $check= $this->managerCheck($param['password']);
        //     if($check===true){
        //         switch($action){
        //             case 'deleteMember':
        //                 // $result= $this->mr->updateInfoById($param['member'],['status'=>'已註銷','statusChangeReason'=>$param['statusChangeReason']]);
        //                 //清空收藏、購物車紀錄
        //                 $result= $this->mr->updateInfoById($param['member'],['status'=>'已註銷','statusChangeReason'=>$param['statusChangeReason'],'savedItems'=>null,'cart'=>null]);
        //                 break;
        //             case 'suspendMember':
        //                 $result= $this->mr->updateInfoById($param['member'],['status'=>'已停權','statusChangeReason'=>$param['statusChangeReason']]);
        //                 break;
        //             case 'activateMember':
        //                 $result= $this->mr->updateInfoById($param['member'],['status'=>'使用中','statusChangeReason'=>'']);
        //                 break;
        //             case 'resetMemberPassword':
        //                 $result= $this->mr->updateInfoById($param['member'],['password'=>password_hash($param['newMemberPassword'],PASSWORD_BCRYPT)]);
        //                 break;
        //         }
        //         // $delete= $this->mr->updateInfoById($param['member'],['status'=>'已註銷','statusChangeReason'=>$param['statusChangeReason']]);
        //         echo json_encode(['status'=>($result?true:false)]);
        //     }else{
        //         echo $check;
        //     }

        // }
        public function addNewOption(){
            $allStatus= ['尚未上架','上架中','臨時下架','永久下架'];
            require_once BASE_PATH.'/resource/view/component/managerView/productOptionsInfo.php';
        }
    }

?>