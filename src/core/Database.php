<?php
    namespace Src\Core;
    class Database {
        private $link;
        public function __construct(){
            if(empty($this->link)){
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                $this->link= new \mysqli('localhost','root','','shop_info',3306);
                $this->link->set_charset('utf8mb4');
            }
        }
        public function select($sql,$paramType,$param){
            $stmt= $this->link->prepare($sql);
            if($paramType && $param) $stmt->bind_param($paramType,...$param);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        public function execute($sql,$paramType,$param){
            $_SESSION['sql']= $sql;
            $_SESSION['param']= $param;
            
            $stmt= $this->link->prepare($sql);
            if($paramType && $param) $stmt->bind_param($paramType,...$param);
            $stmt->execute();
            return $stmt->affected_rows;
        }
    }
?>