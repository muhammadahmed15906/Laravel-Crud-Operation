<?php

namespace App\Http\Controllers;
use App\Models\employes;

use Illuminate\Http\Request;

class employee extends Controller
{
    function add(Request $req){
        $empdata = new employes();
        $empdata-> name = $req->input('name');
        $empdata-> email = $req->input('email');
        $empdata-> designation = $req->input('designation');
        $empdata-> salary = $req->input('salary');
        $empdata->save();
        if($empdata){
            echo "<script>alert('Data Inserted Successfully');</script>";
            return redirect('showdata');
        }
    }
    function showdata(){
        $data = employes::all();
        return view('showemploye',['employes'=> $data]);
    }
    function delete($id){
        $data = employes::destroy($id);
        if($data){
            return redirect('showdata');
        }
    }
    function edit($id){
        $data =employes::find($id);
        return view('editemploye',['employes'=> $data]);
    }
    function editsave(Request $req , $id){
        $update =employes::find($id);
        $update-> name = $req->name;
        $update-> email =$req->email;
        $update->designation =$req->designation;
        $update-> salary = $req->salary;
        $update->save();
        if($update){
            echo "<script>alert('Data Updated Successfully');</script>";
            return redirect('showdata');
        }
        return $req->input();
    }
}
