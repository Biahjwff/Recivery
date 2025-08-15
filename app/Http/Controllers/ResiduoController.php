<?php

namespace App\Http\Controllers;

use App\Models\Residuo;
use Illuminate\Http\Request;

class ResiduoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Residuo::query();

        $termo = $request->input('termo');

        if ($termo && strlen($termo) > 0) {
            $query->where('descricao', 'like', '%' . $termo . '%');      
        }

        $residuos = $query->get();

        return view('residuo.index')->with('residuos', $residuos);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('residuo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $residuo = new Residuo();

        $residuo->descricao = $request->input('descricao');

        $residuo->save();

        return redirect()->route('residuo.index')->with('toast', ['type' => 'success', 'message' => 'Resíduo criado com sucesso']);
    }

    /**
     * Display the specified resource.
     */
    public function show(String $id)
    {
        $residuo = Residuo::find($id);

        return view('residuo.show', ['residuo'=>$residuo]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        $residuo = Residuo::find($id);

        return view('residuo.edit', ['residuo'=>$residuo]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {
        $residuo = Residuo::find($id);

        $residuo->descricao = $request->input('descricao');

        $residuo->save();

        return redirect()->route('residuo.index')->with('toast', ['type' => 'success', 'message' => 'Resíduo atualizado com sucesso']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        $residuo = Residuo::find($id);

        $residuo->delete();

        return redirect()->route('residuo.index')->with('toast', ['type' => 'success', 'message' => 'Resíduo excluído com sucesso']);
    }
}
