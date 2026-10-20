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
                    'status'=> \Models\newsStatus::from($n['status']),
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
            if(empty($conditions)) return ['whereSql'=>'', 'type'=>'', 'params'=>[], 'limit'=>['sql'=>'','params'=>[]]];
            $whereCond= [];
            $whereSql= '';
            $type= '';
            $params= [];
            $limit= ['sql'=>'','params'=>[]];
            if(isset($conditions['id'])){
                $whereCond[]= 'id=?';
                $type.= 'i';
                $params[]= $conditions['id'];                
            }
            if(isset($conditions['status'])){
                if(is_array($conditions['status'])){
                    $num= count($conditions['status']);
                    $whereCond[]= 'status IN ('. implode(',',array_fill(0,$num,'?')) .')';
                    $type.= str_repeat('s',$num);
                    $params= array_merge($params,$conditions['status']);
                }else{
                    $whereCond[]= 'status=?';
                    $type.= 's';
                    $params[]= $conditions['status'];
                }
                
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
            if(isset($conditions['limit'])){
                if(is_array($conditions['limit'])){
                    $limit= ['sql'=>'LIMIT ?,?','params'=>$conditions['limit']];
                }else{
                    $limit= ['sql'=>'LIMIT 0,?','params'=>[$conditions['limit']]];
                }
            }

            if(!empty($whereCond)) $whereSql= 'WHERE '.implode(' AND ',$whereCond);
            return ['whereSql'=>$whereSql, 'type'=>$type, 'params'=>$params, 'limit'=>$limit];
        }
        public function getNewsByConditions($conditions){
            $newsList= $this->getListByConditions($conditions);
            return $newsList[$conditions['id']]??[];
        }
        public function getListByConditions($conditions){
            $query= $this->buildNewsConditions($conditions);
            // echo "sql= {$query['limit']['sql']}, params= ";
            // var_dump($query['limit']['params']);
            $sql= "SELECT id,title,status,img_path,hashtag,content,launched_time,removed_time,created_time,updated_time FROM news {$query['whereSql']} ORDER BY launched_time DESC {$query['limit']['sql']}";
            $result= $this->dblink->selectPlural($sql, $query['type'].str_repeat('i',count($query['limit']['params'])), array_merge($query['params'],$query['limit']['params']));
            $newsList= $this->transToNewsList($result);
            return $newsList;
        }

        public function save($id,$product){
            return $success;
        }
        public function deleteById($id){
            return $success;
        }

    }
?>