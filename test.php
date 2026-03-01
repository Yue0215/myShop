<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- google字體 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+JP:wght@300;400;500;600;700&family=Yusei+Magic&family=Zen+Maru+Gothic:wght@300;400;500;700&family=Zen+Old+Mincho&display=swap" rel="stylesheet">
    <!--CSS-->
    <link rel="stylesheet" href="assets/css/bootstrap5_css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Test</title>
    <link rel="icon" type="image/x-icon" href="assets/img/shop/webIcon.jpg">
</head>
<body>
    
    <form class="row g-3 needs-validation" novalidate>
  <div class="col-md-4">
    <label for="validationCustom01" class="form-label">First name</label>
    <input type="text" class="form-control" id="validationCustom01" value="Mark" required>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>
  <div class="col-md-4">
    <label for="validationCustom02" class="form-label">Last name</label>
    <input type="text" class="form-control" id="validationCustom02" value="Otto" required>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>
  <div class="col-md-4">
    <label for="validationCustomUsername" class="form-label">Username</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id="inputGroupPrepend">@</span>
      <input type="text" class="form-control" id="validationCustomUsername" aria-describedby="inputGroupPrepend" required>
      <div class="invalid-feedback">
        Please choose a username.
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <label for="validationCustom03" class="form-label">City</label>
    <input type="text" class="form-control" id="validationCustom03" required>
    <div class="invalid-feedback">
      Please provide a valid city.
    </div>
  </div>
  <div class="col-md-3">
    <label for="validationCustom04" class="form-label">State</label>
    <select class="form-select" id="validationCustom04" required>
      <option selected disabled value="">Choose...</option>
      <option>...</option>
    </select>
    <div class="invalid-feedback">
      Please select a valid state.
    </div>
  </div>
  <div class="col-md-3">
    <label for="validationCustom05" class="form-label">Zip</label>
    <input type="text" class="form-control" id="validationCustom05" required>
    <div class="invalid-feedback">
      Please provide a valid zip.
    </div>
  </div>
  <div class="col-12">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required>
      <label class="form-check-label" for="invalidCheck">
        Agree to terms and conditions
      </label>
      <div class="invalid-feedback">
        You must agree before submitting.
      </div>
    </div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary" type="submit">Submit form</button>
  </div>
</form>



    <?php
      $cart1= ["117"=>["pid"=>"83","quantity"=>1]];
      foreach($cart1 as $oid=>['pid'=>$pid, 'quantity'=>$quantity]){
            echo $pid;
        }
        // function getItemsByClass($class,$limit=false,$sort='',$stb=true){
        //     $classSet= ['全部商品', '烘焙用粉', '烘焙用糖', '乳製品', '巧克力', '其他烘焙原料', '食品添加劑','烘焙工具','烘焙模具','包裝材料'];
        //     $column= ['id','name','class','deliver','origin'];
        //     $class= (in_array($class,$classSet)?$class:'全部商品');
        //     $sql= 'SELECT * FROM product_main WHERE class=?';
        //     $param[]= $class;
        //     if($limit){
        //         $sql+= 'LIMIT 0,?';
        //         $param[]= $limit;
        //     }
        //     if($sort){
        //         $sql+= 'SORT BY ?';
        //         $param[]= $sort;
        //     }
        //     if(!$stb){
        //         $sql+= 'DESC';
        //     }






        //     $condOR= array_filter($class,function($c){
        //         return in_array($c,['id','name','class','deliver','origin']);
        //     },ARRAY_FILTER_USE_KEY);
        //     $sql= '';
        //     $values= $sqlOR= [];
        //     foreach($condOR as $c){
        //         [$key,$ope,$val]= $c;
        //         $sqlOR[]= "{$key}{$ope}?";
        //         $values[]= $val;
        //     }
        //     $sql+= implode(' OR ',$sqlOR);
            
        //     $condAND= array_filter($cond["and"],function($c){
        //         return in_array($c,['id','name','class','deliver','origin']);
        //     },ARRAY_FILTER_USE_KEY);
        //     $sqlAND= [];
        //     foreach($condAND as $c){
        //         [$key,$ope,$val]= $c;
        //         $sqlOR[]= "{$key}{$ope}?";
        //         $values[]= $val;
        //     }
        //     $sql+= implode(' AND ',$sqlOR);





        //     $condAND= array_map(function($c){
        //         return "$c=?";
        //     },array_keys($cond));
        //     $condition= implode(' AND ',$cond);


        //     $sql= "SELECT * FROM product_main WHERE $condition". (empty($sort)?'':"SORT BY $sort") . ($stb?'':'DESC');
        //     echo "sql= $sql";
            
        // }
        // getItemBy(['name'=>'蔓越莓果乾','c'=>'s',]);
        session_start();
        // echo "--{$_SESSION["sent"]}--<br>";
        // echo "sql= {$_SESSION["sql"]}<br>";
        // echo "param= ";
        // print_r($_SESSION["param"]);
        // echo "<br>";
        echo "cart1= {$_SESSION['test']}<br>";
        echo "cart2= ";
        print_r($_SESSION['cartItems']);
        // echo "result= {$_SESSION["result"]}<br>";
        // echo "<br>cartItems: <br>";
        // print_r($_SESSION["cartItems"]);
        // $column= ['id','name','class','deliver','origin','manufacturer','description','created_time','updated_time'];
        // $col= ["id","name"];
        // $col= implode(',',array_filter($col, fn($c)=>in_array($c,$column) ));
        // echo $col;
        // echo (empty(0)?'23':'45');
        // function get($name){
        //     if(!empty($name) && isset($_SESSION[$name])){
        //         return $_SESSION[$name];
        //     }else{
        //         return null;
        //     }
        // }
        // echo 'result= '.(get('gesgfds')===true);
    ?>

<!--JS-->
    <script src="assets/js/bootstrap5_js/popper.min.js"></script>
    <script src="assets/js/bootstrap5_js/bootstrap.min.js"></script>
    <script type="module" src="assets/js/main.js"></script>
    <script src="assets/js/sweetalert2.all.min.js"></script>
    <script>
      Swal.fire({
        title: "Login Successful!",
        icon: "success",
        showConfirmButton: false,
        timer: 1500
      });
    </script>
</body>

</html>