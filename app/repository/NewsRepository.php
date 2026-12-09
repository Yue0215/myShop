<?php
    namespace Repository;

    use Support\Util;
    use Core\Database;
    use Support\JiebaService;
    use Models\News;
    require_once BASE_PATH.'/app/models/NewsEnum.php';

    class NewsRepository{
        private $dblink;
        public function __construct(Database $db){
            $this->dblink= $db;
        }
        private function transToNewsList($newsData){
            if(empty($newsData)) return [];
            $newsList= [];
            foreach($newsData as $n){
                $newsId= (int)$n['id'];
                $data=[
                    'id'=> $newsId,
                    'status'=> \Models\NewsStatus::from($n['status']),
                    'title'=> $n['title'],
                    'hashtag'=> $n['hashtag'],
                    'content'=> $n['content'],
                    'launchedTime'=> (!empty($n['launched_time'])? new \DateTime($n['launched_time']) : null),
                    'removedTime'=> (!empty($n['removed_time'])? new \DateTime($n['removed_time']) : null),
                    'createdTime'=> new \DateTime($n['created_time']),
                    'updatedTime'=> new \DateTime($n['updated_time']),
                    'img'=> $n['img_path']
                ];
                $news= new News($data);
                $newsList[$newsId]= $news;
            }
            return $newsList;
        }
        public function getById($id){
            $sql= "SELECT id,title,status,img_path,hashtag,content,launched_time,removed_time,created_time,updated_time FROM news WHERE id=?";
            $result= $this->dblink->selectPlural($sql,'i',$id);
            $newsList= $this->transToNewsList($result);
            return $newsList[$id]??null;
        }
        private function buildNewsConditions($conditions){
            Util::record('test',"cond= ".json_encode($conditions));
            if(empty($conditions)) return ['conditionSql'=>'', 'type'=>'', 'params'=>[]];
            $whereCond= [];
            $conditionSql= '';
            $type= '';
            $params= [];
            if(isset($conditions['status'])){
                if(is_array($conditions['status'])){
                    $num= count($conditions['status']);
                    $whereCond[]= 'status IN ('. implode(',',array_fill(0,$num,'?')) .')';
                    $type.= str_repeat('s',$num);
                    $status= array_map(fn($name)=>constant( \Models\NewsStatus::class.'::'.strtoupper($name) )->value, $conditions['status']);
                    $params= array_merge($params,$status);
                    // $params= array_merge($params,$conditions['status']);
                }else{
                    $whereCond[]= 'status=?';
                    $type.= 's';
                    $params[]= constant( \Models\NewsStatus::class.'::'.strtoupper($conditions['status']) )->value;
                    // $params[]= $conditions['status'];
                }
            }
            if(isset($conditions['minDate'])){
                $whereCond[]= 'launched_time>?';
                $type.= 's';
                $params[]= $conditions['minDate'];
            }
            if(isset($conditions['maxDate'])){
                $whereCond[]= 'launched_time<?';
                $type.= 's';
                $params[]= $conditions['maxDate'];
            }
            
            // if(isset($conditions['search'])){
            //     if(mb_strlen($conditions['search'],'UTF-8')<3){
            //         $whereCond[]= 'hashtag LIKE ?';
            //         $params[]= "%{$conditions['search']}%";
            //     }else{
            //         $whereCond[]= 'MATCH(hastag) AGAINST(?)';
            //         // $params[]= implode(' ',JiebaService::cutForSearch($conditions['keyword']));
            //         $params[]= $conditions['search'];
            //     }
            //     $type.= 's';
            // }
            $order= '';
            if(isset($conditions['sortby'])){
                $order= match($conditions['sortby']){
                    'utimeNto'=> 'ORDER BY updated_time DESC',
                    'ctimeNto'=> 'ORDER BY created_time DESC',
                    'ctimeOtn'=> 'ORDER BY created_time',
                    'ltimeNto'=> 'ORDER BY launched_time DESC',
                    'ltimeOtn'=> 'ORDER BY launched_time'
                };
            }else{
                $order= 'ORDER BY updated_time DESC';
            }

            $limit= '';
            if(isset($conditions['limit'])){
                if(is_array($conditions['limit'])){
                    $limit= 'LIMIT ?,?';
                    $type.= 'ii';
                    $params= array_merge($params,$conditions['limit']);                    
                }else{
                    $limit= 'LIMIT 0,?';
                    $type.= 'i';
                    $params[]= $conditions['limit'];
                }
            }

            if(!empty($whereCond)) $conditionSql= 'WHERE '.implode(' AND ',$whereCond);
            $conditionSql.= ' '.$order.' '.$limit;
            Util::record('test',"sql= $conditionSql");
            return ['conditionSql'=>$conditionSql, 'type'=>$type, 'params'=>$params];
        }
        public function getNewsByConditions($conditions){
            $newsList= $this->getListByConditions($conditions);
            return $newsList[$conditions['id']]??[];
        }
        public function getListByConditions($conditions){
            $query= $this->buildNewsConditions($conditions);
            // echo "sql= {$query['limit']['sql']}, params= ";
            // var_dump($query['limit']['params']);
            $sql= "SELECT id,title,status,img_path,hashtag,content,launched_time,removed_time,created_time,updated_time FROM news {$query['conditionSql']}";
            $result= $this->dblink->selectPlural($sql, $query['type'], $query['params']);
            $newsList= $this->transToNewsList($result);
            return $newsList;
        }

        private function filterColumns($data){
            if(empty($data)) return [];
            $info= [];
            $columns= ['title'=>'title','status'=>'status','img'=>'img_path','hashtag'=>'hashtag','content'=>'content'];
            foreach($columns as $name=>$column){
                if(isset($data[$name])){
                    $info[$column]= $data[$name]?:null;       
                }
            }
            return $info;
        }

        public function updateById($data,$id):bool{
            $info= $this->filterColumns($data);
            if(empty($info)) return false;
            $columns= implode('=?,',array_keys($info)).'=?';
            $statusChange= false;
            if(isset($data['launchedTime']) && $data['launchedTime']==='CURRENT_TIMESTAMP'){
                $columns.= ',launched_time=CURRENT_TIMESTAMP,removed_time=NULL';
                $statusChange= true;
            }else if(isset($data['removedTime']) && $data['removedTime']==='CURRENT_TIMESTAMP'){
                $columns.= ',removed_time=CURRENT_TIMESTAMP,launched_time=NULL';
                $statusChange= true;
            }
            if($statusChange) $columns.= ',updated_time=CURRENT_TIMESTAMP';
            $sql= "UPDATE news SET $columns WHERE id=?";
            return ($this->dblink->execute($sql, str_repeat('s',count($info)).'i', array_merge(array_values($info),[$id]))===1);
        }

        // private function countById($id){
        //     $sql= "SELECT COUNT(id) AS total FROM product_main {$query['whereSql']}";
        //     $result= $this->dblink->selectOne($sql,'i',$id)['total'];
        //     return $result;
        // }

        public function create($data):bool{
            $info= $this->filterColumns($data);
            if(empty($info)) return false;
            $columns= implode(',',array_keys($info));
            $statusChange= false;
            $timeValue= [];
            if(isset($data['launchedTime']) && $data['launchedTime']==='CURRENT_TIMESTAMP'){
                $columns.= ',launched_time,removed_time';
                array_push($timeValue,'CURRENT_TIMESTAMP','NULL');
                $statusChange= true;
            }else if(isset($data['removedTime']) && $data['removedTime']==='CURRENT_TIMESTAMP'){
                $columns.= ',launched_time,removed_time';
                array_push($timeValue,'NULL','CURRENT_TIMESTAMP');
                $statusChange= true;
            }
            if($statusChange){ 
                $columns.= ',updated_time';
                $timeValue[]= 'CURRENT_TIMESTAMP';
            }
            $placeholder= implode(',',array_fill(0,count($info),'?'));
            $timeValue= (!empty($timeValue))?implode(',',$timeValue):'';
            $sql= "INSERT INTO news ($columns) VALUES ($placeholder,$timeValue)";
            // Util::record('test',"sql= ".$sql);
            return ($this->dblink->execute($sql, str_repeat('s',count($info)), array_values($info))===1);
        }

        public function deleteById($id):bool{
            $sql= 'DELETE FROM news WHERE id=?';
            return ($this->dblink->execute($sql, 'i', $id)===1);
        }

    }
?>