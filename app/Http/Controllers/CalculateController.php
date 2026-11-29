<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CalculateController extends Controller
{
    public function index() {
        Log::info('=====inside index=====');
        return view('user.simpleForm');
    }

    public function compute(Request $request) {
        Log::info('====Inside Form===');
        $first = $request->input('first_number');
        Log::info('First Number: '.$first);
        //dd($first);
        $second = $request->input('second_number');
        Log::info('Second Number: '.$second);

        Log::info('====Outside Form====');
        Log::info('====Computation====');

        $sum = $this->addition($first, $second);
        Log::info('Sum ='.$sum);
        //dd($first);
        $product = $this->product($first, $second);
        Log::info('Product ='.$product);
        $division = $this->division($first, $second);
        Log::info('Divide ='.$division);
        $times = $this->times($first, $second);
        Log::info('Multiply ='.$times);

        Log::info('====End====');
        return view('user.compute', compact('sum', 'product', 'division', 'times'));
    }

    private function addition($first, $second){
        Log::info($first . ' + ' . $second);
        return $first + $second;
    }

    private function product($first, $second){
        Log::info($first . ' - ' . $second);
        return $first - $second;
    }

    private function division($first, $second){
        Log::info($first . ' / ' . $second);
        return $first / $second;
    }

    private function times($first, $second){
        Log::info($first . ' * ' . $second);
        return $first * $second;
    }
    
}
