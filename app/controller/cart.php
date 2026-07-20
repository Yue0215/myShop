<?php
    header('Content-Type: application/json');

    use Src\Core\Database;
    use Src\Http\Cookie;
    use Src\Http\Session;
    use Src\Model\Product;
    use Src\Model\Member;
    use Src\Controller\Auth;
    

    $json= json_decode(file_get_contents('php://input'), true);
    //若無任一資料則終止處理
    if(!isset($json['type']) || !isset($json['updateTime']) || !isset($json['cartItems'])){
        echo json_encode(['state'=>false]);
        exit;
    }
    $updateTime= (Session::get('updateTime')!==null)? Session::get('updateTime') : 0;
    //若為延遲請求則終止處理
    if((int)($json['updateTime'])<$updateTime){
        echo json_encode(['state'=>false]);
        exit;
    }
    $type= $json['type']??'';
    
    //檢查資料庫是否存在此商品並添加金額
    function check(Product $product,$cart){
        $items= [];
        foreach($cart as $c){
            [$pid,$oid]= explode(',',$c['item']);
            $items[$oid]= ['pid'=>$pid, 'quantity'=>(int)$c['quantity']];
        }
        
        $info= array_column( $product->getOptByIds(['id','product_id','price'], array_keys($items)) ,null,'id');
        // Session::set('test', json_encode($items));
        $checkedCart= [];
        $totalPrice= 0;
        foreach($items as $oid=>['pid'=>$pid, 'quantity'=>$quantity]){
            if(isset($info[$oid]) && $info[$oid]['product_id']==$pid){
                $price= $info[$oid]['price'] * $quantity;
                $checkedCart[]= ['item'=>"$pid,$oid", 'quantity'=>$quantity, 'price'=>$price];
                $totalPrice+= $price;
            }
        }
        return [$checkedCart, $totalPrice];
    }
    //將重複品項數量合併
    function sortCart($cart){
        // Session::set('test', json_encode($cart));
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

    $db= new Database();
    $product= new Product($db);
    $member= new Member($db);
    $cart= [];
    $totalPrice= 0;
    switch($type){
        //附加SESSION(商品加入購物車/ 離開/重新整理能夠將商品加入購物車的頁面/ 從其他頁面跳轉至購物車頁)
        case 'saveCartA':
            if(count(json_decode($json['cartItems'], true))<1){
                echo json_encode(['state'=>true]);
                exit;
            }            
            $c= ((Session::get('cartItems')!==null)? array_merge(Session::get('cartItems'), json_decode($json['cartItems'], true)) : json_decode($json['cartItems'], true));
            [$cart, $totalPrice]= check($product,sortCart($c));
            break;
        //覆蓋SESSION資料(離開/重新整理購物車頁面)
        case 'saveCartW':
            if(count(json_decode($json['cartItems'], true))>=1){
                [$cart, $totalPrice]= check($product, sortCart(json_decode($json['cartItems'], true)) );
            }
           break;
        default:
    }
    Session::set('updateTime', (int)($json['updateTime']));
    Session::set('cartItems', $cart);
    Session::set('totalPrice', $totalPrice);
    if(Session::get('state')===true && Session::get('role')=== 'member'){
        $member->updateInfoById(Session::get('user_id'),['cart_item'=>json_encode($cart), 'cart_price'=>$totalPrice]);
        Auth::extendAuth('member');
    }else if(Session::get('state')===false || Session::get('state')===null){
        Auth::extendAuth('visitor');
    }
    echo json_encode(['state'=>true]);
?>