<?php

namespace App;

use DB;
use Illuminate\Database\Eloquent\Model;

class Visits extends Model
{
    protected $table = 'visitors';
    protected $fillable = ['*'];

    public static function countVisits()
    {
    	return Visits::count(DB::raw('DISTINCT ip'));
    }

    public static function visitsThisWeek()
    {
    	$days = [];
    	$days[] = Visits::whereDate('created_at', \Carbon\Carbon::today())->count();
    	for ($i=1; $i < 7; $i++) { 
    		$days[] = Visits::whereDate('created_at', \Carbon\Carbon::now()->addDay(-$i))->count();
    	}
    	$days = array_reverse($days);
    	return '[' . implode(",",$days) . ']';
    }

    public static function ordersThisWeek()
    {
    	$days = [];
    	$days[] = Order::whereDate('created_at', \Carbon\Carbon::today())->count();
    	for ($i=1; $i < 7; $i++) { 
    		$days[] = Order::whereDate('created_at', \Carbon\Carbon::now()->addDay(-$i))->count();
    	}
    	$days = array_reverse($days);
    	return '[' . implode(",",$days) . ']';
    }

    public static function labelsThisWeek()
    {
    	$days = [];
    	$days[] = "`" . \Carbon\Carbon::today()->format('d/m') . "`";
    	for ($i=1; $i < 7; $i++) { 
    		$days[] = "`" . \Carbon\Carbon::now()->addDay(-$i)->format('d/m') . "`";
    	}
    	$days = array_reverse($days);
    	return '[' . implode(",",$days) . ']';
    }

}

