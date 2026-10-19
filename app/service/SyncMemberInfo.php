<?php
    namespace Service;

    use Http\Session;
    use Http\Cookie;
    use Service\AuthProcessing;
    use Repository\MemberRepository;

    class SyncMemberInfo{
        private MemberRepository $mr;
        public function __construct(MemberRepository $mr){
            $this->mr= $mr;
        }
        public function all($savedItemss,$cart){
            $this->savedItem($savedItems);
            $this->cart($cart);
        }
        public function savedItem($savedItems){
            if(AuthProcessing::check() && AuthProcessing::getRole()=== 'member'){
                $this->mr->updateInfo(AuthProcessing::getId(),['savedItems'=>json_encode($savedItems)]);
                AuthProcessing::extendAuth('member');
            }else{
                AuthProcessing::extendAuth('visitor');
            }
        } 
        public function cart($cart){
            if(AuthProcessing::check() && AuthProcessing::getRole()=== 'member'){
                $this->mr->updateInfoById(AuthProcessing::getId(),['cart'=>json_encode($cart)]);
                AuthProcessing::extendAuth('member');
            }else{
                AuthProcessing::extendAuth('visitor');
            }
        } 
    }
?>