<?php
    namespace Repository;

    use Support\Util;
    use Core\Database;
    use Models\Member;
    require_once BASE_PATH.'/app/models/memberStatus.php';

    class MemberRepository{
        private $dblink;
        public function __construct(Database $db){
            $this->dblink= $db;
        }
        private function transToMembers($memberData){
            if(empty($memberData)) return [];
            $members= [];
            foreach($memberData as $m){
                $id= (int)$m['id'];
                $data=[
                    'id'=> $id,
                    'account'=> $m['account'],
                    'password'=> $m['password'],
                    'status'=> \Models\memberStatus::from($m['status']),
                    'statusChangeReason'=> $m['status_change_reason']??'無資料',
                    'img'=> $m['img_path'],
                    'phone'=> $m['phone'],
                    'mail'=> $m['mail']??'',
                    'isMailVerify'=> $m['mail_verify']??false,
                    'birthday'=> (empty($m['birthday'])?null:new \DateTime($m['birthday'])),
                    'savedItems'=> json_decode($m['saved_item']??'[]',true),
                    'cart'=> json_decode($m['cart_item']??'[]',true),
                    'pickInfo'=> $m['pick_info']??'', //待處理
                    'createdTime'=> new \DateTime($m['created_time'])
                ];
                $member= new Member($data);
                $members[$id]= $member;
            }
            return $members;
        }
        
        public function getById($id){
            $sql= 'SELECT id,account,password,status,status_change_reason,img_path,phone,mail,mail_verify,birthday,saved_item,cart_item,pick_info,created_time FROM member WHERE id=?';
            $result= $this->dblink->selectPlural($sql,'i',$id);
            $members= $this->transToMembers($result);
            return $members[$id]??null;
        }

        
        public function updateInfoById($memberId,$data){
            $info= $this->buildMemberInfo($data);
            if(empty($info)) return;
            $columns= implode('=?,',array_keys($info)).'=?';
            $sql= "UPDATE member SET $columns WHERE id=?";
            // echo "sql= $sql";
            return ($this->dblink->execute($sql, str_repeat('s',count($info)).'i', array_merge(array_values($info),[$memberId]))===1)?true:false;

        }
        public function addNewMember($data){
            $info= $this->buildMemberInfo($data);
            if(empty($info)) return;
            $columns= implode(',',array_keys($info));
            $placeholder= implode(',',array_fill(0,count($info),'?'));
            $sql= "INSERT INTO member ($columns) VALUES ($placeholder)";
            return ($this->dblink->execute($sql, str_repeat('s',count($info)).'i', array_merge(array_values($info),[$memberId]))===1)?true:false;
        }

        private function buildMemberInfo($data){
            $info= [];
            $columns= ['account'=>'account','password'=>'password','status'=>'status','statusChangeReason'=>'status_change_reason','img'=>'img_path','phone'=>'phone','mail'=>'mail','mail_verify'=>'mailVerify','birthday'=>'birthday','savedItems'=>'saved_item','cart'=>'cart_item','pickInfo'=>'pick_info'];
            foreach($columns as $name=>$column){
                if(isset($data[$name])){
                    $info[$column]= $data[$name];       
                }
            }
            return $info;
        }


        public function getListByConditions($conditions){
            $info= $this->buildMemberInfo($conditions);
            $whereSql= (!empty($info)? 'WHERE '.implode('=?,',array_keys($info)).'=?':'');
            $sortSql= 'ORDER BY '.($conditions['sort']??'created_time');

            // $sql= "SELECT id,account,status,status_change_reason,img_path,phone,mail,mail_verify,birthday,saved_item,cart_item,pick_info,created_time FROM member $whereSql $sortSql";
            $sql= "SELECT id,account,img_path,status FROM member $whereSql $sortSql";
            $result= $this->dblink->selectPlural($sql, str_repeat('s',count($info)), array_values($info));
            // $newsList= $this->transToMembers($result);
            // return $newsList;
            return $result;
        }
        public function save($id,$product){
            return $success;
        }
        public function deleteById($id){
            return $success;
        }

    }
?>