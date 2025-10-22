<?php

namespace App\Services;

use App\Contracts\BrandRepositoryInterface;

class BranchService implements BrandRepositoryInterface{
    private $repo;

    function __construct(BrandRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    function all($req){
        return $this->repo->all($req);
    }
    function create($data){
        return $this->repo->create($data);
    }

    function update($id, $data){
        return $this->repo->update($id, $data);
    }

    function delete($id){
        return $this->repo->delete($id);
    }

}