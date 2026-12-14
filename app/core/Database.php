<?php
    namespace Core;
    class Database {
        private $link;
        public function __construct(){
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $this->link= new \mysqli('localhost','root','','shop_info',3306);
            $this->link->set_charset('utf8mb4');
        }
        public function selectOne($sql,$paramType=null,$param=null){
            $stmt= $this->link->prepare($sql);
            if(!empty($paramType) && !empty($param)){
                if(is_array($param)){
                    $stmt->bind_param($paramType,...$param);
                }else{
                    $stmt->bind_param($paramType,$param);
                }
            }
            $stmt->execute();
            $result= $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            return (empty($result)?[]:$result[0]);
        }
        public function selectPlural($sql,$paramType=null,$param=null){
            // echo htmlspecialchars($sql)."<br>";
            $stmt= $this->link->prepare($sql);
            // echo "param:<br>";
            // var_dump($param);
            if(!empty($paramType) && !empty($param)){
                if(is_array($param)){
                    $stmt->bind_param($paramType,...$param);
                    // print_r($param);
                    // echo "<br>";
                }else{
                    $stmt->bind_param($paramType,$param);
                    // echo htmlspecialchars($param)."<br>";
                }
            }
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        public function execute($sql,$paramType,$param){
            // $_SESSION['sql']= $sql;
            // $_SESSION['param']= $param;
            
            $stmt= $this->link->prepare($sql);
            if(!empty($paramType) && !empty($param)){
                if(is_array($param)){
                    $stmt->bind_param($paramType,...$param);
                }else{
                    $stmt->bind_param($paramType,$param);
                }
            }
            // if($paramType && $param) $stmt->bind_param($paramType,...$param);
            $result= $stmt->execute();
            if(str_contains($sql,'UPDATE')){
                return $result; 
            }else{
                return $stmt->affected_rows===1;
            }
        }
    }
?>