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
            if(empty($productData)) return [];
            $products= [];
            foreach($productData as $p){
                $productId= (int)$p['id'];
                $productOptions= $this->transToProductOption($optData[$productId],$optImgs);
                
                $categories= [];
                foreach(explode(',',$p['category']) as $c){
                    $categories[]= \Models\Category::from($c);
                }
                $data=[
                    'id'=> $productId,
                    'name'=> $p['name'],
                    'searchWords'=> explode(' ',$p['search_words']??''),
                    'status'=> \Models\ProductStatus::from($p['status']),
                    'categories'=> $categories,
                    'shippingType'=> \Models\ShippingType::from($p['shipping_type']),
                    'origin'=> $p['origin']??'',
                    'manufacturer'=> $p['manufacturer']??'',
                    'description'=> $p['description']??'',
                    // 'imgs'=> array_filter($p['imgs']??[]),
                    'imgs'=> array_fill(0,count(array_filter($p['imgs']??[])),'no_img.jpg'),
                    'productOptions'=> $productOptions,
                    'createdTime'=> new \DateTime($p['created_time']),
                    'updatedTime'=> new \DateTime($p['updated_time'])
                ];
                $product= new Product($data);
                $products[$productId]= $product;
            }
            return $products;
        }
        private function transToProductCards($productData,$optData,$optImgs){
            if(empty($productData)) return [];
            $productCards= [];
            foreach($productData as $p){
                $priceArray= array_column(array_values($optData[$p['id']]),'price');
                $productOptions= $this->transToProductOption($optData[$p['id']],$optImgs);
                $data=[
                    'id'=> (int)$p['id'],
                    'name'=> $p['name'],
                    'status'=> \Models\ProductStatus::from($p['status']),
                    'priceRange'=> array_unique([min($priceArray),max($priceArray)]),
                    // 'imgs'=> array_filter($p['imgs']??[]),
                    'imgs'=> array_fill(0,count(array_filter($p['imgs']??[])),'no_img.jpg'),
                    'productOptions'=> $productOptions
                ];
                $productCards[]= new ProductCard($data);
            }
            return $productCards;
        }
        private function transToProductOption($optData,$optImgs){
            if(empty($optData)) return [];
            $productOptions= [];
            foreach($optData as $o){
                $data=[
                    'id'=> (int)$o['id'],
                    'name'=> $o['option_name'],
                    'status'=> \Models\ProductStatus::from($o['status']),
                    'size'=> $o['size']??'',
                    'ingredient'=> $o['ingredient']??'',
                    'price'=> (int)$o['price'],
                    'stock'=> (int)$o['stock'],
                    'launchedTime'=> (!empty($o['launched_time'])? new \DateTime($o['launched_time']) : null),
                    'removedTime'=> (!empty($o['removed_time'])? new \DateTime($o['removed_time']) : null),
                    'createdTime'=> new \DateTime($o['created_time']),
                    'updatedTime'=> new \DateTime($o['updated_time']),
                    // 'imgs'=> array_filter($optImgs[$o['id']]??[])
                    'imgs'=> array_fill(0,count(array_filter($optImgs[$o['id']]??[])),'no_img.jpg'),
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
            if(empty($ids)) return [];
            $productNum= count($ids);
            $placeholder= implode(',',array_fill(0,$productNum,'?'));
            $sql= "SELECT pm.id,pm.name,pm.search_words,pm.status,pm.category,pm.shipping_type,pm.origin,pm.manufacturer,pm.description,pm.created_time,pm.updated_time,pi.path,pi.sort_order FROM product_main AS pm 
            LEFT JOIN product_img as pi ON pm.id=pi.product_id WHERE pm.id IN ($placeholder) ORDER BY FIELD(pm.id,$placeholder),pi.sort_order";
            $result= $this->dblink->selectPlural($sql,str_repeat('i',$productNum*2),array_merge($ids,$ids));
            
            if(empty($result)) return [];
            $productDatas= $this->groupProductRows($result);

            $sql= "SELECT po.id,po.product_id,po.option_name,po.status,po.size,po.ingredient,po.price,po.stock,po.launched_time,po.removed_time,po.created_time,po.updated_time,poi.path,poi.sort_order FROM product_option AS po 
            LEFT JOIN product_option_img AS poi ON po.id=poi.product_option_id WHERE po.product_id IN ($placeholder) ORDER BY FIELD(po.product_id,$placeholder),poi.sort_order,po.id";
            $result= $this->dblink->selectPlural($sql,str_repeat('i',$productNum*2),array_merge($ids,$ids));
            [$optData,$optImgs]= $this->groupProductOptionRows($result);

            return $this->transToProducts($productDatas,$optData,$optImgs);
        }

        public function getListByIds($ids){
            if(empty($ids)) return [];
            $placeholder= implode(',',array_fill(0,count($ids),'?'));
            $type= str_repeat('i',count($ids)*3);
            $sql= "SELECT pm.id,pm.name,pm.status,pi.path FROM 
            (SELECT id,name,status FROM product_main WHERE id IN ($placeholder) ORDER BY FIELD(id,$placeholder)) AS pm 
            LEFT JOIN product_img as pi ON pm.id=pi.product_id ORDER BY FIELD(pm.id,$placeholder),pi.sort_order";
            // echo "sql= $sql<br>ids=";
            // var_dump($ids);
            $result= $this->dblink->selectPlural($sql,$type,array_merge($ids,$ids,$ids));
            if(!empty($result)){
                // 整理商品查詢結果
                $productData= $this->groupProductRows($result);
                $sql= "SELECT po.id,po.product_id,po.option_name,po.status,po.size,po.ingredient,po.price,po.stock,po.launched_time,po.removed_time,po.created_time,po.updated_time,poi.path FROM product_option AS po 
                LEFT JOIN product_option_img AS poi ON po.id=poi.product_option_id WHERE product_id IN ($placeholder) ORDER BY FIELD(po.product_id,$placeholder),poi.sort_order,po.id";
                $result= $this->dblink->selectPlural($sql,str_repeat('i',count($ids)*2),array_merge($ids,$ids));
                [$optData,$optImgs]= $this->groupProductOptionRows($result);
                return $this->transToProductCards($productData,$optData,$optImgs);
            }
            return [];
        }

        // public function getListBySearchWords($searchWords,$limit=PRODUCTS_NUMBER_PER_OVERVIEW_PAGE){
        //     return $this->getListByConditions(['searchWords'=>$keyword,'limit'=>$limit,'status'=>'上架中']);
        // }
        
        // public function getListByCategory($category,$limit=PRODUCTS_NUMBER_PER_OVERVIEW_PAGE){
        //     return $this->getListByConditions(['category'=>$category,'limit'=>$limit,'status'=>'上架中']);
        // }

        // public function getListByShippingType($shippingType,$limit=PRODUCTS_NUMBER_PER_OVERVIEW_PAGE){
        //     return $this->getListByConditions(['shippingType'=>$shippingType,'limit'=>$limit,'status'=>'上架中']);            
        // }

        public function getListByNewest($limit=PRODUCTS_NUMBER_PER_OVERVIEW_PAGE){
            return $this->getListByConditions(['sortby'=>'timeNto','limit'=>$limit,'status'=>'上架中']);            
        }

        // public function getListByPrice($limit=PRODUCTS_NUMBER_PER_OVERVIEW_PAGE,$asc=false){
        //     $sort= ($asc?'priceLth':'priceHtl');
        //     return $this->getListByConditions(['sort'=>$sort,'limit'=>$limit,'status'=>'上架中']);            
        // }


        private function buildProductCondition($conditions){
            if(empty($conditions)) return ['whereSql'=>'', 'type'=>'', 'params'=>[], 'limit'=>['sql'=>'','params'=>[]]];
            $whereCond= [];
            $whereSql= '';
            $type= '';
            $params= [];
            $limit= [];
            if(isset($conditions['category'])){
                $categories= explode(',',$conditions['category']); 
                $num= count($categories);
                $whereCond[]= 'category IN ('. implode(',',array_fill(0,$num,'?')) .')';
                $type.= str_repeat('s',$num);
                $params= array_merge($params,$categories);
            }else if(isset($conditions['relevant'])){
                $search_words= $this->dblink->selectOne('SELECT search_words FROM product_main WHERE id=?','i',(int)$conditions['relevant'])['search_words'];
                $whereCond[]= 'MATCH(search_words) AGAINST(?)';
                $params[]= $search_words;

                $whereCond[]= 'id!=?';
                $params[]= (int)$conditions['relevant'];
                $type.= 'si';
            }else if(isset($conditions['searchWords'])){
                if(mb_strlen($conditions['searchWords'],'UTF-8')<3){
                    $whereCond[]= 'search_words LIKE ?';
                    $params[]= "%{$conditions['searchWords']}%";
                }else{
                    $whereCond[]= 'MATCH(search_words) AGAINST(?)';
                    $params[]= implode(' ',JiebaService::cutForSearch($conditions['searchWords']));
                }
                $type.= 's';
            }

            if(isset($conditions['status'])){
                if(is_array($conditions['status'])){
                    $num= count($conditions['status']);
                    $cond[]= 'status IN ('. implode(',',array_fill(0,$num,'?')) .')';
                    $type.= str_repeat('s',$num);
                    $params[]= implode(',',$conditions['status']);
                }else{
                    $whereCond[]= 'status=?';
                    $type.= 's';
                    $params[]= $conditions['status'];
                }
            } 
             
            if(isset($conditions['shippingType'])){
                $whereCond[]= 'shipping_type=?';
                $type.= 's';
                $params[]= $conditions['shippingType'];
            } 
            
            if(isset($conditions['limit'])){
                if(is_array($conditions['limit'])){
                    $limit= ['sql'=>'LIMIT ?,?','params'=>$conditions['limit']];
                }else{
                    $limit= ['sql'=>'LIMIT 0,?','params'=>[$conditions['limit']]];
                }
            }else{
                $limit= ['sql'=>'LIMIT 0,?','params'=>[PRODUCTS_NUMBER_PER_OVERVIEW_PAGE]];
            }

            if(!empty($whereCond)) $whereSql= 'WHERE '.implode(' AND ',$whereCond);
            return ['whereSql'=>$whereSql, 'type'=>$type, 'params'=>$params, 'limit'=>$limit];
        }
        
        private function filterFirstByOption($conditions){
            $productIds= [];
            $whereCond= [];
            $whereSql= '';
            $type= '';
            $params= [];
            // if(isset($conditions['priceRange']) && count($conditions['priceRange'])==2){
            //     $where= 'WHERE price>? AND price<?';
            //     $type.='ii';
            //     $params= [min($conditions['priceRange']),max($conditions['priceRange'])];
            // }else if(isset($conditions['priceRange']) && count($conditions['priceRange'])==1){
            //     $where= 'WHERE price>?';
            //     $type.='i';
            //     $params= [$conditions['priceRange']];
            // }
            if(isset($conditions['minPrice'])){
                $whereCond[]= 'price>?';
                $type.='i';
                $params[]= (int)$conditions['minPrice'];
            }
            if(isset($conditions['maxPrice'])){
                $whereCond[]= 'price<?';
                $type.='i';
                $params[]= (int)$conditions['maxPrice'];
            }
            $column= '';
            $order= '';
            if(isset($conditions['sortby'])){
                switch($conditions['sortby']){
                    case 'timeNto':
                        $column= 'MAX(launched_time)';
                        $order= 'ORDER BY MAX(launched_time) DESC';
                        break;
                    case 'timeOtn':
                        $column= 'MIN(launched_time)';
                        $order= 'ORDER BY MIN(launched_time)';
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
            if(!empty($whereCond)) $whereSql= 'WHERE '.implode(' AND ',$whereCond);
            $sql= "SELECT product_id".(!empty($column)?",$column":'')." FROM product_option $whereSql GROUP BY product_id $order";
            $productIds= array_column($this->dblink->selectPlural($sql,$type,$params),'product_id');
            return $productIds;
        }

        // 狀態, *價格區間, 類別, 運送方式, 關鍵字, *排序(上架時間、價格從高到低、價格從低到高), 數量限制
        public function getListByConditions($conditions){
            $query= $this->buildProductCondition($conditions);
            $result= [];
            
            if(isset($conditions['minPrice']) || isset($conditions['maxPrice']) || isset($conditions['sortby'])){
                $productIds= $this->filterFirstByOption($conditions);
                if(empty($productIds)) return [];
                $placeholder= implode(',',array_fill(0,count($productIds),'?'));
                $where= (!empty($query['whereSql'])? "{$query['whereSql']} AND" :'WHERE'). " id IN ($placeholder)";
                $type= $query['type'].str_repeat('i',count($productIds)*3).str_repeat('i',count($query['limit']['params']));
                // $limitParams= (is_array($query['limit']['params'])?$query['limit']['params']:[$query['limit']['params']]);
                $params= array_merge($query['params'],$productIds,$productIds,$query['limit']['params'],$productIds);
                               
                $sql= "SELECT pm.id,pm.name,pm.status,pi.path FROM 
                (SELECT id,name,status FROM product_main $where ORDER BY FIELD(id,$placeholder) {$query['limit']['sql']}) AS pm 
                LEFT JOIN product_img as pi ON pm.id=pi.product_id ORDER BY FIELD(pm.id,$placeholder),pi.sort_order";
                $result= $this->dblink->selectPlural($sql,$type,$params);
            
            }else{
                $type= $query['type'].str_repeat('i',count($query['limit']['params']));
                // $limitParams= (is_array($query['limit']['params'])?$query['limit']['params']:[$query['limit']['params']]);
                $params= array_merge($query['params'],$query['limit']['params']);
                $sql= "SELECT pm.id,pm.name,pm.status,pi.path FROM 
                (SELECT id,name,status FROM product_main {$query['whereSql']} {$query['limit']['sql']}) AS pm 
                LEFT JOIN product_img as pi ON pm.id=pi.product_id ORDER BY pm.id,pi.sort_order";
                $result= $this->dblink->selectPlural($sql,$type,$params);
            }
            if(!empty($result)){
                // 整理商品查詢結果
                $productData= $this->groupProductRows($result);
                $productIds= array_keys($productData);
                $placeholder= implode(',',array_fill(0,count($productIds),'?'));

                // 依商品查詢結果查詢規格並整理
                $sql= "SELECT po.id,po.product_id,po.option_name,po.status,po.size,po.ingredient,po.price,po.stock,po.launched_time,po.removed_time,po.created_time,po.updated_time,poi.path FROM product_option AS po 
                    LEFT JOIN product_option_img AS poi ON po.id=poi.product_option_id WHERE product_id IN ($placeholder) ORDER BY FIELD(po.product_id,$placeholder),poi.sort_order,po.id";
                $result= $this->dblink->selectPlural($sql,str_repeat('i',count($productIds)*2),array_merge($productIds,$productIds));
                [$optData,$optImgs]= $this->groupProductOptionRows($result);

                // 整理成ProductCard格式回傳
                return $this->transToProductCards($productData,$optData,$optImgs);
            }
           return [];
        }
        public function countByConditions($conditions){
            $conditions= array_filter($conditions,fn($k)=>($k!=='sortby' && $k!=='limit'),ARRAY_FILTER_USE_KEY);
            $query= $this->buildProductCondition($conditions);
            $result= 0;
            
            if(isset($conditions['minPrice']) || isset($conditions['maxPrice'])){
                $productIds= $this->filterFirstByOption($conditions);
                if(empty($productIds)) return 0;
                $placeholder= implode(',',array_fill(0,count($productIds),'?'));
                $where= (!empty($query['whereSql'])? "{$query['whereSql']} AND" :'WHERE'). " id IN ($placeholder)";
                $type= $query['type'].str_repeat('i',count($productIds));
                $params= array_merge($query['params'],$productIds);
                               
                $sql= "SELECT COUNT(id) AS total FROM product_main $where";
                $result= $this->dblink->selectOne($sql,$type,$params)['total'];
            
            }else{
                $sql= "SELECT COUNT(id) AS total FROM product_main {$query['whereSql']}";
                $result= $this->dblink->selectOne($sql,$query['type'],$query['params'])['total'];
            }
            return $result;
        }
        public function save($id,$product){
            return $success;
        }
        public function deleteById($id){
            return $success;
        }

    }
?>