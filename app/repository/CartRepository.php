<?php
    namespace Repository;

    use Support\Util;
    use Http\Session;
    use Core\Database;
    use Models\Cart;
    use Models\CartItem;
    use Service\SyncMemberInfo;

    class CartRepository{
        private $dblink;
        private SyncMemberInfo $smi;
        public function __construct(Database $db,SyncMemberInfo $smi){
            $this->dblink= $db;
            $this->smi= $smi;
        }
        private function transToCartItems($productData,$optionData,$selectedOption){
            if(empty($productData) || empty($optionData)) return [];
            $cartItems= [];
            foreach($productData as $p){
                $pid= (int)$p['id'];
                $availableOptionInfo= $this->transformOptionData($optionData[$pid],$p['path']);
                $data=[
                    'id'=> $pid,
                    'name'=> $p['name'],
                    'selectedOptions'=> $selectedOption[$pid],
                    'availableOptionInfo'=> $availableOptionInfo
                ];
                $cartItem= new CartItem($data);
                $cartItems[$pid]= $cartItem;
            }
            return $cartItems;
        }
        private function transformOptionData($data,$mainImg){
            if(empty($data)) return [];
            $optInfo= [];
            foreach($data as $d){
                $optInfo[(int)$d['id']]= [
                    'name'=> $d['option_name'],
                    'price'=> (int)$d['price'],
                    'stock'=> (int)$d['stock'],
                    'img'=> $d['path']??$mainImg
                ];
            }
            return $optInfo;
        }

        private function groupProductOptionRows($data){
            $optData= [];
            foreach($data as $d){
                if(isset($optData[$d['product_id']])){
                    $optData[$d['product_id']][$d['id']]= $d;
                }else{
                    $optData[$d['product_id']]= [$d['id']=> $d];
                }
            }
            return $optData;
        }


        public function getCartItems($info){ //[ product_id=>[ option_id=>quantity ] ]
            $ids= array_keys($info);
            $placeholder= implode(',',array_fill(0,count($ids),'?'));
            $sql= "SELECT pm.id,pm.name,pi.path FROM product_main AS pm
            LEFT JOIN product_img AS pi ON pm.id=pi.product_id
            WHERE pm.id IN ($placeholder) AND (pi.sort_order IS NULL OR pi.sort_order=0) ORDER BY FIELD(pm.id,$placeholder)";
            $productData= $this->dblink->selectPlural($sql, str_repeat('i',count($ids)*2), array_merge($ids,$ids));

            $sql= "SELECT po.id,po.product_id,po.option_name,po.price,po.stock,poi.path FROM product_option AS po
            LEFT JOIN product_option_img AS poi ON po.id=poi.product_option_id
            WHERE po.product_id IN ($placeholder) AND (poi.sort_order IS NULL OR poi.sort_order=0) ORDER BY FIELD(po.product_id,$placeholder)";
            $result= $this->dblink->selectPlural($sql, str_repeat('i',count($ids)*2), array_merge($ids,$ids));
            $optionData= $this->groupProductOptionRows($result);

            return $this->transToCartItems($productData,$optionData,$info);
        }
        public function getCart($info){ //[ product_id=>[ option_id=>quantity ] ]
            if(empty($info)) return new Cart([]);
            $cartItems= $this->getCartItems($info);
            return new Cart($cartItems);
        }
        public static function getNowCartInfo(){ //[ product_id=>[ option_id=>quantity ] ]
            return Session::get('cart')??[];
        }
    
        public function cartAddNew($newData){
            if(empty(Session::get('cart'))){
                $this->save($newData);
            }else{
                $cart= Session::get('cart');
                foreach($newData as $pid=>$selectedOptions){
                    foreach($selectedOptions as $oid=>$quantity){
                        if(isset($cart[$pid][$oid])){
                            $cart[$pid][$oid]+= $quantity;
                        }else if(isset($cart[$pid])){
                            $cart[$pid][$oid]= $quantity;
                        }else{
                            $cart[$pid]= [$oid=> $quantity];
                        }
                    }
                }
                $this->save($cart);
            }
            
        }

        // public function save($version,$cart){
        //     $version= (Session::get('updateTime')!==null)? Session::get('updateTime') : 0;
        //     //若為延遲請求則終止處理
        //     if((int)($param['updateTime'])<$updateTime){
        //         header('Content-Type: application/json');
        //         echo json_encode(['status'=>false]);
        //         exit;
        //     }
        //     Session::set('updateTime', $updateTime);
        //     Session::set('cart', $cart);
        // }
        public function save($cart){
            Session::set('cart', $cart);
            $this->smi->cart($cart);
        }
        public function deleteById($id){
            return $success;
        }

    }
?>