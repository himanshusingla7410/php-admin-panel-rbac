<?php


class Validate {

    public static function email($email){

        return filter_var($email, FILTER_VALIDATE_EMAIL) ? true : false;

    }

    public static function password( $value, int $min=1, int $max=20){
        $value = trim($value);
        return strlen($value) >=  $min && strlen($value) <= $max ;
    }

    public static function string(array $strings=[], int $min=2, int $max=20)
    {
        foreach($strings as $value){
            if (strlen($value) < $min || strlen($value) > $max){
                return false;
            };
        }
        
        return true;

    }

}