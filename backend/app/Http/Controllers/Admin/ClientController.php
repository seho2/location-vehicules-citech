<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class ClientController extends Controller
{
    public function index()
    {
        $clients = User::where('role', User::ROLE_CLIENT)
            ->withCount('locations')
            ->orderBy('nom')
            ->get();

        return view('admin.clients.index', compact('clients'));
    }

    public function show(User $client)
    {
        abort_unless($client->isClient(), 404);

        $client->load(['locations.vehicule']);

        return view('admin.clients.show', compact('client'));
    }
}
