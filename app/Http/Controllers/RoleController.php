<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Traits\Base;
use App\Models\Module;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    use Base;

    public function index(Request $request){
        // authorized
        // Gate::authorize('app.role.index');

        if($request->ajax()){
            $getData = Role::with('permissions')
                ->where('slug','!=','admin')
                ->orderBy('id','asc');
            return DataTables::eloquent($getData)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if (!empty($request->search_text)) {
                        $query->where('name', 'LIKE', "%$request->search_text%");
                    }
                })
                ->addColumn('permission_count', function($row){
                    return $row->permissions->count();
                })
                ->addColumn('created_at', function($row){
                    return date('Y-m-d', strtotime($row->created_at));
                })
                // ->addColumn('bulk_check', function($row){
                //     return table_checkbox($row->id);;
                // })
                ->addColumn('action', function($row){
                    $action = '<div class="d-flex align-items-center justify-content-end">';
                    if (Gate::allows('app.role.edit')) {
                    $action .= '<a href="'.route('role.edit',$row->id).'" class="btn btn-sm btn-info edit_data ms-1"><i class="fa fa-edit"></i></a>';
                    }
                    if (Gate::allows('app.role.delete')) {
                    $action .= '<button type="button" class="btn btn-sm btn-danger delete_data ms-1" data-id="' . $row->id . '" data-name="' . $row->name . '"><i class="fa fa-trash"></i></button>';
                    }
                    $action .= '</div>';

                    return $action;
                })
                ->rawColumns(['bulk_check','status','action'])
                ->make(true);
        }

        set_page_data('Roles', 'Role List');
        $breadcrumb = ['Roles'=>''];
        return view('role.index',['breadcrumb'=>$breadcrumb]);
    }

    public function create(){
        // authorized
        Gate::authorize('app.role.create');

        set_page_data('New Role', 'New Role');
        $modules = Module::with('permissions')->get();
        $breadcrumb = ['Roles'=>route('role.index'),'New Role'=>''];
        $data = [
            'breadcrumb' => $breadcrumb,
            'modules'    => $modules
        ];
        return view('role.form',$data);
    }

    public function store(Request $request){
        // authorized
        Gate::authorize('app.role.create');

        // validate rules
        $request->validate([
            'name'         => ['required','string','max:20','unique:roles,name'],
            'permission' => ['required','array']
        ]);

        Role::create([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'created_by' => auth()->user()->name,
        ])->permissions()->sync($request->permission);

        return redirect()->route('role.index')->with('success','Role has been saved successfull.');
    }

    public function edit($id){
        // authorized
        Gate::authorize('app.role.edit');

        $role = Role::with('permissions')->findOrfail($id);
        $modules = Module::with('permissions')->get();
        set_page_data('Edit Role', 'Edit Role');
        $breadcrumb = ['Roles'=>route('role.index'),'Edit Role'=>''];
        $data = [
            'breadcrumb' => $breadcrumb,
            'modules'=>$modules,
            'role'    => $role
        ];
        return view('role.form',$data);
    }

    public function update(Request $request,$id){
        // authorized
        Gate::authorize('app.role.edit');

        // validate rules
        $request->validate([
            'name' => ['required','string','max:20','unique:roles,name,'.$id],
            'slug' => ['nullable','string','max:20','unique:roles,slug,'.$id],
            'permission' => ['required','array'],
        ]);

        $role = Role::findOrFail($id);

        $role->update([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'updated_by' => auth()->user()->name
        ]);

        $role->permissions()->sync($request->permission);

        return redirect()->route('role.index')->with('success','Role has been updated successfull.');
    }

    public function delete(Request $request){
        if ($request->ajax()) {
            if (Gate::allows('app.role.delete')) {
                $result = Role::find($request->id);
                if($result){
                    $result->delete();
                    return $this->delete_message($result);
                }else{
                    return $this->response_json('error','Data Cannot Delete',null,204);
                }
            }else{
                return $this->response_json('error','Unauthorized Block!',null,204);
            }
        }else{
            return $this->response_json('error',null,null,401);
        }
    }


}
