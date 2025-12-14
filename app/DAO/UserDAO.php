<?php
namespace App\DAO;

use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserDAO
{
    /**
     * Get all users.
     *
     */
    public function getAll()
    {
        return User::all();
    }

    /**
     * Find a user by ID.
     *
     * @param int $id
     * @return User|null
     */
    public function findById($id)
    {
        return User::find($id);
    }

    /**
     * Create a new user record.
     *
     * @param array $data
     * @return User
     */
    public function create(array $data)
    {
        return User::create($data);
    }

    /**
     * Update an existing User record.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, array $data)
    {
        $user = User::findOrFail($id);
        $user->update($data);
        return $user;
    }

    /**
     * Delete a User record.
     *
     * @param int $id
     * @return bool|null
     */
    public function delete($id)
    {
        $user = User::findOrFail($id);
        return $user->delete();
    }
}
