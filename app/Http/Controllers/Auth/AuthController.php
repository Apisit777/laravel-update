<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\UserPermission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\Role;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Providers\RouteServiceProvider;

class AuthController extends Controller
{
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('apiByPassLogout');
    }

    public function index()
    {
        $response = Http::withHeaders([
            'app_key' => 'iBnauPU1C7-H2WXee2OkJATb'
        ])->post('https://extrassup.ssup.co.th/api/v2/apps/login', [
            'username' => '000000',
            'password' => '000000',
        ]);
        return $response->json();
    }
    public function register()
    {
        $list_position = Role::select('id', 'role_name')->get();

        // dd($list_position);
        return view('auth.register', compact('list_position'));
    }

    public function registerPost(Request $request)
    {
        DB::beginTransaction();
        try {
            $response = false;
            $response = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make(trim($request->password)),
            ]);
            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollback();
        }
        return response()->json($response);
    }
    public function login()
    {
        $list_position = Role::select('id', 'role_name')->get();
        // dd($list_position);
        return view('auth.login', compact('list_position'));
    }
    public function checkLogin(Request $request)
    {
        // $credetail = [
        //     'username' => $request->username,
        //     'password' => $request->password
        // ];

        // if (Auth::attempt($credetail)) {
        //     // return redirect('product');

        //     // $request->session()->regenerate();

        //     // return response()->json(['success' => 'Log in Success.', 'route' => 'product']);
        //     // return response()->json([['success']]);
        //     // dd($credetail);

        //     $data = Auth::user();
        //     $token = Auth::user()->createToken('productMastertoken')->plainTextToken;
        //     $data->token = $token;
        //     $role = User::select(
        //         'roles.role_name as role'
        //     )
        //     ->leftjoin('user_permissions', 'user_permissions.user_id', '=', 'users.id')
        //     ->leftjoin('roles', 'roles.id', '=', 'user_permissions.role_id')
        //     ->where('users.id', '=', Auth::user()->id)
        //     ->first();

        //     $data->role = $role;

        //     return response()->json(['status' => 'success', 'data' => $data]);
        // } else {
        //     return response(['error' => 'Check Username Or Password!'], 401);
        // }
    }

    public function apiByPassLoginUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'fail', 'message' => $validator->errors()]);
        }

        $loginUrl = 'https://extrassup.ssup.co.th/api/v2/apps/login';
        $credentials = $request->only('username', 'password');
        $setAuth = [
            'username' => $credentials['username'],
            'password' => $credentials['password'],
        ];
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'app_key' => 'KDykynkhKE-txHPL_ZGpZ59X'
        ];
        $data = Http::withHeaders($headers)->post($loginUrl, $setAuth);

        if ($data->successful()) {
            $response = $data->json();
            $user = User::select('id', 'username')
                ->where('username', $request->username)
                ->first();

            // dd([
            //     'User' => $user,
            //     // 'userRole' => $userRole,
            //     'Response' => $response['data']['roles']
            // ]);
            
            if ($user == NULL) { 
                $createUser = User::create([
                    'username' => $request->username
                ]);

                foreach ($response['data']['roles'] as $role) {
                    $namePosition = Role::select('id', 'role_name')
                        ->where('role_name', '=', $role)
                        ->first();

                    // แยก role_name ด้วย '-' เพื่อดึง brand และ branch
                    // ตัวอย่าง: "OP-2001" → brand = "OP", branch = "2001"
                    // ตัวอย่าง: "CPS-7001" → brand = "CPS", branch = "7001"
                    $parts = explode('-', $role);
                    $lastPart = end($parts); // ส่วนสุดท้ายหลัง '-'

                    // branch = 4 หลักสุดท้ายของส่วนสุดท้าย (ก่อน '-')
                    $branch = substr($lastPart, -4);

                    // brand = ส่วนแรกก่อน '-'
                    $brand = $parts[0];

                    $positionData = [
                        'role_name' => $role,
                        'brand' => $brand,
                        'branch' => $branch,
                    ];

                    // UPDATE หรือ CREATE
                    if ($namePosition) {
                        $createPosition = Role::updateOrCreate(
                            ['id' => $namePosition->id],
                            $positionData
                        );
                    } else {
                        $createPosition = Role::create($positionData);
                    }

                    // เพิ่มสิทธิ์
                    $createUserPermission = UserPermission::create([
                        'user_id' => $createUser->id,
                        'role_id' => $createPosition->id
                    ]);
                }
            }

            $userRole = UserPermission::select(
                'roles.role_name as role'
            )
            ->leftJoin('roles', 'roles.id', '=', 'user_permissions.role_id')
            ->where('user_permissions.user_id', '=', $user->id)
            ->pluck('role')
            ->toArray();
            // dd($userRole);

            if (!empty($userRole)) {
                if (count($userRole) > 1) {
                    $defaultRole = $userRole[0];
                } else {
                    $defaultRole = $userRole[0];
                }

                session(['role' => $defaultRole]);

                // dd($userRole);
                $user->setRememberToken(Str::random(60));
                // dd(1);
                $user->save();
                Auth::login($user, false);

                return response()->json(['status' => 'success', 'response' => $response, 'default_role' => $defaultRole, 'route' => '/pd_other']);

            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No roles assigned to the user'
                ], 400);
            }
        } elseif ($data->failed()) {
            $error = $data->json();
            return response()->json(['error' => $error], 401);
        } else {
            return response()->json(['error' => 'Unexpected response status', 'response' => $data->status()]);
        }
    }
    public function apiByPassLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'fail', 'message' => $validator->errors()]);
        }

        $loginUrl = 'https://extrassup.ssup.co.th/api/apps/auth/login-bypass';
        $credentials = $request->only('username');
        $setAuth = [
            'username' => $credentials['username']
        ];

        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'app_key' => 'KDykynkhKE-txHPL_ZGpZ59X'
        ];

        $data = Http::withHeaders($headers)->post($loginUrl, $setAuth);

        // dd($data);

        if ($data->successful()) {
            $response = $data->json();
            $user = User::select('id', 'username')
                ->where('username', $request->username)
                ->first();

            // dd([
            //     'User' => $user,
            //     // 'userRole' => $userRole,
            //     'Response' => $response['data']['roles']
            // ]);
            
            if ($user == NULL) { 
                $createUser = User::create([
                    'username' => $request->username
                ]);

                foreach ($response['data']['roles'] as $role) {
                    $namePosition = Role::select('id', 'role_name')
                        ->where('role_name', '=', $role)
                        ->first();

                    // แยก role_name ด้วย '-' เพื่อดึง brand และ branch
                    // ตัวอย่าง: "OP-2001" → brand = "OP", branch = "2001"
                    // ตัวอย่าง: "CPS-7001" → brand = "CPS", branch = "7001"
                    $parts = explode('-', $role);
                    $lastPart = end($parts); // ส่วนสุดท้ายหลัง '-'

                    // branch = 4 หลักสุดท้ายของส่วนสุดท้าย (ก่อน '-')
                    $branch = substr($lastPart, -4);

                    // brand = ส่วนแรกก่อน '-'
                    $brand = $parts[0];

                    $positionData = [
                        'role_name' => $role,
                        'brand' => $brand,
                        'branch' => $branch,
                    ];

                    // UPDATE หรือ CREATE
                    if ($namePosition) {
                        $createPosition = Role::updateOrCreate(
                            ['id' => $namePosition->id],
                            $positionData
                        );
                    } else {
                        $createPosition = Role::create($positionData);
                    }

                    // เพิ่มสิทธิ์
                    $createUserPermission = UserPermission::create([
                        'user_id' => $createUser->id,
                        'role_id' => $createPosition->id
                    ]);
                }
            }

            $userRole = UserPermission::select(
                'roles.role_name as role'
            )
            ->leftJoin('roles', 'roles.id', '=', 'user_permissions.role_id')
            ->where('user_permissions.user_id', '=', $user->id)
            ->pluck('role')
            ->toArray();
            // dd($userRole);

            if (!empty($userRole)) {
                if (count($userRole) > 1) {
                    $defaultRole = $userRole[0];
                } else {
                    $defaultRole = $userRole[0];
                }

                session(['role' => $defaultRole]);

                // dd($userRole);
                $user->setRememberToken(Str::random(60));
                // dd(1);
                $user->save();
                Auth::login($user, false);

                return response()->json(['status' => 'success', 'response' => $response, 'default_role' => $defaultRole, 'route' => '/pd_other']);

            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No roles assigned to the user'
                ], 400);
            }
        } elseif ($data->failed()) {
            $error = $data->json();
            return response()->json(['error' => $error], 401);
        } else {
            return response()->json(['error' => 'Unexpected response status', 'response' => $data->status()]);
        }
    }

    public function apiByPassLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function tokenExpired()
    {
        // dd(1);
        // return response()->json(['true' => true, 'route' => 'login']);
        return true;
    }
}
