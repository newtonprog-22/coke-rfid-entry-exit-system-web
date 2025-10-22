<?php

namespace App\Contracts;

interface TruckRepositoryInterface {
    function all($req);
    function find($id);
    function findByVehicleId($vehicleId);
    function getWhereInRfid($rfids);
    function create(array $data);
    function insert(array $data);
    function update($id, array $data);
    function delete($id);
}
