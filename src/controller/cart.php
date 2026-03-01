<?php
    header('Content-Type: application/json');

    use Src\Core\Database;
    use Src\Http\Session;
    use Src\Model\Product;
    use Src\Model\Member;
    
    $json= json_decode(file_get_contents('php://input'), true);
    //若無任一資料則終止處理
    if(!isset($json['type']) || !isset($json['updateTime']) || !isset($json['cartItems'])) exit;
    $updateTime= (Session::get('updateTime')!==null)? $_SESSION['updateTime'] : 0;
    //若為延遲請求則終止處理
    if((int)($json['updateTime'])<$updateTime) exit;
    $type= $json['type']??'';
    
    //檢查資料庫是否存在此商品並添加金額
    function check(Product $product,$cart){
        $items= [];
        foreach($cart as $c){
            [$pid,$oid]= explode(',',$c['item']);
            $items[$oid]= ['pid'=>$pid, 'quantity'=>(int)$c['quantity']];
        }
        
        $info= array_column( $product->getOptByIds(['id','product_id','price'], array_keys($items)) ,null,'id');
        Session::set('test', json_encode($items));
        $checkedCart= [];
        foreach($items as $oid=>['pid'=>$pid, 'quantity'=>$quantity]){
            if(isset($info[$oid]) && $info[$oid]['product_id']==$pid){
                $price= $info[$oid]['price'] * $quantity;
                $checkedCart[]= ['item'=>"$pid,$oid", 'quantity'=>$quantity, 'price'=>$price];
            }
        }
        
        return $checkedCart;
//============================
        // $param= str_repeat('s',count($oids));
        // $placeholder= implode(',',array_fill(0,count($oids),'?'));
        // $stmt= $link->prepare("SELECT * FROM product_option WHERE id IN ($placeholder)");
        // $stmt->bind_param($param,...$oids);
        // //資料庫操作執行失敗
        // $exe= $stmt->execute();
        // if(!$exe){
        //     echo json_encode(['state'=>false]);
        //     exit;
        // }
        // $result= $stmt->get_result();
        // $DBInfo= [];
        // while($row= $result->fetch_assoc()){
        //     $DBInfo[$row['id']]= $row;
        // }
        // foreach($cart as $c){
        //     [$Pid,$Oid]= explode(',',$c['item']);
        //     if(isset($DBInfo[$Oid]) && $DBInfo[$Oid]['product_id']==$Pid){
        //         $c['price']= $DBInfo[$Oid]['price']*(int)$c['quantity'];
        //         array_push($checkedCart,$c);
        //     }
        // }
        // return $checkedCart;
    }
    //將重複品項數量合併
    function sortCart($cart){
        Session::set('test', json_encode($cart));
        $sortCart= [];
        foreach($cart as $c){
            $key= $c['item'];
            $quantity= (int)$c['quantity'];
            if(isset($sortCart[$key])){
                $sortCart[$key]['quantity']+= $quantity;
            }else{
                $sortCart[$key]= ['item'=>$key ,'quantity'=>$quantity];
            }
        }
        return array_values($sortCart);
    }

    // function saveToDB($link,$cart,$totalPrice,$user){
        // $stmt= $link->prepare('UPDATE member SET cart_item=?,cart_price=? WHERE id=?');
        // $stmt->bind_param('sii',$cart,$totalPrice,$user);
        // $exe= $stmt->execute();
        // if(!$exe){
        //     echo json_encode(['state'=>false]);
        //     exit;
        // }
    // }

    $db= new Database();
    $product= new Product($db);
    $member= new Member($db);
    switch($type){
        //附加SESSION(離開/重新整理能夠將商品加入購物車的頁面/ 從其他頁面跳轉至購物車頁)
        case 'saveCartA':
            if(count(json_decode($json['cartItems'], true))<1){
                echo json_encode(['state'=>true]);
                exit;
            }            
            $c= ((Session::get('cartItems')!==null)? array_merge(Session::get('cartItems'), json_decode($json['cartItems'], true)) : json_decode($json['cartItems'], true));
            $cart= check($product,sortCart($c));
            $totalPrice= 0;
            foreach($cart as $c){
                $totalPrice+= (int)$c['price'];
            }
            Session::set('updateTime', (int)($json['updateTime']));
            Session::set('cartItems', $cart);
            
            Session::set('totalPrice', $totalPrice);
            if(Session::get('state')===true && Session::get('role')=== 'member'){
                $member->updateInfoById(Session::get('user_id'),['cart_item'=>json_encode($cart), 'cart_price'=>$totalPrice]);
                // saveToDB($link,json_encode($cart),$totalPrice,$_SESSION['user_id']);
            }
            echo json_encode(['state'=>true]);
            break;
        //覆蓋SESSION資料(離開/重新整理購物車頁面)
        case 'saveCartW':
            if(count(json_decode($json['cartItems'], true))<1){
                Session::set('updateTime', (int)($json['updateTime']));
                Session::set('cartItems', []);
                Session::set('totalPrice', 0);
                echo json_encode(['state'=>true]);
                exit;
            }
            $cart= check($product, sortCart(json_decode($json['cartItems'], true)) );
            $totalPrice= 0;
            foreach($cart as $c){
                $totalPrice+= (int)$c['price'];
            }
            Session::set('updateTime', (int)($json['updateTime']));
            Session::set('cartItems', $cart);
            Session::set('totalPrice', $totalPrice);
            if(Session::get('state')===true && Session::get('role')=== 'member'){
                $member->updateInfoById(Session::get('user_id'),['cart_item'=>json_encode($cart), 'cart_price'=>$totalPrice]);
                // saveToDB($link,json_encode($cart),$totalPrice,$_SESSION['user_id']);
            }
            echo json_encode(['state'=>true]);
           break;
        default:
    }
?>