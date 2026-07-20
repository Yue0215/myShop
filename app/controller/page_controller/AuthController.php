<?php
    namespace Controller\PageController;

    use Core\Database;
    use Http\Session;
    use Support\Util;
    use Model\News;
    use Model\Product;
    use Model\Member;
    use Model\ViewData;

    class AuthController{
        private Member $member;
        private Product $products;
        public function __construct(Member $member, Product $products){
            $this->member= $member;
            $this->products= $products;
        }
        public function auth(){
            if(Session::get('state')){
                $this->{Session::get('role')}();
            }else{
                $page= 'auth';
                Util::view($page,lite_navbar:true);
            }
        }
        public function member(){
            if(Session::get('state')){
                $page= 'member';
                $data= ViewData::member(Session::get('user_id'),$this->member,$this->products);
                Util::view($page,$data);
            }else{
                $page= 'auth';
                Util::view($page,lite_navbar:true);
            }
        }
        public function manager(){
           if(Session::get('state')){
                $page= 'manager';
                $data= ViewData::manager(Session::get('user_id'),$this->member,$this->products);
                Util::view($page,$data);
            }else{
                $page= 'auth';
                Util::view($page,lite_navbar:true);
            }
        }
    }
?>