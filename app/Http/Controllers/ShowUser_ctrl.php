<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class ShowUser_ctrl extends Controller
{
    //
    public function show_user(){
        $data = User::latest()->paginate(5);
        return view('auth.showuser',compact('data'));
            // ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    public function edit_user_view( Request $request, $id){
        $data=User::findOrFail($id);
        return view('auth.edituser', compact('data'));
    }

    public function delet_user( Request $request, $id){
        // dd($id);
        $datauser = User::findOrFail($id);
        $datauser->delete();
        return redirect()->route('show_user')->with('succes', 'Delet User');
    }

    public function update_user(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'role_user' => 'required|in:admin,kasir,gudang,opname',
            'kode_toko' => [
                            'required_if:role_user,kasir', // WAJIB diisi jika role_user = kasir
                            'nullable',
                            'string',
                            'in:T01,T02,T03,T04,T05,T06,T07,T08,T09,T010,T011,T012,T013,T014,T015,T016,T017,T018,T019,T020'
                        ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        // dd($request->kode_toko);
        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_user = $request->role_user;
        $user->kode_toko = $request->kode_toko;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('show_user')->with('success', 'User updated successfully!');
    }

}
