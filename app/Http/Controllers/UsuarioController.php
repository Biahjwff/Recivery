<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();

        $tipoPesquisa = $request->input('tipoPesquisa');
        $termo = $request->input('termo');

        if ($termo && strlen($termo) > 0) {
            $query->where($tipoPesquisa, 'like', '%' . $termo . '%');
        }

        $usuarios = $query->get();

        return view('usuario.index')->with('usuarios', $usuarios);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('usuario.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $usuario = new User();

        $usuario->name = $request->input('name');

        $usuario->email = $request->input('email');

        $usuario->password = $request->input('password');

        $usuario->tipo = $request->input('tipo');

        $usuario->save();

        return redirect()->route('usuario.index')->with('toast', ['type' => 'success', 'message' => 'Usuário criado com sucesso']);
    }

    /**
     * Display the specified resource.
     */
    public function show(String $id)
    {
        $usuario = User::find($id);

        return view('usuario.show', ['usuario'=>$usuario]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        $usuario = User::find($id);

        return view('usuario.edit', ['usuario'=>$usuario]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {
        $usuario = User::find($id);

        $usuario->name = $request->input('name');

        $usuario->email = $request->input('email');

        $usuario->password = $request->input('password');

        $usuario->tipo = $request->input('tipo');

        $usuario->save();

        return redirect()->route('usuario.index')->with('toast', ['type' => 'success', 'message' => 'Usuário atualizado com sucesso']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        $usuario = User::find($id);

        $usuario->delete();

        return redirect()->route('usuario.index')->with('toast', ['type' => 'success', 'message' => 'Usuário excluído com sucesso']);
    }

}