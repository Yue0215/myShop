<?php
    namespace Model;

    use Support\Util;
    use Core\Database;
    use Fukuball\Jieba\Jieba;
    use Fukuball\Jieba\Finalseg;
    Jieba::init();
    Finalseg::init();
    
    class Product{
        private $dblink;
        private $column= ['id','name','class','deliver','origin','manufacturer','description','created_time','updated_time','po.launch_time'];
        public function __construct(Database $db){
            $this->dblink= $db;
        }

//         SELECT pm.id,pm.name,pm.search_words,pm.class,pm.deliver,pm.origin,pm.manufacturer,pm.description,po.id AS option_id,po.option_name,po.status,po.size,po.ingredient,po.price,po.stock,po.launch_time,pi.path,pi.sort_order
// FROM product_main AS pm
// JOIN product_option AS po ON po.product_id=pm.id 
// JOIN product_img AS pi ON pi.product_option_id=po.id

//取得商品組資訊
        public function getAll($col=[],$sort='',$stb=true,$limit=0){            
            $sql= '';
            $param= [];
            $col= array_filter($col, fn($c)=>in_array($c,$this->column) );
            $col= array_map(fn($c)=>"pm.$c",$col);
            if(count($col)>0){
                $col= implode(',',$col);
                $sql= "SELECT $col,po.id AS option_id,po.option_name,po.status,po.size,po.ingredient,po.price,po.stock,po.launch_time,pi.path,pi.sort_order FROM product_main AS pm 
                JOIN product_option AS po ON po.product_id=pm.id 
                JOIN product_option_img AS pi ON pi.product_option_id=po.id";
            }else{
                $sql= 'SELECT pm.*,po.id AS option_id,po.option_name,po.status,po.size,po.ingredient,po.price,po.stock,po.launch_time,pi.path,pi.sort_order FROM product_main AS pm
                JOIN product_option AS po ON po.product_id=pm.id 
                JOIN product_option_img AS pi ON pi.product_option_id=po.id';
            }
            if(!empty($limit)){
                $sql.= ' WHERE pm.id IN (
                        SELECT id
                        FROM (
                            SELECT id
                            FROM product_main
                            ORDER BY id DESC
                            LIMIT ?
                        ) t
                    )';
                $param[]= $limit;
            }
            
            if(!empty($sort) && in_array($sort,$this->column)){
                $sql.= " ORDER BY $sort";
                if(!$stb){
                    $sql.= ' DESC';
                }
            }else{
                $sql.= " ORDER BY id";
            }
            
            
            try{
                return $this->dblink->select($sql, str_repeat('s',count($param)) ,$param);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }


        //取得商品組資訊
        public function getAllo($col=[],$sort='',$stb=true,$limit=0){            
            $sql= '';
            $param= [];
            $col= array_filter($col, fn($c)=>in_array($c,$this->column) );
            if(count($col)>0){
                $col= implode(',',$col);
                $sql= "SELECT $col FROM product_main";
            }else{
                $sql= 'SELECT * FROM product_main';
            }
            if(!empty($sort) && in_array($sort,$this->column)){
                $sql.= " ORDER BY $sort";
                if(!$stb){
                    $sql.= ' DESC';
                }
            }else{
                $sql.= " ORDER BY id";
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

        public function getItemsByIds($col=[],$ids){
            $sql= '';
            $param= [];
            $placeholder= implode(',',array_fill(0,count($ids),'?'));
            $col= array_filter($col, fn($c)=>in_array($c,$this->column) );
            if(count($col)>0){
                $col= implode(',',$col);
                $sql= "SELECT $col FROM product_main WHERE id IN ($placeholder)";
            }else{
                $sql= "SELECT * FROM product_main WHERE id IN ($placeholder)";
            }
            $param= $ids;
            $sql.= " ORDER BY FIELD(id, $placeholder)";
            $param= array_merge($param,$ids);
            try{
                return $this->dblink->selectPlural($sql, str_repeat('s',count($param)) ,$param);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }

        public function getItemsByName($col=[],$name,$sort='',$stb=true,$limit=false){
            $sql= '';
            $param= [];
            $col= array_filter($col, fn($c)=>in_array($c,$this->column) );
            if(count($col)>0){
                $col= implode(',',$col);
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

        public function getItemsByNameSearch($col=[],$name,$sort='',$stb=true,$offset=false,$limit=false){
            $sql= '';
            $param= [];
            $col= array_filter($col, fn($c)=>in_array($c,$this->column) );
            if(mb_strlen($name,'UTF-8')<3){
                if(count($col)>0){
                    $col= implode(',',$col);
                    $sql= "SELECT $col FROM product_main WHERE search_words LIKE ?";
                }else{
                    $sql= 'SELECT * FROM product_main WHERE search_words LIKE ?';
                }
                $param[]= "%$name%";
            }else{
                $searchWords= implode(' ',Jieba::cutForSearch($name));
                if(count($col)>0){
                    $col= implode(',',$col);
                    $sql= "SELECT $col FROM product_main WHERE MATCH(search_words) AGAINST(?)";
                }else{
                    $sql= 'SELECT * FROM product_main WHERE MATCH(search_words) AGAINST(?)';
                }
                $param[]= $searchWords;
            }
            if(!empty($sort) && in_array($sort,$this->column)){
                $sql.= " ORDER BY $sort";
            }
            if(!$stb){
                $sql.= ' DESC';
            }
            if(!empty($limit)){
                if(!empty($offset)){
                    $sql.= ' LIMIT ?,?';
                    $param[]= $offset;
                    $param[]= $limit;
                }else{
                    $sql.= ' LIMIT 0,?';
                    $param[]= $limit;
                }
            }
            // echo "sql= $sql<br>param= ";
            // print_r($param);
            try{
                return $this->dblink->select($sql, str_repeat('s',count($param)) ,$param);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
            
        }

        public function getItemsByClass($col=[],$class=[],$sort='',$stb=true,$offset=false,$limit=false){
            $sql= '';
            $param= [];
            $col= array_filter($col, fn($c)=>in_array($c,$this->column) );
            if(in_array('全部商品',$class)){
                if(count($col)>0){
                    $col= implode(',',$col);
                    $sql= "SELECT $col FROM product_main";
                }else{
                    $sql= "SELECT * FROM product_main";
                }
            }else{
                $class= array_filter($class, fn($c)=>in_array($c,ITEM_CLASS)); 
                if(count($class)<1) return [];
                $placeholder= implode(',',array_fill(0,count($class),'?'));
                if(count($col)>0){
                    $col= implode(',',$col);
                    $sql= "SELECT $col FROM product_main WHERE class IN ($placeholder)";
                }else{
                    $sql= "SELECT * FROM product_main WHERE class IN ($placeholder)";
                }
                $param= array_merge($param,$class);
            }
            if(!empty($sort) && in_array($sort,$this->column)){
                $sql.= " ORDER BY $sort";
            }
            if(!$stb){
                $sql.= ' DESC';
            }
            if(!empty($limit)){
                if(!empty($offset)){
                    $sql.= ' LIMIT ?,?';
                    $param[]= $offset;
                    $param[]= $limit;
                }else{
                    $sql.= ' LIMIT 0,?';
                    $param[]= $limit;
                }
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
            $column= ['id','product_id','path','sort_order','created_time','updated_time'];
            $col= array_filter($col, fn($c)=>in_array($c,$column) );
            $sql= '';
            $placeholder= implode(',',array_fill(0,count($pids),'?'));
            if(count($col)>0){
                $col= implode(',',$col);
                $sql= ($getOne)? 
                "SELECT $col FROM product_img WHERE product_id IN ($placeholder) AND sort_order=0 ORDER BY sort_order"
                : "SELECT $col FROM product_img WHERE product_id IN ($placeholder) ORDER BY id,sort_order" ;
            }else{
                $sql= ($getOne)? 
                "SELECT * FROM product_img WHERE product_id IN ($placeholder) AND sort_order=0 ORDER BY sort_order"
                : "SELECT * FROM product_img WHERE product_id IN ($placeholder) ORDER BY id,sort_order" ;
            }            
            try{
                return $this->dblink->selectPlural($sql, str_repeat('s',count($pids)),$pids);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }
        //取得商品選項資訊
        public function getOptByIds($col=[],$ids,$showOnPage=false){
            $column= ['id','product_id','option_name','status','size','ingredient','price','stock','launch_time','remove_time','created_time','updated_time'];
            $col= array_filter($col, fn($c)=>in_array($c,$column) );
            $sql= '';
            $placeholder= implode(',',array_fill(0,count($ids),'?'));
            if(count($col)>0){
                $col= implode(',',$col);
                $sql= ($showOnPage)? 
                "SELECT $col FROM product_option WHERE id IN ($placeholder) AND status IN ('上架中','缺貨下架')"
                : "SELECT $col FROM product_option WHERE id IN ($placeholder)";
            }else{
                $sql= ($showOnPage)? 
                "SELECT * FROM product_option WHERE id IN ($placeholder) AND status IN ('上架中','缺貨下架')"
                : "SELECT * FROM product_option WHERE id IN ($placeholder)";
            }
            try{
                return $this->dblink->select($sql, str_repeat('s',count($ids)),$ids);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }

        public function getOptByPids($col=[],$pids,$distinct=false,$group='',$sort='',$stb=true,$showOnPage=false,$limit=false){
            $column= ['id','product_id','option_name','status','size','ingredient','price','stock','launch_time','remove_time','created_time','updated_time'];
            $col= array_filter($col, fn($c)=>in_array($c,$column) );
            $sql= '';
            $placeholder= implode(',',array_fill(0,count($pids),'?'));
            if(count($col)>0){
                $col= implode(',',$col);
                $d= (($distinct)?' DISTINCT':'');
                $sql= ($showOnPage)? 
                "SELECT$d $col FROM product_option WHERE product_id IN ($placeholder) AND status IN ('上架中','缺貨下架')"
                : "SELECT$d $col FROM product_option WHERE product_id IN ($placeholder)";
            }else{
                $d= (($distinct)?' DISTINCT':'');
                $sql= ($showOnPage)? 
                "SELECT$d * FROM product_option WHERE product_id IN ($placeholder) AND status IN ('上架中','缺貨下架')"
                : "SELECT$d * FROM product_option WHERE product_id IN ($placeholder)";
            }
            $param= $pids;
            if(!empty($group) && in_array($group,$column)){
                $sql.= " GROUP BY $group";
            }
            if(!empty($sort) && (in_array($sort,$column))){
                $sql.= " ORDER BY $sort";
            }else if (preg_match('/^(MAX|MIN)\((\w+)\)$/', $sort, $match)) {
                $sql.= ((in_array($match[2], $column))?" ORDER BY $sort":'');
            }
            if(!$stb){
                $sql.= ' DESC';
            }
            if(!empty($limit)){
                $sql.= ' LIMIT 0,?';
                $param[]= $limit;
            }
            try{
                return $this->dblink->selectPlural($sql, str_repeat('s',count($param)),$param);
            }catch(Exception $e){
                Util::record('database',$e->getMessage());
                return [];
            }
        }
    }
?>