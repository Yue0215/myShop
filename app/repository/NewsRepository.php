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
                $data=[
                    'id'=> (int)$n['id'],
                    'status'=> \Models\newsStatus::from($n['status']),
                    'title'=> $n['title'],
                    'hashtag'=> $n['hashtag'],
                    'content'=> $n['content'],
                    'launchTime'=> new \DateTime($n['launch_time']),
                    'img'=> $n['img_path']
                ];
                $news= new News($data);
                $newsList[]= $news;
            }
            return $newsList;
        }
        private function buildNewsConditions($conditions){
            $whereCond= [];
            $type= '';
            $params= [];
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
            $whereSql= 'WHERE '.implode(' AND ',$whereCond);
            $sql= "SELECT id,title,status,img_path,hashtag,content,launch_time FROM news $whereSql ORDER BY launch_time DESC";
            // $result= $this->dblink->selectPlural($sql,$type,$params);
            // $newsList= $this->transToNewsList($result);
            return ['whereSql'=>$whereSql,'type'=>$type,'params'=>$params];
        }
        public function getNewsByConditions($conditions){
            $query= $this->buildNewsConditions($conditions);
            $sql= "SELECT id,title,status,img_path,hashtag,content,launch_time FROM news {$query['whereSql']} ORDER BY launch_time DESC";
            $result= $this->dblink->selectPlural($sql,$query['type'],$query['params']);
            $newsList= $this->transToNewsList($result);
            return $newsList[0]??[];
        }
        public function getListByConditions($conditions){
            $query= $this->buildNewsConditions($conditions);
            $sql= "SELECT id,title,status,img_path,hashtag,content,launch_time FROM news {$query['whereSql']} ORDER BY launch_time DESC";
            $result= $this->dblink->selectPlural($sql,$query['type'],$query['params']);
            $newsList= $this->transToNewsList($result);
            return $newsList;
        }

        public function save($id=null,$product){
            return $success;
        }
        public function deleteById($id){
            return $success;
        }

    }
?>