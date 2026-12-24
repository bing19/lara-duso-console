<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    protected $table = 'domains';
    protected $fillable = ['*'];

    public static function getDomains()
    {
    	return Domain::get();
    }

    public static function getDomainColors()
    {
    	$domain = Domain::get();
    	foreach ($domain as $value) {
    		$colors[$value->slug] = $value->calsses;
    	}

    	return $colors;
    }
}
