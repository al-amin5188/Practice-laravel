<?php

namespace App\Services;

use App\Repositories\Interfaces\AuthRepositoryInterface;

class AuthService
{
    protected $authRepo;

    public function __construct(AuthRepositoryInterface $authRepo)
    {
        $this->authRepo = $authRepo;
    }

    public function getAllUsers(){
        return $this->authRepo->getAll();
    }

    public function getUserById(int $id){
        return $this->authRepo->findById($id);
    }

    public function createUser(array $data){
        return $this->authRepo->store($data);
    }

    public function updateUser(int $id, array $data){
        return $this->authRepo->update($id, $data);
    }

    public function deleteUser(int $id){
        return $this->authRepo->delete($id);
    }
}