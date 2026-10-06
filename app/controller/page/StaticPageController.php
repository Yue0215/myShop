<?php
    namespace Controller\Page;

    use Support\Util;

    class StaticPageController{

        public function shoppingNotes(){
           $this->loadPage('shopping_notes');
        }
        public function aboutUs(){
           $this->loadPage('about_us');
        }

        private function loadPage($page){
            Util::view($page);
        }
    }
?>