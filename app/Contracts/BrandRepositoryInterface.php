<?php
namespace App\Contracts;

interface BrandRepositoryInterface {
    function all($req);
    function create($data);
    function update($id, $data);
    function delete($id);
}