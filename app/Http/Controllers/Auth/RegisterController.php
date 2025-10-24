<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('guest');
        $this->middleware('auth');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {

        return Validator::make($data, [

            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role_user' => ['required','string', 'in:kasir,gudang,opname'],
            'kode_toko' => [
                            'required_if:role_user,kasir', // WAJIB diisi jika role_user = kasir
                            'nullable',
                            'string',
                            'in:T01,T02,T03,T04,T05,T06,T07,T08,T09,T010,T011,T012,T013,T014,T015,T016,T017,T018,T019,T020'
                        ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        // Create user TAPI tidak login otomatis
        $this->create($request->all());

        // Redirect ke login dengan pesan sukses
        // return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
        return redirect()->route('show_user')->with('success', 'Registrasi berhasil, silakan login.');
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
         $id_karyawan = 'IDKAR' . now()->format('Ymd') . Str::random(5);
            // dd($id_karyawan);
        return User::create([
            'id' =>(string) Str::uuid(), // Generate ID di sini, bukan di validator
            'name' => $data['name'],
            'id_karyawan'=>$id_karyawan,
            'email' => $data['email'],
            'role_user' => $data['role_user'],
            'kode_toko'=>$data['kode_toko']?? null,
            'password' => Hash::make($data['password']),
        ]);

    }


}
