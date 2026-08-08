<?php
    namespace Repository;

    use Support\Util;
    use Core\Database;
    use Fukuball\Jieba\Jieba;
    use Fukuball\Jieba\Finalseg;
    use Models\Product;
    use Models\ProductCard;
    use Models\ProductOption;
    require_once BASE_PATH.'/app/models/ProductEnum.php';

    class ProductRepository{
        private $dblink;
        public function __construct(Database $db){
            $this->dblink= $db;
        }
        private function transToProduct($mainData,$mainImgs,$optData,$optImgs){
            $productOption= $this->transToProductOption($optData,$optImgs);
            
            $data=[
                'id'=>(int)$mainData['id'],
                'name'=>$mainData['name'],
                'searchWords'=>$mainData['search_words']??'',
                'status'=>\Models\Status::from($mainData['status']),
                'category'=>\Models\Category::from($mainData['class']),
                'shippingType'=>\Models\ShippingType::from($mainData['shipping_type']),
                'origin'=>$mainData['origin']??'',
                'manufacturer'=>$mainData['manufacturer']??'',
                'description'=>$mainData['description']??'',
                'imgs'=>$mainImgs??[],
                'productOption'=>$productOption
            ];
            $product= new Product($data);
            return $product;
        }
        private function transToProductCards($productData,$optData,$optImgs){
            $productCards= [];
            foreach($productData as $p){
                $priceArray= array_column(array_values($optData[$p['id']]),'price');
                $productOption= $this->transToProductOption($optData[$p['id']],$optImgs);
                $data=[
                    'id'=> (int)$p['id'],
                    'name'=> $p['name'],
                    'status'=> \Models\Status::from($p['status']),
                    'priceRange'=> array_unique([min($priceArray),max($priceArray)]),
                    'imgs'=> $p['imgs']??[],
                    'productOption'=> $productOption
                ];
                $productCards[]= new ProductCard($data);
            }
            return $productCards;
        }
        private function transToProductOption($optData,$optImgs){
            $productOption= [];
            foreach($optData as $o){
                $data=[
                    'id'=>(int)$o['id'],
                    'name'=>$o['option_name'],
                    'status'=>\Models\Status::from($o['status']),
                    'size'=>$o['size']??'',
                    'ingredient'=>$o['ingredient']??'',
                    'price'=>(int)$o['price'],
                    'stock'=>(int)$o['stock'],
                    'launchTime'=>new \DateTime($o['launch_time']),
                    'imgs'=>$optImgs[$o['id']]??[]
                ];
                $productOption[]= new ProductOption($data);
            }
            return $productOption;
        }

        public function getById($id){
            $sql= 'SELECT * FROM product_main WHERE id=?';
            $mainData= $this->dblink->selectOne($sql,'i',$id);

            $sql= 'SELECT path,sort_order FROM product_img WHERE product_id=?';
            $mainImgs= $this->dblink->selectPlural($sql,'i',$id);

            $sql= 'SELECT * FROM product_option WHERE product_id=?';
            $optData= $this->dblink->selectPlural($sql,'i',$id);
            $opt= array_column($optData,'id');

            $placeholder= implode(',',array_fill(0,count($opt),'?'));
            $sql= "SELECT product_option_id,path,sort_order FROM product_option_img WHERE product_option_id in ($placeholder)";
            $optImgs= [];
            foreach($this->dblink->selectPlural($sql,str_repeat('i',count($opt)),$opt) as $imgs){
                $optImgs[$imgs['product_option_id']][]= ['path'=>$imgs['path'],'order'=>$imgs['sort_order']];
            }
            return $this->transToProduct($mainData,$mainImgs,$optData,$optImgs);
        }

        private function groupProductRows($data){
            $productData=[];
            foreach($data as $d){
                $img= (isset($d['path'])?['path'=>$d['path'],'sort_order'=>$d['sort_order']]:[]);
                if(isset($productData[$d['id']])){
                    $productData[$d['id']]['imgs'][]= $img;
                }else{
                    $productData[$d['id']]= array_merge($d,['imgs'=> [$img]]);
                }
            }
            return $productData;
        }

        private function groupProductOptionRows($data){
            $optData= [];
            $optImgs= [];
            foreach($data as $d){
                $option= array_filter($d,fn($k)=>($k!='path'&&$k!='sort_order'),ARRAY_FILTER_USE_KEY);
                if(isset($optData[$d['product_id']]) && !isset($optData[$d['product_id']][$d['id']])){
                    $optData[$d['product_id']][$d['id']]= $option;
                }else{
                    $optData[$d['product_id']]= [$d['id']=>$option];
                }
                if(isset($d['path'])){
                    $img= ['path'=>$d['path'],'order'=>$d['sort_order']];
                    if(isset($optImgs[$d['id']])){
                        $optImgs[$d['id']][]= $img; 
                    }else{
                        $optImgs[$d['id']]= [ $img ];
                    }
                }
            }
            return [$optData,$optImgs];

        }

        
        public function getListByKeyword($keyword,$limit=12){
            return $this->getListByConditions(['keyword'=>$keyword,'limit'=>$limit,'status'=>'上架中']);
        }
        
        public function getListByCategory($category,$limit=12){
            return $this->getListByConditions(['category'=>$category,'limit'=>$limit,'status'=>'上架中']);
        }

        public function getListByShippingType($shippingType,$limit=12){
            return $this->getListByConditions(['shippingType'=>$shippingType,'limit'=>$limit,'status'=>'上架中']);            
        }

        public function getListByNewest($limit=12){
            return $this->getListByConditions(['sort'=>'time','limit'=>$limit,'status'=>'上架中']);            
        }

        public function getListByPrice($limit=12,$asc=false){
            $sort= ($asc?'priceLth':'priceHtl');
            return $this->getListByConditions(['sort'=>$sort,'limit'=>$limit,'status'=>'上架中']);            
        }
        
        private function buildProductCondition($condition){
            $whereCond= [];
            $whereSql= '';
            $type= '';
            $param= [];
            $limit= ['sql'=>'LIMIT 0,?','param'=>20];
            foreach(['status','category'] as $c){
                if(isset($condition[$c])){
                    $whereCond[]= "$c=?";
                    $type.= 's';
                    $param[]= $condition[$c];
                }
            }
            if(isset($condition['shippingType'])){
                $whereCond[]= 'shipping_type=?';
                $type.= 's';
                $param[]= $condition['shippingType'];
            } 
            if(isset($condition['keyword'])){
                if(mb_strlen($condition['keyword'],'UTF-8')<3){
                    $whereCond[]= 'search_words LIKE ?';
                    $param[]= "%{$condition['keyword']}%";
                }else{
                    $whereCond[]= 'MATCH(search_words) AGAINST(?)';
                    $param[]= implode(' ',Jieba::cutForSearch($condition['keyword']));
                }
                $type.= 's';
                
            }
            if(isset($condition['limit'])){
                $limit['param']= $condition['limit'];
            }
            if(!empty($whereCond)) $whereSql= 'WHERE '.implode(' AND ',$whereCond);
            return ['whereSql'=>$whereSql, 'type'=>$type, 'param'=>$param, 'limit'=>$limit];
        }
        
        private function filterFirstByOption($condition){
            $productIds= [];
            $where= '';
            $type= '';
            $param= [];
            if(isset($condition['priceRange']) && count($condition['priceRange'])==2){
                $where= 'WHERE price>? AND price<?';
                $type.='ii';
                $param= [min($condition['priceRange']),max($condition['priceRange'])];
            }
            $column= '';
            $order= '';
            if(isset($condition['sort'])){
                switch($condition['sort']){
                    case 'time':
                        $column= 'MAX(launch_time)';
                        $order= 'ORDER BY MAX(launch_time) DESC';
                        break;
                    case 'priceLth':
                        $column= 'MIN(price)';
                        $order= 'ORDER BY MIN(price)';
                        break;
                    case 'priceHtl':
                        $column= 'MAX(price)';
                        $order= 'ORDER BY MAX(price) DESC';
                        break;
                    default:
                }
            }
            $sql= "SELECT product_id".(!empty($column)?",$column":'')." FROM product_option $where GROUP BY product_id $order";
            $productIds= array_column($this->dblink->selectPlural($sql,$type,$param),'product_id');
            return $productIds;
        }

        // 狀態, *價格區間, 類別, 運送方式, 關鍵字, *排序(上架時間、價格從高到低、價格從低到高), 數量限制
        public function getListByConditions($condition){
            $query= $this->buildProductCondition($condition);
            $result= [];
            
            if(isset($condition['priceRange']) || isset($condition['sort'])){
                $productIds= $this->filterFirstByOption($condition);
                if(empty($productIds)) return [];
                $placeholder= implode(',',array_fill(0,count($productIds),'?'));
                $where= (!empty($query['whereSql'])? "{$query['whereSql']} AND" :'WHERE'). " id IN ($placeholder)";
                $type= $query['type'].str_repeat('i',count($productIds)*3).'i';
                $param= array_merge($query['param'],$productIds,$productIds,[$query['limit']['param']],$productIds);
                               
                $sql= "SELECT pm.id,pm.name,pm.status,pi.path,pi.sort_order FROM 
                (SELECT id,name,status FROM product_main $where ORDER BY FIELD(id,$placeholder) {$query['limit']['sql']}) AS pm 
                LEFT JOIN product_img as pi ON pm.id=pi.product_id ORDER BY FIELD(pm.id,$placeholder)";
                $result= $this->dblink->selectPlural($sql,$type,$param);
            
            }else{
                $type= $query['type'].'i';
                $param= array_merge($query['param'],[$query['limit']['param']]);
                $sql= "SELECT pm.id,pm.name,pm.status,pi.path,pi.sort_order FROM 
                (SELECT id,name,status FROM product_main {$query['whereSql']} {$query['limit']['sql']}) AS pm 
                LEFT JOIN product_img as pi ON pm.id=pi.product_id";
                $result= $this->dblink->selectPlural($sql,$type,$param);
            }
            if(!empty($result)){
                // 整理商品查詢結果
                $productData= $this->groupProductRows($result);
                $productIds= array_keys($productData);
                $placeholder= implode(',',array_fill(0,count($productIds),'?'));

                // 依商品查詢結果查詢規格並整理
                $sql= "SELECT po.id,po.product_id,po.option_name,po.status,po.size,po.ingredient,po.price,po.stock,po.launch_time,poi.path,poi.sort_order FROM product_option AS po 
                    LEFT JOIN product_option_img AS poi ON po.id=poi.product_option_id WHERE product_id IN ($placeholder) ORDER BY FIELD(po.product_id,$placeholder)";
                $result= $this->dblink->selectPlural($sql,str_repeat('i',count($productIds)*2),array_merge($productIds,$productIds));
                [$optData,$optImgs]= $this->groupProductOptionRows($result);

                // 整理成ProductCard格式回傳
                return $this->transToProductCards($productData,$optData,$optImgs);
            }
           return [];
        }
        public function save($id=null,$product){
            return $success;
        }
        public function deleteById($id){
            return $success;
        }

    }
?>