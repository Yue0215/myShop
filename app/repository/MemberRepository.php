<?php
    namespace Repository;

    use Support\Util;
    use Core\Database;
    use Models\Member;
    use Models\MemberSimplified;
    use Models\MemberStatus;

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
                    'status'=> \Models\MemberStatus::from($m['status']),
                    'statusChangeReason'=> $m['status_change_reason'],
                    'img'=> $m['img_path'],
                    'phone'=> $m['phone'],
                    'mail'=> $m['mail'],
                    'isMailVerify'=> $m['mail_verify']??false,
                    'birthday'=> (empty($m['birthday'])?null:new \DateTime($m['birthday'])),
                    'savedItems'=> json_decode($m['saved_item']??'[]',true),
                    'cart'=> json_decode($m['cart_item']??'[]',true),
                    'pickInfo'=> $m['pick_info'], //待處理
                    'managerNote'=> $m['manager_note'],
                    'createdTime'=> new \DateTime($m['created_time'])
                ];
                $member= new Member($data);
                $members[$id]= $member;
            }
            return $members;
        }
        private function transToSimplifiedMembers($memberData){
            if(empty($memberData)) return [];
            $simplifiedMembers= [];
            foreach($memberData as $m){
                $id= (int)$m['id'];
                $data=[
                    'id'=> $id,
                    'account'=> $m['account'],
                    'status'=> MemberStatus::from($m['status']),
                    'img'=> $m['img_path'],
                ];
                $member= new MemberSimplified($data);
                $simplifiedMembers[$id]= $member;
            }
            return $simplifiedMembers;
        }

        public function getById($id){
            $sql= 'SELECT id,account,password,status,status_change_reason,img_path,phone,mail,mail_verify,birthday,saved_item,cart_item,pick_info,manager_note,created_time FROM member WHERE id=?';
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
            if(empty($data)) return [];
            $info= [];
            $columns= ['account'=>'account','password'=>'password','status'=>'status','statusChangeReason'=>'status_change_reason','img'=>'img_path','phone'=>'phone','mail'=>'mail','mail_verify'=>'mailVerify','birthday'=>'birthday','savedItems'=>'saved_item','cart'=>'cart_item','pickInfo'=>'pick_info','managerNote'=>'manager_note'];
            foreach($columns as $name=>$column){
                if(isset($data[$name])){
                    $info[$column]= $data[$name]?:null;       
                }
            }
            return $info;
        }
        // private function buildMemberInfo($conditions){
        //     if(empty($conditions)) return ['whereSql'=>'', 'type'=>'', 'params'=>[], 'limit'=>['sql'=>'','params'=>[]]];
        //     $whereCond= [];
        //     $whereSql= '';
        //     $type= '';
        //     $params= [];
        //     $limit= [];
        //     if(isset($conditions['category'])){
        //         if(str_contains($conditions['category'],',')){
        //             $categories= explode(',',$conditions['category']); 
        //             $num= count($categories);
        //             $whereCond[]= 'category IN ('. implode(',',array_fill(0,$num,'?')) .')';
        //             $type.= str_repeat('s',$num);
        //             $params= array_merge($params,$categories);
        //         }else{
        //             $whereCond[]= 'category=?';
        //             $type.= 's';
        //             $params[]= $conditions['category'];
        //         }
        //     }else if(isset($conditions['relevant'])){
        //         $search_words= $this->dblink->selectOne('SELECT search_words FROM product_main WHERE id=?','i',(int)$conditions['relevant'])['search_words'];
        //         $whereCond[]= 'MATCH(search_words) AGAINST(?)';
        //         $params[]= $search_words;

        //         $whereCond[]= 'id!=?';
        //         $params[]= (int)$conditions['relevant'];
        //         $type.= 'si';
        //     }else if(isset($conditions['searchWords'])){
        //         if(mb_strlen($conditions['searchWords'],'UTF-8')<3){
        //             $whereCond[]= 'search_words LIKE ?';
        //             $params[]= "%{$conditions['searchWords']}%";
        //         }else{
        //             $whereCond[]= 'MATCH(search_words) AGAINST(?)';
        //             $params[]= implode(' ',JiebaService::cutForSearch($conditions['searchWords']));
        //         }
        //         $type.= 's';
        //     }

        //     if(isset($conditions['status'])){
        //         $whereCond[]= 'status=?';
        //         $type.= 's';
        //         $params[]= $conditions['status'];
        //     } 
             
        //     if(isset($conditions['shippingType'])){
        //         $whereCond[]= 'shipping_type=?';
        //         $type.= 's';
        //         $params[]= $conditions['shippingType'];
        //     } 
            
        //     if(isset($conditions['limit'])){
        //         if(is_array($conditions['limit'])){
        //             $limit= ['sql'=>'LIMIT ?,?','params'=>$conditions['limit']];
        //         }else{
        //             $limit= ['sql'=>'LIMIT 0,?','params'=>[$conditions['limit']]];
        //         }
        //     }else{
        //         $limit= ['sql'=>'LIMIT 0,?','params'=>[PRODUCTS_NUMBER_PER_OVERVIEW_PAGE]];
        //     }

        //     if(!empty($whereCond)) $whereSql= 'WHERE '.implode(' AND ',$whereCond);
        //     return ['whereSql'=>$whereSql, 'type'=>$type, 'params'=>$params, 'limit'=>$limit];
        // }

        public function getManagerViewListByConditions($conditions){
            $info= $this->buildMemberInfo($conditions);
            $whereSql= (!empty($info)? 'WHERE '.implode('=?,',array_keys($info)).'=?':'');
            $sortSql= 'ORDER BY '.($conditions['sort']??'created_time');

            // $sql= "SELECT id,account,status,status_change_reason,img_path,phone,mail,mail_verify,birthday,saved_item,cart_item,pick_info,created_time FROM member $whereSql $sortSql";
            $sql= "SELECT id,account,img_path,status FROM member $whereSql $sortSql";
            $result= $this->dblink->selectPlural($sql, str_repeat('s',count($info)), array_values($info));
            // $newsList= $this->transToMembers($result);
            // return $newsList;
            return $this->transToSimplifiedMembers($result);
        }
        public function save($id,$product){
            return $success;
        }
        public function deleteById($id){
            return $success;
        }

    }
?>