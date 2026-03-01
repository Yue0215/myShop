<?php
    namespace Src\Model;
    use Src\Core\Util;
    use Src\Core\Database;
    class Product{
        private $dblink;
        private $column= ['id','name','class','deliver','origin','manufacturer','description','created_time','updated_time'];
        public function __construct(Database $db){
            $this->dblink= $db;
        }
        //取得商品組資訊
        public function getAll($col=[],$sort='',$stb=true,$limit=0){            
            $sql= '';
            if(count($col)>0){
                $col= implode(',',array_filter($col, fn($c)=>in_array($c,$this->column) ));
                
                $sql= "SELECT $col FROM product_main";
            }else{
                $sql= 'SELECT * FROM product_main';
            }
            $param= [];
            if(!empty($sort) && in_array($sort,$this->column)){
                $sql.= " ORDER BY $sort";
                if(!$stb){
                    $sql.= ' DESC';
                }
            }
            if(!empty($limit)){
                $sql.= ' LIMIT 0,?';
                $param[]= $limit;
            }
            
            try{
                return $this->dblink->select($sql, str_repeat('s',count($param)) ,$param);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }

        public function getItemsByIds($col=[],$id){
            $sql= '';
            $placeholder= implode(',',array_fill(0,count($id),'?'));
            if(count($col)>0){
                $col= implode(',',array_filter($col, fn($c)=>in_array($c,$this->column) ));
                $sql= "SELECT $col FROM product_main WHERE id IN ($placeholder)";
            }else{
                $sql= "SELECT * FROM product_main WHERE id IN ($placeholder)";
            }
            try{
                return $this->dblink->select($sql, str_repeat('s',count($id)) ,$id);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }

        public function getItemsByName($col=[],$name,$limit=false,$sort='',$stb=true){
            $sql= '';
            if(count($col)>0){
                $col= implode(',',array_filter($col, fn($c)=>in_array($c,$this->column) ));
                $sql= "SELECT $col FROM product_main WHERE name LIKE %?%";
            }else{
                $sql= 'SELECT * FROM product_main WHERE name LIKE %?%';
            }
            $param[]= $name;
            if(!empty($sort) && in_array($sort,$this->column)){
                $sql.= " ORDER BY $sort";
            }
            if(!$stb){
                $sql.= ' DESC';
            }
            if(!empty($limit)){
                $sql.= ' LIMIT 0,?';
                $param[]= $limit;
            }
            try{
                return $this->dblink->select($sql, str_repeat('s',count($param)) ,$param);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
            
        }

        public function getItemsByClass($col=[],$class=[],$sort='',$stb=true,$limit=false){
            $sql= '';
            $placeholder= implode(',',array_fill(0,count($class),'?'));
            if(count($col)>0){
                $col= implode(',',array_filter($col, fn($c)=>in_array($c,$this->column) ));
                $sql= "SELECT $col FROM product_main WHERE class IN ($placeholder)";
            }else{
                $sql= "SELECT * FROM product_main WHERE class IN ($placeholder)";
            }
            $class= '';
            $classSet= ['烘焙用粉', '烘焙用糖', '乳製品', '巧克力', '其他烘焙原料', '食品添加劑','烘焙工具','烘焙模具','包裝材料'];
            if(count($class)>0){
                $class= implode(',', array_filter($class, fn($c)=>in_array($c,$classSet) ) );
            }else{
                $class= '全部商品';
            }
            $param[]= $class;
            if(!empty($sort) && in_array($sort,$this->column)){
                $sql.= " ORDER BY $sort";
            }
            if(!$stb){
                $sql.= ' DESC';
            }
            if(!empty($limit)){
                $sql.= ' LIMIT 0,?';
                $param[]= $limit;
            }
            try{
                return $this->dblink->select($sql, str_repeat('s',count($param)),$param);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
            
        }
        //取得商品照資訊
        public function getImgByPids($col=[],$pids,$getOne=false){
            $column= ['id','product_id','product_option_id','path','sort_order','created_time','updated_time'];
            $sql= '';
            $placeholder= implode(',',array_fill(0,count($pids),'?'));
            if(count($col)>0){
                $col= implode(',',array_filter($col, fn($c)=>in_array($c,$column) ));
                $sql= ($getOne)? 
                "SELECT $col FROM product_img WHERE product_id IN ($placeholder) AND sort_order=0 ORDER BY sort_order"
                : "SELECT $col FROM product_img WHERE product_id IN ($placeholder) ORDER BY id,sort_order" ;
            }else{
                $sql= ($getOne)? 
                "SELECT * FROM product_img WHERE product_id IN ($placeholder) AND sort_order=0 ORDER BY sort_order"
                : "SELECT * FROM product_img WHERE product_id IN ($placeholder) ORDER BY id,sort_order" ;
            }            
            try{
                return $this->dblink->select($sql, str_repeat('s',count($pids)),$pids);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }
        //取得商品選項資訊
        public function getOptByIds($col=[],$ids,$showOnPage=false){
            $column= ['id','product_id','option_name','state','size','ingredient','price','stock','launch_time','remove_time','created_time','updated_time'];
            $sql= '';
            $placeholder= implode(',',array_fill(0,count($ids),'?'));
            if(count($col)>0){
                $col= implode(',',array_filter($col, fn($c)=>in_array($c,$column) ));
                $sql= ($showOnPage)? 
                "SELECT $col FROM product_option WHERE id IN ($placeholder) AND state IN ('上架中','缺貨下架')"
                : "SELECT $col FROM product_option WHERE id IN ($placeholder)";
            }else{
                $sql= ($showOnPage)? 
                "SELECT * FROM product_option WHERE id IN ($placeholder) AND state IN ('上架中','缺貨下架')"
                : "SELECT * FROM product_option WHERE id IN ($placeholder)";
            }
            try{
                return $this->dblink->select($sql, str_repeat('s',count($ids)),$ids);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }

        public function getOptByPids($col=[],$pids,$showOnPage=false){
            $column= ['id','product_id','option_name','state','size','ingredient','price','stock','launch_time','remove_time','created_time','updated_time'];
            $sql= '';
            $placeholder= implode(',',array_fill(0,count($pids),'?'));
            if(count($col)>0){
                $col= implode(',',array_filter($col, fn($c)=>in_array($c,$column) ));
                $sql= ($showOnPage)? 
                "SELECT $col FROM product_option WHERE product_id IN ($placeholder) AND state IN ('上架中','缺貨下架')"
                : "SELECT $col FROM product_option WHERE product_id IN ($placeholder)";
            }else{
                $sql= ($showOnPage)? 
                "SELECT * FROM product_option WHERE product_id IN ($placeholder) AND state IN ('上架中','缺貨下架')"
                : "SELECT * FROM product_option WHERE product_id IN ($placeholder)";
            }
            try{
                return $this->dblink->select($sql, str_repeat('s',count($pids)),$pids);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }
    }
?>