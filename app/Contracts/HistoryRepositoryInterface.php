<?php

namespace App\Contracts;

interface HistoryRepositoryInterface {
    function all($req);
    function allWithTruck($req);
    function find($id);
    function create(array $data);
    function insert(array $data);

}
