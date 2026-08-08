<?php
    namespace Model;
    
    use Support\Util;
    use Core\Database;
    class Member{
        private $dblink;
        private $column= ['id','account','password','status','suspend_reason','img_path','phone','mail','mail_verify','birthday','address','saved_item','cart_item','cart_price','pick_info'];
        public function __construct(Database $db){
            $this->dblink= $db;
        }
        //取得所有會員資訊
        public function getAllMembersInfo($info=[]){
            $sql= '';
            if(count($info)>0){
                $info= implode(',',array_filter($info,fn($i)=> in_array($i,$this->column) ));
                $sql= "SELECT $info FROM member)";
            }else{
                $sql= 'SELECT * FROM member';
            }
            try{
                return $this->dblink->select($sql);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }
        //取得會員資訊
        public function getInfoByIds($info=[],$ids){
            $sql= '';
            if(count($info)>0){
                $info= implode(',',array_filter($info,fn($i)=> in_array($i,$this->column) ));
                $sql= "SELECT $info FROM member WHERE id IN (?)";
            }else{
                $sql= 'SELECT * FROM member WHERE id IN (?)';
            }
            try{
                return $this->dblink->select($sql, str_repeat('s',count($ids)) ,$ids);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }
        public function getInfoByName($info=[],$account){
            $sql= '';
            if(count($info)>0){
                $info= implode(',', array_filter($info, fn($i)=> in_array($i,$this->column)) );
                $sql= "SELECT $info FROM member WHERE account=?";
            }else{
                $sql= 'SELECT * FROM member WHERE account=?';
            }
            try{
                return $this->dblink->select($sql,'s',[$account]);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }
        public function create($info){
            array_fill_keys($info, fn($i)=>in_array($i,$this->column));
            $time= date('Y-m-d H:i:s',time());
            $info= array_merge($info,['created_time'=>$time, 'updated_time'=>$time]);
            $col= implode(', ',array_keys($info));
            $placeholder= implode(',', array_fill(0,count($info),'?'));
            $sql= "INSERT INTO member($col) VALUES ($placeholder)";
            try{
                return $this->dblink->execute($sql, str_repeat('s',count($info)), array_values($info));
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return 0;
            }
        }
        public function updateInfoById($id,$info){
            array_fill_keys($info, fn($i)=>in_array($i,$this->column));
            $info= array_merge($info,['updated_time'=>date('Y-m-d H:i:s',time())]);
            $col= implode('=?, ',array_keys($info));
            $placeholder= implode(',', array_fill(0,count($info),'?'));
            $sql= "UPDATE member SET $col=? WHERE id=?";
            try{
                $info['id']= $id;
                return $this->dblink->execute($sql, str_repeat('s',count($info)), array_values($info));
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return 0;
            }
        }
        public function deleteInfoById($id){
            $sql= "DELETE FROM member WHERE id=?";
            // echo $sql;
            try{
                return $this->dblink->execute($sql, 's', [$id]);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return 0;
            }
        }
    }
?>