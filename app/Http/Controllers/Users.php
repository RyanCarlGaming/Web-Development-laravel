<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class Users extends Controller
{
    public function add(Request $request) {
        Log::info('====Form====');

        $first_name = $request->input('first_name');
        $last_name = $request->input('last_name');
        $middle_name = $request->input('middle_name');
        $birth_date = $request->input('birth_date');
        $email_addr = $request->input('email');
        $status = $request->input('status');
        

        DB::table('web_dev.users')->insert([
            "first_name" => $first_name,
            "last_name" => $last_name,
            "middle_name" => $middle_name,
            "birth_date" => $birth_date,
            "email_addr" => $email_addr,
            "created_at" => date('Y-m-d H:i:s'),
            "status_id" => $status

        ]);
        //dd($request);
        //$result = DB::table('users')->get();
        //return $result;
        //return view('user.create');

        //Validation

        return redirect() -> route('users.list');
         
    }

    public function usersView(Request $request) {
        //$users = DB::table('web_dev.users') -> get();
        $users = User::with('status') -> get();
        return view('user.list', compact('users'));
    }

}
