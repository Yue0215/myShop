<?php
    namespace Service;
    
    use Http\Cookie;
    use Http\Session;
    use Core\Database;
    use Model\Member;
    use Service\SyncMemberInfo;
    

    Class SavedItemProcessing{
        private Database $dblink;
        private SyncMemberInfo $smi;
        public function __construct(Database $db,SyncMemberInfo $smi){
            $this->dblink= $db;
            $this->smi= $smi;
        }

        public static function showSavedItems(){
            return Cookie::get('savedItems')??[];
        }
        private function check($productId){
            $sql= 'SELECT id FROM product_main WHERE id=?';
            $result= $this->dblink->SelectPlural($sql,'i',$productId);
            if(count($result)===1){
                return true;
            }else{
                return false;
            }
        }
        public function add($productId){
            if($this->check($productId)){
                $savedItems= Cookie::get('savedItems')??[];
                $savedItems[]= $productId;
                $this->save(array_unique($savedItems));
                $this->smi->savedItem($savedItems);
            }
        }
        public function remove($productId){
            if($this->check($productId)){
                $savedItems= Cookie::get('savedItems')??[];
                $this->save(array_diff($savedItems,[$productId]));
                $this->smi->savedItem($savedItems);
            }
        }
        private function save($savedItems){
            //更新訪客帳號過期時間
            $timeout= Session::get('timeout');
            Cookie::set('savedItems',$savedItems, $timeout, path:'/', httponly:true);
            $this->smi->savedItem($savedItems);
        }
    }
?>