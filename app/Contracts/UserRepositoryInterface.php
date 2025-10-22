<?php

namespace App\Contracts;

interface UserRepositoryInterface {
    function all($req);
    function find($id);
    function create(array $data);
    function update($id, array $data);
    function delete($id);
}
