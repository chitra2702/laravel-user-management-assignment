<?php

namespace App\BO;
use App\DAO\UserDAO;
use Illuminate\Support\Facades\Hash;

class UserBO
{

    protected $userDao;

    public function __construct(UserDAO $userDao)
    {
        $this->userDao = $userDao;
    }

    public function create(array $data){
        $data['password'] = Hash::make($data['password']);
        return $this->userDao->create($data); // Calling DOA for saving user.
    }

    public function getAll(){
        return $this->userDao->getAll();
    }

    public function delete($id){
        return $this->userDao->delete($id);
    }

    public function update($id,$data){

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);    // if no password is updated during updation
        }
        return $this->userDao->update($id,$data);
    }
}
