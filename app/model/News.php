<?php
    namespace Model;

    use Support\Util;
    use Core\Database;
    class News{
        private $dblink;
        public function __construct(Database $db){
            $this->dblink= $db;
        }
        public function getNewsById($id){
            $sql= 'SELECT * FROM news WHERE id=?';
            try{
                return $this->dblink->selectOne($sql,'s',[$id]);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }
        public function getNewsByStatus($status){
            $placeholder= implode(',',array_fill(0,count($status),'?'));
            $sql= "SELECT * FROM news WHERE status IN ($placeholder) ORDER BY updated_time";
            try{
                return $this->dblink->selectPlural($sql, str_repeat('s',count($status)),$status);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }
    }
?>