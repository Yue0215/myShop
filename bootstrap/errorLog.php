<?php

    use Support\Util;

    set_error_handler(function($severity,$message,$file,$line){
        $content= "[PHP ERROR]{$message} in {$file}:  {$line}";
        Util::record('system_error',$content);
    });

    set_exception_handler(function(Throwable $e){
        $content= '[UNCAUGHT]'.get_class($e).": {$e->getMessage()} in {$e->getFile()}:  {$e->getLine()}";
        Util::record('system_error',$content);
    });

    register_shutdown_function(function(){
        $error= error_get_last();
        if($error===null){
            return;
        }
        $fatalErrors= [
            E_ERROR,
            E_PARSE,
            E_CORE_ERROR,
            E_COMPILE_ERROR,
            E_USER_ERROR
        ];
        $content= "[FATAL]{$error['message']} in {$error['file']}:  {$error['line']}";
        if(in_array($error['type'],$fatalErrors,true)){
            Util::record('system_error',$content);
        }
    });
?>