<?php

namespace App\Models;



class Job
{
   public static function all(){
    return[
        ['title' => 'Software Engineer', 'salary' => 60000],
        ['title'=>'Graphic Designer', 'salary' => 50000],
       
        

   ];
   }
}
