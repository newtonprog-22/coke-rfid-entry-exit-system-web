<?php

namespace App\Http\Controllers;

use App\Http\Requests\BranchRequest;
use App\Services\BranchService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BranchController extends Controller
{
    private $branchService;
    
    function __construct(BranchService $branchService)
    {
        abort_if(auth()->user()->role !== 'Admin', 404);
        
        $this->branchService = $branchService;
    }

    function index(){
        return inertia("Branch/Index");
    }

    function all(Request $req):Response {
        return response($this->branchService->all($req));
    }

    function create(BranchRequest $req) {
        $this->branchService->create($req->validated());
        return response(null, 201);
    }

    function update($id, BranchRequest $req):Response {
        $this->branchService->update($id, $req->validated());
        return response()->noContent();
    }

    function delete($id) :Response {
        $this->branchService->delete($id);
        return response()->noContent();
    }
}
