<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Pages extends Controller
{
    public function admin(){
        return view('admin.admin');
    }

    public function sample(){
        return view('user.sample');
    }

    public function form(){
        return view('user.form');
    }

    public function login(){
        return view('user.login');
    }

    public function user1(){
        return view('user.user');
    }

    public function user2($id){
        return "
            <h1> @ryancarl Account </h1> 
            <a href = ' ".route('userEdit', $id)."'> Ryan Carl Account </a>
        ";
    }

    public function editUser($id){
        return view('user.edit', ['studentId' => $id, 'name' => 'AkosiDogie']);
        // return view ('user.edit', compact('id', 'name'));
    }

    public function Edit($id, $name){
        return "<h1> Edit name: " . $id . " " . $name . " <!h1>";
    }
}
