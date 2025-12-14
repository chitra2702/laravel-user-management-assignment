<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Exception;
use App\Services\UserService;
use Illuminate\Http\Client\ResponseSequence;

class UserController extends Controller
{
    protected $userService;
    public function __construct(UserService $userService)
    {
        $this->userService = $userService; // Inject UserService via constructor
    }

    // create user
    public function create(StoreUserRequest $request){

        try {
           $user = $this->userService->create($request->validated());
           return response()->json(['msg'=>'Inserted Succesfully','data' =>$user ],200);

        } catch (Exception $e) {
            return response()->json(['msg'=>$e->getMessage()],500);
        }

    }

    // Get all users
    public function get_user(){
        $users = $this->userService->getAll();
        return response()->json(['data' => $users ], 200);
    }

    // Delete User by ID
    public function delete($id){
        $this->userService->delete($id);
        return response()->json(['msg' => 'User deleted Successfully!'], 200);
    }

    // update existing user
    public function update(UpdateUserRequest $request,$id){

        try{
            $user = $this->userService->update($id,$request->validated());
            return response()->json(['msg'=>"Successfully Updated!",'data'=>$user],200);
        }catch(Exception $e){
            return response()->json(['msg'=>$e->getMessage()],500);
        }

    }
}
