<?php

namespace App\Http\Controllers;

use App\Models\RoleRequest;
use App\Services\RoleRequestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class AdminRoleRequestController extends Controller
{
    protected RoleRequestService $service;
    public function __construct(RoleRequestService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $requests = RoleRequest::with('user')->pending()->latest()->get();
        return View::make('admin.role_requests.index', ['requests' => $requests]);
    }

    public function approve(RoleRequest $roleRequest)
    {
        $this->service->approveRequest($roleRequest);
    }

    public function reject(RoleRequest $roleRequest)
    {
        $this->service->rejectRequest($roleRequest);
    }
}
