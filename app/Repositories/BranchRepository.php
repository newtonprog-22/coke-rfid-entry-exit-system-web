<?php

namespace App\Repositories;

use App\Models\Branch;

class BranchRepository {

    private Branch $model;

    public function __construct(Branch $model) {
        $this->model = $model;
    }

    public function all($req) {
        return $this->model
            ->where(function ($q) use($req){
                if (!$req['search']) return;

                $search = "%" . $req['search'] . "%";
                $q->where('name', 'like', $search);
            })
            ->paginate($req['page_size'] ?? 10);
    }

    public function find($id) {
        return $this->model->findOrFail($id);
    }

    public function create(array $data) {
        return $this->model->create($data);
    }

    public function update($id, array $data) {
        $branch = $this->find($id);
        $branch->update($data);
        return $branch;
    }

    public function delete($id) {
        $branch = $this->find($id);
        return $branch->delete();
    }
}
