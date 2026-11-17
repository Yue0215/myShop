<?php
    namespace Controller\Page;

    use Support\Util;

    use Repository\MemberRepository;
    use Repository\ProductRepository;
    use Repository\NewsRepository;
    use Repository\CartRepository;

    use Model\ViewData\MemberViewData;
    use Model\ViewData\ManagerViewData;
    use Service\AuthProcessing;

    class AuthPageController{
        private MemberRepository $mr;
        private ProductRepository $pr;
        private NewsRepository $nr;
        private CartRepository $cr;
        public function __construct(MemberRepository $mr, ProductRepository $pr,NewsRepository $nr, CartRepository $cr){
            $this->mr= $mr;
            $this->pr= $pr;
            $this->nr= $nr;
            $this->cr= $cr;
        }
        public function auth(){
            $page= 'auth';
            Util::view($page,lite_navbar:true);
        }
        public function member(){
            $page= 'member';
            $data= MemberViewData::member(AuthProcessing::getId(),$this->mr,$this->pr,$this->cr);
            Util::view($page,$data);
        }
        public function manager(){
            $page= 'manager';
            if(!AuthProcessing::isManager()){
                http_response_code(403);
                exit;
            }
            $data= ManagerViewData::manager($this->mr);
            // Util::view($page,$data,lite_navbar:true);
            Util::view($page,$data);
        }
    }
?>