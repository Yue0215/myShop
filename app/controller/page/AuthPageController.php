<?php
    namespace Controller\Page;

    use Core\Database;
    use Http\Session;
    use Support\Util;
    use Model\News;
    use Model\Product;
    use Model\Member;
    use Model\ViewData\MemberViewData;
    use Model\ViewData\ManagerViewData;

    class AuthPageController{
        private Member $member;
        private Product $products;
        public function __construct(Member $member, Product $products){
            $this->member= $member;
            $this->products= $products;
        }
        public function auth(){
            if(Session::get('status')){
                $this->{Session::get('role')}();
            }else{
                $page= 'auth';
                Util::view($page,lite_navbar:true);
            }
        }
        public function member(){
            if(Session::get('status')){
                $page= 'member';
                $data= MemberViewData::member(Session::get('user_id'),$this->member,$this->products);
                Util::view($page,$data);
            }else{
                $page= 'auth';
                Util::view($page,lite_navbar:true);
            }
        }
        public function manager(){
           if(Session::get('status')){
                $page= 'manager';
                $data= ManagerViewData::manager($this->member,$this->products);
                Util::view($page,$data,lite_navbar:true);
            }else{
                $page= 'auth';
                Util::view($page,lite_navbar:true);
            }
        }
    }
?>