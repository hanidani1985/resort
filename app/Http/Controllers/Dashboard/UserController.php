<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Resorts;
use Auth;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Notifications\SendNewUserPassword;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): View
    {
        if(Auth::user()->hasPermissionTo('user view')) {
            $users = User::with('resorts')->orderBy('name', 'ASC')->get();
            return view('dashboard.users.index', compact('users'));
        }
        else{
            return redirect()->back();
        }
    }

    public function create(): View
    {
        if(Auth::user()->hasPermissionTo('user create')) {
            $roles = Role::orderBy('name', 'ASC')->get();
            return view('dashboard.users.modals.create', compact('roles'));
        }
        else{
            return redirect()->back();
        }
    }

    public function store(Request $request)
    {
        if(Auth::user()->hasPermissionTo('user create')) {
            $validated = $request->validate([
                'name' => ['required', 'min:4'],
                'email' => ['required', 'unique:users,name', 'email'],
            ]);
            $randomStr = Str::random(10);
            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($randomStr),
            ]);
            if($request->role != 0){
                $user->assignRole($request->role);
            }
            $user->notify(new SendNewUserPassword($randomStr, $user));
            return redirect()->route('users.index')->with('status', $user->name . ' - user added!');
        }
        else{
            return redirect()->back();
        }
    }

    public function edit(string $id): View
    {
        if(Auth::user()->hasPermissionTo('user edit')) {
            $user = User::whereId($id)->first();
            $roles = Role::orderBy('name', 'ASC')->get();
            return view('dashboard.users.modals.edit', compact('user', 'roles'));
        }
        else{
            return redirect()->back();
        }
    }

    public function update(Request $request, string $id)
    {
        if(Auth::user()->hasPermissionTo('user edit')) {
            $validated = $request->validate([
                'name' => ['required', 'min:4'],
                'email' => ['required', 'unique:users,email,'.$id, 'email'],
            ]);
            $user = User::whereId($id)->first();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->save();
            if($request->role != 0){
                $user->syncRoles([$request->role]);
            }
            else{
                $user->removeRole($user->getRoleNames()[0]);
            }
            return redirect()->route('users.index')->with('status', $user->name . ' - user has been updated!');
        }
        else{
            return redirect()->back();
        }
    }

    public function destroyWarning(string $id): View
    {
        if(Auth::user()->hasPermissionTo('user delete')) {
            $user = User::whereId($id)->first();
            return view('dashboard.users.modals.warning', compact('user'));
        }
        else{
            return redirect()->back();
        }
    }

    public function destroy(string $id)
    {
        if(Auth::user()->hasPermissionTo('user delete')) {
            $user = User::whereId($id)->first();
            $user->removeRole($user->getRoleNames()[0]);
            //todo remove resort attachs
            //update resorts
            $rows = Resorts::whereOwnerId($id)->get();
            if(count($rows) > 0){
                foreach($rows as $row){
                    $row->owner_id = 0;
                    $row->save();
                }
            }

            $user->delete();
            return redirect()->route('users.index')->with('status', $user->name . ' - user delete!');
        }
        else{
            return redirect()->back();
        }
    }

    public function changeAdminTheme(Request $request)
    {
        $user = Auth::user();
        $user = User::whereId($user->id)->first();
        $user->admin_theme = $request->input('theme_id');
        $user->save();
    }

    public function getPasswordChange(): View
    {
        return view('dashboard.modals.password-change');
    }
}
