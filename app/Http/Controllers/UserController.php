<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    private function baseUrl()
    {
        return env('URL_SERVER_API');
    }

    private function fetchData($endpoint)
    {
        $response = Http::get($this->baseUrl() . $endpoint);

        if (!$response->successful()) {
            abort(500, 'Error al consumir la API de usuarios');
        }

        return $response->json();
    }

    public function index()
    {
        $users = $this->fetchData('/users');
        return view('user.index', compact('users'));
    }

    public function show($id)
    {
        $user = $this->fetchData('/users/' . $id);
        return view('user.show', compact('user'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $response = Http::post($this->baseUrl() . '/users', $request->all());

        if (!$response->successful()) {
            return back()->withErrors(['message' => 'Error al crear usuario']);
        }

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente');
    }

    public function edit($id)
    {
        $user = $this->fetchData('/users/' . $id);
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $response = Http::put($this->baseUrl() . "/users/$id", $request->all());

        if (!$response->successful()) {
            return back()->withErrors(['message' => 'Error al actualizar usuario']);
        }

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente');
    }

    public function destroy($id)
    {
        $response = Http::delete($this->baseUrl() . "/users/$id");

        if (!$response->successful()) {
            return back()->withErrors(['message' => 'Error al eliminar usuario']);
        }

        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente');
    }
}

