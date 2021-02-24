<?php
namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Helpers\AccessControl;
use App\Http\Controllers\Controller;

use App\Models\Access;
use App\Models\Access_user;
use App\Models\Access_routes;
//use App\Models\Audits;
use App\Models\Route;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


//use App\Models\Route;
//use App\Models\Permission;
//use App\Models\Permission_role;
//use App\Models\Role;

/*
 */
class HrAccessController extends Controller{

    /**
     * call the parent construct
     */
    protected $page_count = 30;
    protected $data = array();
    public function __construct()
    {
        $this->data['i'] = setRow($this->page_count);
        $this->data['m'] = setRow($this->page_count);
        $this->data['n'] = setRow($this->page_count);
    }


    public function index(Request $request, $domain)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['title'] = 'Manage Modules';
            $this->data['routes'] = Access::paginate($this->page_count);

            return view('access.hr.hr_modules')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addAccess(Request $request, $domain)
    {

        try {

                $access = new Access();
                $access->company_id = $request->input('name');
                $access->name = $request->input('name');
                $access->slug = Str::slug($request->input('name'));
                $access->slug = Str::slug($request->input('name'));
                $access->save();

                if($access){
                    session(['success'=>'Module created!']);
                    return redirect('access');
                } else {
                    session(['error'=>'Operation Failed']);
                    return redirect('access/add');
                }

        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function editAccess(Request $request, $access_id)
    {

        try {
            $data['title'] = 'Edit Access';
            $data['access'] = $access = Access::find($access_id);


            if(isset($_POST) && !empty($_POST)){

                $access->name = $request->input('name');
                $access->slug = Str::slug($request->input('name'));
                $access->save();

                if($access){
                    session(['success'=>'Module saved!']);
                    return redirect('access');
                } else {
                    session(['error'=>'Operation Failed']);
                    return redirect('access/edit/'.$access_id);
                }

            }


            return view('admin.access.editmodule')->with($data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function assignRoutes(Request $request, $access_id)
    {

        try {

            $data['title'] = 'Assign Access to Routes';

            $data['routes'] = Route::all();
            $data['access'] = Access::find($access_id);

            if(isset($_POST) && !empty($_POST)){


                if(is_array($request->input('route_id'))){
                    foreach($request->input('route_id') as $pid){
                        $permission_check = AccessRoutes::where(['access_id'=>$access_id,'route_id'=>$pid])->first();
                        if(!$permission_check){
                            $permission = new AccessRoutes;
                            $permission->access_id = $access_id;
                            $permission->route_id = $pid;
                            $permission->save();
                        }
                    }
                }

                session(['success'=>'Role assigned successfully']);
                return redirect('access/routes/'.$access_id);
            }

            return view('admin.access.assignRoute')->with($data);
        } catch (\Exception $e){
            throw new PageException($e);
        }


    }

//    public function accessRoutes($access_id)
//    {
//
//        try {
//
//            $data['title'] = 'Module Routes';
//            $page_count = 30;
//            $data['i'] = setRow($page_count);
//            $data['routes'] = AccessRoutes::where('access_id',$access_id)->paginate($page_count);
//            $data['access'] = Access::find($access_id);
//
//            return view('admin.access.accessroutes')->with($data);
//        } catch (\Exception $e){
//            throw new PageException($e);
//        }
//    }


    public function assignRoute(Request $request, $domain, $access_id)
    {

        try {

            $this->data['title'] = 'Assign Access to Routes';

            $this->data['routes'] = Route::all();
            $this->data['access'] = Access::find($access_id);

            $this->data['access_routes'] = Access_routes::where('access_id',$access_id)->paginate($this->page_count);
//            $this->data['access'] = Access::find($access_id);


            if(isset($_POST) && !empty($_POST)){


                if(is_array($request->input('route_id'))){
                    foreach($request->input('route_id') as $pid){
                        $permission_check = Access_routes::where(['access_id'=>$access_id,'route_id'=>$pid])->first();
                        if(!$permission_check){
                            $permission = new Access_routes;
                            $permission->access_id = $access_id;
                            $permission->route_id = $pid;
                            $permission->save();
                        }
                    }
                }

                session(['success'=>'Role assigned successfully']);
                return redirect('hr/access/routes/'.$access_id);
            }

            return view('access.admin.assignRoute')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function accessRoutes(Request $request, $domain, $access_id)
    {

        try {

            $this->data['title'] = 'Module Routes';
            $this->data['routes'] = Access_routes::where('access_id',$access_id)->paginate($this->page_count);
            $this->data['access'] = Access::find($access_id);

            return view('access.admin.accessroutes')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function routes(Request $request, $domain)
    {

        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['title'] = 'Permissions Page';

            if(isset($_GET['updates']) && !empty($_GET['updates'])){
                //call update routes function
                $accessControl = new AccessControl();
                $accessControl->updateRoutes('Hr');

                session(['success'=>'Routes updated successfully!']);
                return redirect('hr/access/routes');
            }

            $this->data['routes'] = Route::paginate($this->page_count);

            return view('access.hr_routes')->with($this->data);

        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function role(Request $request, $domain)
    {

        try {

            $data['title'] = 'Manage Roles Page';

            $data['records'] = Role::paginate(10);

            return view('admin.access.roles')->with($data);
        } catch (\Exception $e){
            throw new PageException($e);
        }


    }

    public function assignperm(Request $request, $domain, $user_id)
    {
        try {

            $data['title'] = 'Assign Permissions to Role';

//        $data['routes'] = Permission::all();
            $data['access'] = Access::all();
//        $data['routes'] = Permission::all();
            $data['user'] = User::find($user_id);


            if(isset($_POST) && !empty($_POST)){


                if(is_array($request->input('access_id'))){
                    foreach($request->input('access_id') as $aid){
//                    $permission_check = Permission_role::where(['role_id'=>$role_id,'permission_id'=>$pid])->first();
                        $access_check = Access_user::where(['user_id'=>$user_id,'access_id'=>$aid])->first();
//					if(!$permission_check){
//					   $permission = new Permission_role;
//					   $permission->role_id = $role_id;
//					   $permission->permission_id = $pid;
//					   $permission->save();
//					 }
                        if(!is_object($access_check)){
                            $accessRole = new Access_user();
                            $accessRole->user_id = $user_id;
                            $accessRole->access_id = $aid;
                            $accessRole->save();
                        }
                    }
                }

                session(['success'=>'Permission assigned successfully']);
                return redirect('role/access/'.$user_id);
            }


            return view('admin.access.assignaccess')->with($data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function roleAccess(Request $request, $domain, $user_id)
    {
        try {
            $data['title'] = 'Permissions Page';

            $page_count = 30;
            $data['i'] = setRow($page_count);

            $data['routes'] = Access_user::where('user_id',$user_id)->paginate($this->page_count);
            $data['role'] = Role::find($role_id);

            return view('admin.access.role_access')->with($data);

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function editpermission(Request $request, $permission_id)
    {

        try {

            $data['title'] = 'Edit Route';

            $data['permission'] = $permission = Permission::find($permission_id);

            if(isset($_POST) && !empty($_POST)){

                $permission->name = $request->input('name');
                $permission->key = $request->input('key');
                $permission->controller = $request->input('controller');
                $permission->method = $request->input('method');
                $permission->description = $request->input('description');
                $permission->save();

                if($permission){
                    session(['success'=>'Permission modified successfully!']);
                    return redirect('permissions');
                }
            }


            return view('admin.access.editpermission')->with($data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addrole(Request $request)
    {
        try {


        } catch (\Exception $e){
            throw new PageException($e);
        }
        $data['title'] = 'Add Role';


        if(isset($_POST) && !empty($_POST)){

            $role = new Role;

            $role->name = $request->input('title');
            $role->slug = Str::slug($request->input('title'));
            $role->save();

            if($role){
                session(['success'=>'Role created successfully!']);
                return redirect('roles');
            } else {
                session(['error'=>'Operation Failed']);
                return redirect('addrole');
            }

        }


        return view('admin.access.addrole')->with($data);
    }

    public function auditlog()
    {
        $data['title'] = "Audit Log";

        $db_models = getModels(app_path().'/Models', 'App\Models');

        $data['db_models'] = [];

        if(is_array($db_models)){
            foreach ($db_models as $key){
                $log_count = Audits::where('auditable_type', $key)->count();

                $splitted = explode('\\', $key);
                $new_model = $splitted[2];

                array_push($data['db_models'], array('model'=>$new_model,'count'=>$log_count));
            }
        }

        return view('admin.access.auditlog')->with($data);
    }

    public function auditlogItems($model)
    {
        $data['title'] = ucfirst($model)." Audit Logs";
        $data['page_count'] = 30;

        $model_name = 'App\Models\\'.$model;
        $data['records'] = Audits::where('auditable_type', $model_name)
            ->orderBy('id','desc')
            ->paginate($data['page_count']);

        return view('admin.access.auditlog_items')->with($data);
    }

    public function auditlogDetails($audit_id)
    {
        $data['title'] = "Audit Details";

        $record = Audits::find($audit_id);

        $data['new_values'] = json_decode($record->new_values, true);
        $data['old_values'] = json_decode($record->old_values, true);

        $data['count'] = count($data['new_values']);

        return view('admin.access.auditlog_details')->with($data);
    }



}
