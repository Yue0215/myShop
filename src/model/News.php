<?php
    namespace Src\Model;
    use Src\Core\Util;
    use Src\Core\Database;
    class News{
        private $dblink;
        public function __construct(Database $db){
            $this->dblink= $db;
        }
        public function getNewsById($id){
            $sql= 'SELECT * FROM news WHERE id=?';
            try{
                return $this->dblink->select($sql,'s',[$id]);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }
        public function getNewsByState($state){
            $placeholder= implode(',',array_fill(0,count($state),'?'));
            $sql= "SELECT * FROM news WHERE state IN ($placeholder) ORDER BY updated_time";
            try{
                return $this->dblink->select($sql, str_repeat('s',count($state)),$state);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }
    }
?>