<?php
    namespace Controller\Page;

    use Support\Util;

    use Repository\MemberRepository;
    use Repository\ProductRepository;
    use Repository\NewsRepository;
    use Repository\CartRepository;

    use Model\ViewData\ManagerViewData;

    class systemManagementPageController{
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
        public function systemManagement(){
            $page= 'system_management';
            $editPart= $_GET['editPart']??'member';
            $conditions= [];
            $data= [];
            switch($editPart){
                case 'member':
                    $conditions= [];
                    if(isset($_GET['status'])){
                        $conditions['status']= explode(',',$_GET['status']);
                    }
                    if(isset($_GET['sortby'])){
                        $conditions['sortby']= $_GET['sortby'];
                    }
                    $conditions['limit']= 24;
                    $data= ManagerViewData::memberManagement($this->mr,$conditions);
                    Util::record('test',json_encode($conditions));
                    break;
                case 'product':
                    if(isset($_GET['category'])){
                        $conditions['category']= $_GET['category'];
                    }
                    if(isset($_GET['shippingType'])){
                        $conditions['shippingType']= $_GET['shippingType'];
                    }
                    // if(isset($_GET['min']) || isset($_GET['max'])){
                    //     $priceRange= [($_GET['min']??0)];
                    //     if(isset($_GET['max'])) $priceRange[]= $_GET['max'];
                    //     $conditions['priceRange']= $priceRange;
                    // }
                    if(isset($_GET['minPrice']) && is_numeric($_GET['minPrice'])){
                        $conditions['minPrice']= $_GET['minPrice'];
                    }
                    if(isset($_GET['maxPrice']) && is_numeric($_GET['maxPrice'])){
                        $conditions['maxPrice']= $_GET['maxPrice'];
                    }
                    if(isset($_GET['sortby'])){
                        $conditions['sortby']= $_GET['sortby'];
                    }
                    $conditions['limit']= 40;
                    $data= ManagerViewData::productManagement($this->pr,$conditions);
                    break;
                case 'news':
                    // if(isset($_GET['category'])){
                    //     $conditions['category']= $_GET['category'];
                    // }
                    // if(isset($_GET['shippingType'])){
                    //     $conditions['shippingType']= $_GET['shippingType'];
                    // }
                    // if(isset($_GET['min']) || isset($_GET['max'])){
                    //     $priceRange= [($_GET['min']??0)];
                    //     if(isset($_GET['max'])) $priceRange[]= $_GET['max'];
                    //     $conditions['priceRange']= $priceRange;
                    // }
                    if(isset($_GET['status'])){
                        $conditions['status']= explode(',',$_GET['status']);
                    }
                    if(isset($_GET['sortby'])){
                        $conditions['sortby']= $_GET['sortby'];
                    }
                    if(isset($_GET['minDate'])){
                        $conditions['minDate']= $_GET['minDate'];
                    }
                    if(isset($_GET['maxDate'])){
                        $conditions['maxDate']= $_GET['maxDate'];
                    }
                    $conditions['limit']= 24;
                    $data= ManagerViewData::newsManagement($this->nr,$conditions);
                    break;
                case 'order':
                    // $data= ManagerViewData::orderManagement($this->nr,$conditions);

                    break;
            }
            // $data= ManagerViewData::systemManagement($_GET['editPart']??'member',$this->mr,$this->pr,$this->nr);
            // Util::view($page,$data,lite_navbar:true);
            // Util::record('test',$data);
            Util::view($page,$data,lite_navbar:true);
        }
    }
?>