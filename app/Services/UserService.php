<?php

namespace App\Services;

use App\BO\UserBO;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class UserService{

    protected $userBo;

    public function __construct(UserBO $userBo)
    {
        $this->userBo = $userBo;    // Inject BO via constructor
    }

    public function create(array $data){

        DB::beginTransaction();
        try {

            $user = $this->userBo->create($data);  // passing data to the BO layer for business logic
            Cache::forget('users_list');           // after creation -> invalidating cache
            DB::commit();
            return $user;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getAll(){
        return Cache::remember('users_list', 60, function () {
            return $this->userBo->getAll();   // Fetch data from BO if cache is missing
        });
    }

    public function delete($id){

        DB::beginTransaction();
        try {
            $this->userBo->delete($id);

            // cache invalidation
            Cache::forget('users_list');
            DB::commit();

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id,$data){
        DB::beginTransaction();
        try {

            $user = $this->userBo->update($id,$data);
            Cache::forget('users_list');     // invalidating cache
            DB::commit();
            return $user;

        } catch (Exception $e) {
           DB::rollBack();
           throw $e;
        }
    }
}
