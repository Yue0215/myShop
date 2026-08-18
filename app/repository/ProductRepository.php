<?php
    namespace Repository;

    use Support\Util;
    use Core\Database;
    use Support\JiebaService;
    use Models\Product;
    use Models\ProductCard;
    use Models\ProductOption;
    require_once BASE_PATH.'/app/models/ProductEnum.php';

    class ProductRepository{
        private $dblink;
        public function __construct(Database $db){
            $this->dblink= $db;
        }
        private function transToProducts($productData,$optData,$optImgs){
            $products= [];
            foreach($productData as $p){
                $productId= (int)$p['id'];
                $productOptions= $this->transToProductOption($optData[$productId],$optImgs);
                $categories= [];
                foreach(explode(',',$p['category']) as $c){
                    $categories[]= \Models\Category::from($c);
                }
                $data=[
                    'id'=>$productId,
                    'name'=>$p['name'],
                    'searchWords'=>$p['search_words']??'',
                    'status'=>\Models\Status::from($p['status']),
                    'categories'=>$categories,
                    'shippingType'=>\Models\ShippingType::from($p['shipping_type']),
                    'origin'=>$p['origin']??'',
                    'manufacturer'=>$p['manufacturer']??'',
                    'description'=>$p['description']??'',
                    'imgs'=>array_filter($p['imgs'])??[],
                    'productOptions'=>$productOptions
                ];
                $product= new Product($data);
                $products[$productId]= $product;
            }
            return $products;
        }
        private function transToProductCards($productData,$optData,$optImgs){
            $productCards= [];
            foreach($productData as $p){
                $priceArray= array_column(array_values($optData[$p['id']]),'price');
                $productOptions= $this->transToProductOption($optData[$p['id']],$optImgs);
                $data=[
                    'id'=> (int)$p['id'],
                    'name'=> $p['name'],
                    'status'=> \Models\Status::from($p['status']),
                    'priceRange'=> array_unique([min($priceArray),max($priceArray)]),
                    'imgs'=> (!empty($p['imgs'])? array_filter($p['imgs']):[]),
                    'productOptions'=> $productOptions
                ];
                $productCards[]= new ProductCard($data);
            }
            return $productCards;
        }
        private function transToProductOption($optData,$optImgs){
            $productOptions= [];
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
                    'imgs'=>(!empty($optImgs[$o['id']])?array_filter($optImgs[$o['id']]):[])
                ];
                $productOptions[]= new ProductOption($data);
            }
            return $productOptions;
        }

        private function groupProductRows($data){
            $productData=[];
            foreach($data as $d){
                $img= (isset($d['path'])?$d['path']:'');
                if(isset($productData[$d['id']])){
                    $productData[$d['id']]['imgs'][]= $img;
                }else{
                    $productData[$d['id']]= array_merge($d,['imgs'=> [$img]]);
                }
            }
            return $productData;
        }

        // [ product_id=>[ option_id=>[] ] ]
        private function groupProductOptionRows($data){
            $optData= [];
            $optImgs= [];
            foreach($data as $d){
                $option= array_filter($d,fn($k)=>($k!='path'&&$k!='sort_order'),ARRAY_FILTER_USE_KEY);
                if(!isset($optData[$d['product_id']])){
                    $optData[$d['product_id']]= [$d['id']=>$option];
                }else if(!isset($optData[$d['product_id']][$d['id']])){
                    $optData[$d['product_id']][$d['id']]= $option;
                }
                if(isset($d['path'])){
                    if(isset($optImgs[$d['id']])){
                        $optImgs[$d['id']][]= $d['path']; 
                    }else{
                        $optImgs[$d['id']]= [ $d['path'] ];
                    }
                }
            }
            return [$optData,$optImgs];
        }

        public function getById($id){
            return $this->getByIds([$id])[$id]??null;
        }

        public function getByIds($ids){
            $productNum= count($ids);
            $placeholder= implode(',',array_fill(0,$productNum,'?'));
            $sql= "SELECT pm.id,pm.name,pm.search_words,pm.status,pm.category,pm.shipping_type,pm.origin,pm.manufacturer,pm.description,pi.path,pi.sort_order FROM product_main AS pm 
            LEFT JOIN product_img as pi ON pm.id=pi.product_id WHERE pm.id IN ($placeholder) ORDER BY FIELD(pm.id,$placeholder),pi.sort_order";
            $result= $this->dblink->selectPlural($sql,str_repeat('i',$productNum*2),array_merge($ids,$ids));
            
            if(empty($result)) return [];
            $productDatas= $this->groupProductRows($result);

            $sql= "SELECT po.id,po.product_id,po.option_name,po.status,po.size,po.ingredient,po.price,po.stock,po.launch_time,poi.path,poi.sort_order FROM product_option AS po 
            LEFT JOIN product_option_img AS poi ON po.id=poi.product_option_id WHERE po.product_id IN ($placeholder) ORDER BY FIELD(po.product_id,$placeholder),poi.sort_order";
            $result= $this->dblink->selectPlural($sql,str_repeat('i',$productNum*2),array_merge($ids,$ids));
            [$optData,$optImgs]= $this->groupProductOptionRows($result);

            return $this->transToProducts($productDatas,$optData,$optImgs);
        }

        public function getListByKeyword($keyword,$limit=PRODUCTS_NUMBER_PER_OVERVIEW_PAGE){
            return $this->getListByConditions(['keyword'=>$keyword,'limit'=>$limit,'status'=>'上架中']);
        }
        
        public function getListByCategory($category,$limit=PRODUCTS_NUMBER_PER_OVERVIEW_PAGE){
            return $this->getListByConditions(['category'=>$category,'limit'=>$limit,'status'=>'上架中']);
        }

        public function getListByShippingType($shippingType,$limit=PRODUCTS_NUMBER_PER_OVERVIEW_PAGE){
            return $this->getListByConditions(['shippingType'=>$shippingType,'limit'=>$limit,'status'=>'上架中']);            
        }

        public function getListByNewest($limit=PRODUCTS_NUMBER_PER_OVERVIEW_PAGE){
            return $this->getListByConditions(['sort'=>'timeNto','limit'=>$limit,'status'=>'上架中']);            
        }

        public function getListByPrice($limit=PRODUCTS_NUMBER_PER_OVERVIEW_PAGE,$asc=false){
            $sort= ($asc?'priceLth':'priceHtl');
            return $this->getListByConditions(['sort'=>$sort,'limit'=>$limit,'status'=>'上架中']);            
        }

        public function getListByRelevant($id,$limit=PRODUCTS_NUMBER_PER_OVERVIEW_PAGE){
            $sql= "SELECT category FROM product_main WHERE id=?";
            $category= $this->dblink->selectOne($sql,'i',$id)['category'];
            return $this->getListByConditions(['category'=>$category,'explode'=>$id,'limit'=>$limit,'status'=>'上架中']);
        }

        private function buildProductCondition($conditions){
            $whereCond= [];
            $whereSql= '';
            $type= '';
            $param= [];
            // $limit= ['sql'=>'LIMIT 0,?','param'=>20];
            if(isset($conditions['status'])){
                $whereCond[]= 'status=?';
                $type.= 's';
                $param[]= $conditions['status'];
            } 
            if(isset($conditions['category'])){
                if(str_contains($conditions['category'],',')){
                    $categories= explode(',',$conditions['category']); 
                    $num= count($categories);
                    $whereCond[]= 'category IN ('. implode(',',array_fill(0,$num,'?')) .')';
                    $type.= str_repeat('s',$num);
                    $param= array_merge($param,$categories);
                }else{
                    $whereCond[]= 'category=?';
                    $type.= 's';
                    $param[]= $conditions['category'];
                }
            } 
            if(isset($conditions['shippingType'])){
                $whereCond[]= 'shipping_type=?';
                $type.= 's';
                $param[]= $conditions['shippingType'];
            } 
            if(isset($conditions['keyword'])){
                if(mb_strlen($conditions['keyword'],'UTF-8')<3){
                    $whereCond[]= 'search_words LIKE ?';
                    $param[]= "%{$conditions['keyword']}%";
                }else{
                    $whereCond[]= 'MATCH(search_words) AGAINST(?)';
                    $param[]= implode(' ',JiebaService::cutForSearch($conditions['keyword']));
                }
                $type.= 's';
            }
            if(isset($conditions['explode'])){
                if(is_array($conditions['explode'])){
                    $num= count($conditions['explode']);
                    $placeholder= implode(',',array_fill(0,$num,'?'));
                    $whereCond[]= "id NOT IN ($placeholder)";
                    $type.= str_repeat('s',$num);
                    $param= array_merge($param,$conditions['explode']);
                }else{
                    $whereCond[]= 'id!=?';
                    $type.= 's';
                    $param[]= $conditions['explode'];
                }
            } 
            if(isset($conditions['limit'])){
                if(is_array($conditions['limit'])){
                    $limit= ['sql'=>'LIMIT ?,?','param'=>$conditions['limit']];
                }else{
                    $limit= ['sql'=>'LIMIT 0,?','param'=>[$conditions['limit']]];
                }
            }else{
                $limit= ['sql'=>'LIMIT 0,?','param'=>[PRODUCTS_NUMBER_PER_OVERVIEW_PAGE]];
            }

            if(!empty($whereCond)) $whereSql= 'WHERE '.implode(' AND ',$whereCond);
            return ['whereSql'=>$whereSql, 'type'=>$type, 'param'=>$param, 'limit'=>$limit];
        }
        
        private function filterFirstByOption($conditions){
            $productIds= [];
            $where= '';
            $type= '';
            $param= [];
            if(isset($conditions['priceRange']) && count($conditions['priceRange'])==2){
                $where= 'WHERE price>? AND price<?';
                $type.='ii';
                $param= [min($conditions['priceRange']),max($conditions['priceRange'])];
            }else if(isset($conditions['priceRange']) && count($conditions['priceRange'])==1){
                $where= 'WHERE price>?';
                $type.='i';
                $param= [$conditions['priceRange']];
            }
            $column= '';
            $order= '';
            if(isset($conditions['sort'])){
                switch($conditions['sort']){
                    case 'timeNto':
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
        public function getListByConditions($conditions){
            $query= $this->buildProductCondition($conditions);
            $result= [];
            
            if(isset($conditions['priceRange']) || isset($conditions['sort'])){
                $productIds= $this->filterFirstByOption($conditions);
                if(empty($productIds)) return [];
                $placeholder= implode(',',array_fill(0,count($productIds),'?'));
                $where= (!empty($query['whereSql'])? "{$query['whereSql']} AND" :'WHERE'). " id IN ($placeholder)";
                $type= $query['type'].str_repeat('i',count($productIds)*3).str_repeat('i',count($query['limit']['param']));
                // $limitParam= (is_array($query['limit']['param'])?$query['limit']['param']:[$query['limit']['param']]);
                $param= array_merge($query['param'],$productIds,$productIds,$query['limit']['param'],$productIds);
                               
                $sql= "SELECT pm.id,pm.name,pm.status,pi.path FROM 
                (SELECT id,name,status FROM product_main $where ORDER BY FIELD(id,$placeholder) {$query['limit']['sql']}) AS pm 
                LEFT JOIN product_img as pi ON pm.id=pi.product_id ORDER BY FIELD(pm.id,$placeholder),pi.sort_order";
                $result= $this->dblink->selectPlural($sql,$type,$param);
            
            }else{
                $type= $query['type'].str_repeat('i',count($query['limit']['param']));
                // $limitParam= (is_array($query['limit']['param'])?$query['limit']['param']:[$query['limit']['param']]);
                $param= array_merge($query['param'],$query['limit']['param']);
                $sql= "SELECT pm.id,pm.name,pm.status,pi.path FROM 
                (SELECT id,name,status FROM product_main {$query['whereSql']} {$query['limit']['sql']}) AS pm 
                LEFT JOIN product_img as pi ON pm.id=pi.product_id ORDER BY pm.id,pi.sort_order";
                $result= $this->dblink->selectPlural($sql,$type,$param);
            }
            if(!empty($result)){
                // 整理商品查詢結果
                $productData= $this->groupProductRows($result);
                $productIds= array_keys($productData);
                $placeholder= implode(',',array_fill(0,count($productIds),'?'));

                // 依商品查詢結果查詢規格並整理
                $sql= "SELECT po.id,po.product_id,po.option_name,po.status,po.size,po.ingredient,po.price,po.stock,po.launch_time,poi.path FROM product_option AS po 
                    LEFT JOIN product_option_img AS poi ON po.id=poi.product_option_id WHERE product_id IN ($placeholder) ORDER BY FIELD(po.product_id,$placeholder),poi.sort_order";
                $result= $this->dblink->selectPlural($sql,str_repeat('i',count($productIds)*2),array_merge($productIds,$productIds));
                [$optData,$optImgs]= $this->groupProductOptionRows($result);

                // 整理成ProductCard格式回傳
                return $this->transToProductCards($productData,$optData,$optImgs);
            }
           return [];
        }
        public function countByConditions($conditions){
            $conditions= array_filter($conditions,fn($k)=>($k!=='sort' && $k!=='limit'),ARRAY_FILTER_USE_KEY);
            $query= $this->buildProductCondition($conditions);
            $result= 0;
            
            if(isset($conditions['priceRange'])){
                $productIds= $this->filterFirstByOption($conditions);
                if(empty($productIds)) return 0;
                $placeholder= implode(',',array_fill(0,count($productIds),'?'));
                $where= (!empty($query['whereSql'])? "{$query['whereSql']} AND" :'WHERE'). " id IN ($placeholder)";
                $type= $query['type'].str_repeat('i',count($productIds));
                $param= array_merge($query['param'],$productIds);
                               
                $sql= "SELECT COUNT(id) AS total FROM product_main $where";
                $result= $this->dblink->selectOne($sql,$type,$param)['total'];
            
            }else{
                $sql= "SELECT COUNT(id) AS total FROM product_main {$query['whereSql']}";
                $result= $this->dblink->selectOne($sql,$query['type'],$query['param'])['total'];
            }
            return $result;
        }
        public function save($id=null,$product){
            return $success;
        }
        public function deleteById($id){
            return $success;
        }

    }
?>