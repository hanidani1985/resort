<?php

namespace App\Http\Controllers\Dashboard;

use Auth;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;

class RolesController extends Controller
{
    public function index(): View
    {
        if(Auth::user()->hasPermissionTo('role view')) {
            $roles = Role::orderBy('name', 'ASC')->get();
            return view('dashboard.roles.index', ['roles' => $roles]);
        }
        else{
            return redirect()->back();
        }
    }

    public function create(): View
    {
        if(Auth::user()->hasPermissionTo('role create')){
            return view('dashboard.roles.modals.create');
        }
        else{
            return redirect()->back();
        }
    }

    public function store(Request $request)
    {
        if(Auth::user()->hasPermissionTo('role create')) {
            // !!!!! Validation !!!!!!!!!!
            $validated = $request->validate([
                'role_name' => ['required', 'unique:roles,name'],
            ]);
            $role = Role::create(['name' => $request->input('role_name')]);
            return redirect()->route('roles.index')->with('status', $role->name . ' - role created!');
        }
        else{
            return redirect()->back();
        }
    }

    public function show(string $id): View
    {
        if(Auth::user()->hasPermissionTo('role view')) {
            $data = Role::whereId($id)->first();
            return view('dashboard.roles.modals.show', ['data' => $data]);
        }
        else{
            return redirect()->back();
        }
    }

    public function edit(string $id): View
    {
        if(Auth::user()->hasPermissionTo('role view')) {
            $role = Role::whereId($id)->first();
            $permissions = Permission::orderBy('name', 'ASC')->get();
            return view('dashboard.roles.modals.edit', ['role' => $role, 'permissions' => $permissions]);
        }
        else{
            return redirect()->back();
        }
    }

    public function update(Request $request, string $id)
    {
        if(Auth::user()->hasPermissionTo('role edit')) {
            // Rename role
            if ($request->edit_type == 1) {
                $validated = $request->validate([
                    'role_name' => ['required', 'unique:roles,name,' . $id],

                ]);
                $role = Role::whereId($id)->first();
                $role->name = $request->role_name;
                $role->save();
                return redirect()->route('roles.index')->with('status', $role->name . ' - role updated!');
            }
            // Edit permisiions
            if ($request->edit_type == 2) {
                $role = Role::whereId($id)->first();
                $role->syncPermissions([$request->added_permissions]);
                return redirect()->route('roles.index')->with('status', $role->name . ' - role permissions updated!');
            }
        }
        else{
            return redirect()->back();
        }
    }

    public function destroyWarning(string $id): View
    {
        if(Auth::user()->hasPermissionTo('role delete')) {
            $data = Role::whereId($id)->first();
            return view('dashboard.roles.modals.warning', ['data' => $data]);
        }
        else{
            return redirect()->back();
        }
    }

    public function destroy(string $id)
    {
        if(Auth::user()->hasPermissionTo('role delete')) {
            $role = Role::whereId($id)->first();
            $role->syncPermissions([]);
            $users = User::role($role->name)->get();
            if (count($users) > 0) {
                foreach ($users as $user) {
                    $user->removeRole('writer');
                }
            }
            $role->delete();
            return redirect()->route('roles.index')->with('status', $role->name . ' - role delete!');
        }
        else{
            return redirect()->back();
        }
    }

    public function setDefaults()
    {
        $roles = [
            'Developer', 'Admin', 'Manager', 'Owner'
        ];
        foreach ($roles as $role){
            Role::create(['name' => $role]);
        }
    }

    public function setDeveloper()
    {
        $user = User::whereId(1)->first();
        $role = Role::whereName('Developer')->first();
        $permissions = Permission::orderBy('name', 'ASC')->get();
        $permArray = [];
        foreach($permissions as $permission){
            array_push($permArray, $permission->name);
        }
        $permArray = array_values($permArray);
        $role->syncPermissions([$permArray]);
        $user->syncRoles([$role->name]);
    }
}
