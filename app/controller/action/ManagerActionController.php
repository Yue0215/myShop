<?php
    namespace Controller\Action;
    
    use Support\Util;

    use Core\Database;
    use Http\Cookie;
    use Http\Session;
    use Repository\MemberRepository;
    use Repository\ProductRepository;
    use Repository\NewsRepository;
    require_once BASE_PATH.'/app/models/NewsEnum.php';

    class ManagerActionController{
        private MemberRepository $mr;
        private ProductRepository $pr;
        private NewsRepository $nr;

        public function __construct(MemberRepository $mr,ProductRepository $pr,NewsRepository $nr){
            $this->mr= $mr;
            $this->pr= $pr;
            $this->nr= $nr;
        }
        private function managerCheck($pwd){
            if($pwd===MANAGER_PASSWORD){
                return true;
            }else if($pwd!==MANAGER_PASSWORD){
                return json_encode(['status'=>false,'type'=>'wrongPwd']);
            }
        }
        public function fillInfo($param){
            $type= $param['contentType'];
            if(!is_numeric($param['id']??'')) exit;
            $id= (int)$param['id'];
            switch($type){
                case 'member':
                    $member= $this->mr->getById($id);
                    require_once BASE_PATH.'/resource/view/component/systemManagement/memberCardContent.php';
                    break;
                case 'product':
                    $product= $this->pr->getById($id);
                    require_once BASE_PATH.'/resource/view/component/systemManagement/productCardContent.php';
                    break;
                case 'news':
                    $news= $this->nr->getById($id);
                    require_once BASE_PATH.'/resource/view/component/systemManagement/NewsCardContent.php';
                    break;
            }
        }
        // public function fillMemberInfo($param){
        //     $id= (int)$param['member'];
        //     $member= $this->mr->getById($id);
        //     // if(!empty($data)) extract($data,EXTR_SKIP);
        //     require_once BASE_PATH.'/resource/view/component/systemManagement/memberCardContent.php';
        // }
        // public function fillProductInfo($param){
        //     $id= (int)$param['product'];
        //     $product= $this->pr->getById($id);
        //     // if(!empty($data)) extract($data,EXTR_SKIP);
        //     require_once BASE_PATH.'/resource/view/component/systemManagement/productCardContent.php';
        // }
        //更改會員備註
        public function editNote($param){
            if(!is_numeric($param['member']??'')){
                echo json_encode(['status'=>false]);
                exit;
            } 
            $result= $this->mr->updateInfoById((int)$param['member'],['managerNote'=>$param['note']]);
            echo json_encode(['status'=>$result]);
        }
        public function manageMemberAccount($param){
            $action= $param['action'];
            $check= $this->managerCheck($param['password']);
            if($check===true){
                if(!is_numeric($param['member']??'')){
                    echo json_encode(['status'=>false]);
                    exit;
                }
                $member= (int)$param['member'];
                switch($action){
                    case 'deleteMember':
                        //清空收藏、購物車紀錄
                        $result= $this->mr->updateInfoById($member,['status'=>'已註銷','statusChangeReason'=>$param['statusChangeReason'],'savedItems'=>null,'cart'=>null]);
                        break;
                    case 'suspendMember':
                        $result= $this->mr->updateInfoById($member,['status'=>'已停權','statusChangeReason'=>$param['statusChangeReason']]);
                        break;
                    case 'activateMember':
                        $result= $this->mr->updateInfoById($member,['status'=>'使用中','statusChangeReason'=>'']);
                        break;
                    case 'resetMemberPassword':
                        $result= $this->mr->updateInfoById($member,['password'=>password_hash($param['newMemberPassword'],PASSWORD_BCRYPT)]);
                        break;
                }
                echo json_encode(['status'=>$result]);
            }else{
                echo $check;
            }

        }
        public function editOption($param){ echo json_encode(['status'=>false]); }

        private function buildConditions(){
            $conditions= [];
            if(!empty($_FILES['img']) && $_FILES['img']['error']!==UPLOAD_ERR_NO_FILE){
                //檢查: 檔案是否存在、是否傳送成功
                if(!isset($_FILES['img']) || $_FILES['img']['error']!==UPLOAD_ERR_OK){
                    return ['status'=>false,'type'=>'圖片上傳失敗'];
                }
                //檢查: 是否為合法檔案
                $allowedFileType= ['image/jpeg','image/png'];
                $finfo= new \finfo(FILEINFO_MIME_TYPE);
                $mimeType= $finfo->file($_FILES['img']['tmp_name']);
                if(!in_array($mimeType,$allowedFileType)){
                    return ['status'=>false,'type'=>'上傳非法檔案'];
                }
                //副檔名
                $extension= pathinfo($_FILES['img']['name'],PATHINFO_EXTENSION);
                //產生隨機檔名(避免重複)
                $fileName= bin2hex(random_bytes(16)).'.'.$extension;
                if(!move_uploaded_file($_FILES['img']['tmp_name'],SAVE_NEWS_IMG_PATH.$fileName)){
                    return ['status'=>false,'type'=>'圖片保存失敗'];
                }
                // echo '上傳成功!';

                $conditions['img']= $fileName;
            }
            foreach(['title','status','hashtag','content'] as $n){
                if(isset($_POST[$n])) $conditions[$n]= $_POST[$n];
            }
            $conditions= $this->checkNewsStatusChange($conditions);
            return ['status'=>true,'conditions'=>$conditions];
        }
        //更改公告內容
        public function editNews(){
            $buildResult= $this->buildConditions();
            if($buildResult['status']){
                if(!is_numeric($_POST['id']??'')){
                    echo json_encode(['status'=>false]);
                    exit;
                }
                $processResult= $this->nr->updateById($buildResult['conditions'],(int)$_POST['id']);
                echo json_encode(['status'=>$result]);
            }else{
                echo json_encode($buildResult);
            }          
        }

        private function checkNewsStatusChange($conditions){
            $status= \Models\NewsStatus::from($conditions['status'])->name;
            //若狀態改為下架需新增下架時間、改為上架需新增上架時間
            if(empty($_POST['removedTime']) && empty($_POST['launchedTime'])) return;
            if(empty($_POST['removedTime']) && ($status!=='HOME_AND_NEWS_PAGE' && $status!=='NEWS_PAGE')){
                $conditions['removedTime']= 'CURRENT_TIMESTAMP';
                $conditions['updatedTime']= 'CURRENT_TIMESTAMP';
            }else if(empty($_POST['launchedTime']) && ($status==='HOME_AND_NEWS_PAGE' || $status==='NEWS_PAGE')){
                $conditions['launchedTime']= 'CURRENT_TIMESTAMP';
                $conditions['updatedTime']= 'CURRENT_TIMESTAMP';
            }
            return $conditions;
        } 

        public function addNews(){
            $buildResult= $this->buildConditions();
            if($buildResult['status']){
                $processResult= $this->nr->create($buildResult['conditions']);
                echo json_encode(['status'=>$processResult]);
            }else{
                echo json_encode($buildResult);
            }    
        } 

        public function deleteNews(){
            $check= $this->managerCheck($_POST['password']);
            if($check===true){
                if(!is_numeric($_POST['id']??'')){
                    echo json_encode(['status'=>false]);
                    exit;
                }
                $result= $this->nr->deleteById((int)$_POST['news']);
                echo json_encode(['status'=>$result]);
            }else{
                echo $check;
            }
                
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
        // public function addNewOption(){
        //     $allStatus= ['尚未上架','上架中','臨時下架','永久下架'];
        //     require_once BASE_PATH.'/resource/view/component/systemManagement/productOptionsInfo.php';
        // }
    }

?>