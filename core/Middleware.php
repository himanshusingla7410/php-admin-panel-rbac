<?php

class Middleware {

    protected static $cont = [
        'auth' => Auth::class,
    ];

    public static function handle($middleware){
        if(!$middleware){
            return;
        }
        
        if( !array_key_exists($middleware,self::$cont)){
            throw new Exception("Middleware {$middleware} not found !");
        }

        return (new self::$cont[$middleware])->handle() ? $middleware : "";
    }



}