<?php
    namespace Controller\Page;

    use Support\Util;
    use Repository\CartRepository;
    use Model\ViewData\CartViewData;

    class CartPageController{
        private CartRepository $cr;
        public function __construct(CartRepository $cr){
            $this->cr= $cr;
        }
        public function index(){
            $page= 'cart';
            $data= CartViewData::cart($this->cr);
            Util::view($page,$data);
        }
        public function orderCheck(){
            $page= 'order_check';
            $data= CartViewData::cart($this->cr);
            Util::view($page,$data);
        }
    }
?>