<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class ClientController extends Controller implements HasMiddleware
{

    public static function middleware()
    {
        return [
            new Middleware('permission:clients index', only: ['index']),
            new Middleware('permission:clients create', only: ['create', 'store']),
            new Middleware('permission:clients edit', only: ['edit', 'update']),
            new Middleware('permission:clients delete', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // get all users
        $clients = Client::when(request('search'), fn($query) => $query->where('name', 'like', '%' . request('search') . '%'))
            ->latest()
            ->paginate(6);

        // render view
        return inertia('Clients/Index', ['clients' => $clients, 'filters' => $request->only(['search'])]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        // delete client data
        $client->delete();

        // render view
        return back();
    }
}
