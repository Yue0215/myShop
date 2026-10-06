<?php
  namespace Core;
  use Support\Util;

  class Container{
    private array $instance= [];
    public function get($class){
        if(isset($this->instance[$class])){
            return $this->instance[$class];
        }else{
            $obj= $this->build($class);
            $this->instance[$class]= $obj;
            return $obj;
        }
    }
    private function build($class){
        $rf= new \ReflectionClass($class);
        $constructor= $rf->getConstructor();
        if(!isset($constructor) || empty($constructor->getParameters())){
            return new $class();
        }else{
            $dependency= $this->findDependency($constructor);
            return new $class(...$dependency);
        }
    }
//     private function build($class)
// {
//     $start = microtime(true);
//     Util::record('test',"[Container] build START: {$class}");
//     $rf = new \ReflectionClass($class);
//     $constructor = $rf->getConstructor();
//     if (!isset($constructor) || empty($constructor->getParameters())) {
//         $obj = new $class();
//     } else {
//         $dependency = $this->findDependency($constructor);
//         $obj = new $class(...$dependency);
//     }
//     Util::record('test',
//         "[Container] build END: {$class} " .
//         round((microtime(true) - $start) * 1000, 2) .
//         " ms"
//     );
//     return $obj;
// }
    private function findDependency($constructor){
        $dependency= [];
        $param= $constructor->getParameters();
        foreach($param as $p){
            $type= ($p->getType())->getName();
            $dependency[]= $this->get($type);
        }
        return $dependency;
    }
  }
?>