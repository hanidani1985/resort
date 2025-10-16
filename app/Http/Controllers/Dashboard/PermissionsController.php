<?php

namespace App\Http\Controllers\Dashboard;

use Auth;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;

class PermissionsController extends Controller
{
    public function index(): View
    {
        if(Auth::user()->hasPermissionTo('permission view')) {
            $permissions = Permission::orderBy('name', 'ASC')->get();
            return view('dashboard.permissions.index', ['permissions' => $permissions]);
        }
        else{
            return redirect()->back();
        }
    }

    public function create(): View
    {
        if(Auth::user()->hasPermissionTo('permission create')){
            return view('dashboard.permissions.modals.create');
        }
        else{
            return redirect()->back();
        }
    }

    public function store(Request $request)
    {
        if(Auth::user()->hasPermissionTo('permission create')){
            // !!!!! Validation !!!!!!!!!!
            $validated = $request->validate([
                'permission_name' => ['required', 'unique:permissions,name'],
            ]);
            $permission = Permission::create(['name' => $request->input('permission_name')]);
            return redirect()->route('permissions.index')->with('status', $permission->name.' - permission created!');
        }
        else{
            return redirect()->back();
        }
    }

    public function edit(string $id): View
    {
        if(Auth::user()->hasPermissionTo('permission view')){
            $permission = Permission::whereId($id)->first();
            return view('dashboard.permissions.modals.edit', ['permission' => $permission]);
        }
        else{
            return redirect()->back();
        }
    }

    public function update(Request $request, string $id)
    {
        if(Auth::user()->hasPermissionTo('permission edit')){
            $validated = $request->validate([
                'permission_name' => ['required', 'unique:permissions,name,'.$id],
            ]);
            $permission = Permission::whereId($id)->first();
            $permission->name = $request->permission_name;
            $permission->save();
            return redirect()->route('permissions.index')->with('status', $permission->name.' - permission updated!');
        }
        else{
            return redirect()->back();
        }
    }

    public function destroyWarning(string $id): View
    {
        if(Auth::user()->hasPermissionTo('permission delete')){
            $data = Permission::whereId($id)->first();
            return view('dashboard.permissions.modals.warning', ['data' => $data]);
        }
        else{
            return redirect()->back();
        }
    }

    public function destroy(string $id)
    {
        if(Auth::user()->hasPermissionTo('permission delete')){
            $permission = Permission::whereId($id)->first();
            $roles = DB::table('role_has_permissions')->where('permission_id', '=', $id)->delete();
            $permission->delete();
            return redirect()->route('permissions.index')->with('status', $permission->name.' - permission delete!');
        }
        else{
            return redirect()->back();
        }
    }

    public function setDefaults()
    {
        $permissions = [
            'role create', 'role view', 'role edit', 'role delete',
            'permission create', 'permission view', 'permission edit', 'permission delete',
            'resort create', 'resort view', 'resort edit', 'resort delete',
            'resortdata create', 'resortdata view', 'resortdata edit', 'resortdata delete',
            'user create', 'user view', 'user edit', 'user delete',
        ];
        foreach ($permissions as $permission){
            Permission::create(['name' => $permission]);
        }
    }
}
