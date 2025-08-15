<?php

namespace App\Http\Controllers;

use App\Models\Coletor;
use App\Models\Residuo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class ColetorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Coletor::query();

        $tipoPesquisa = $request->input('tipoPesquisa');
        $termo = $request->input('termo');

        if ($termo && strlen($termo) > 0) {
            switch ($tipoPesquisa) {
                case 'email':
                    $query->whereHas('user', function ($q) use ($termo) {
                        $q->where('email', 'like', '%' . $termo . '%');
                    });
                    break;

                case 'residuo':
                    $query->whereHas('residuos', function ($q) use ($termo) {
                        $q->where('descricao', 'like', '%' . $termo . '%');
                    });
                    break;

                default: 
                    $query->where($tipoPesquisa, 'like', '%' . $termo . '%');
                    break;
            }
        }

        $coletores = $query->get();

        return view('coletor.index')->with('coletores', $coletores);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $residuos = Residuo::all();

        return view('coletor.create', ['residuos'=>$residuos]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $coletor = new Coletor();

        $coletor->nome = $request->input('nome');
        $coletor->telefone = $request->input('telefone');
        $coletor->detalhes = $request->input('detalhes');
        $coletor->user_id = auth()->id();

        $foto = $request->file("foto");
        if($foto != null){
            try {            
                $coletor->save();
                
                $arquivo = $coletor->id . $coletor->nome .'.'. $foto->getClientOriginalExtension();
                $caminho = $foto->storeAs("public/coletores", $arquivo);
                
                $coletor->foto = str_replace("public/", "", $caminho);
            } catch (\Exception $e) {
                return to_route('coletor.index')->with('toast', ['type' => 'warning', 'message' => 'Erro Inesperado ('.$e->getMessage().")"]);
            }
        }
        $coletor->save();

        $residuos = $request->input('residuo_id');

        if (!empty($residuos)) {
            try {
                $coletor->residuos()->attach($residuos);
            } catch (\Exception $e) {
                return to_route('coletor.index')->with('toast', [
                    'type' => 'warning',
                    'message' => 'Erro ao associar resíduos (' . $e->getMessage() . ')'
                ]);
            }
        }


        return redirect()->route('coletor.index')->with('toast', ['type' => 'success', 'message' => 'Coletor criado com sucesso']);
    }

    /**
     * Display the specified resource.
     */
    public function show(String $id)
    {
        $coletor = Coletor::find($id);

        return view('coletor.show', ['coletor'=>$coletor]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        $coletor = Coletor::find($id);
        $residuos = Residuo::all();

        return view('coletor.edit', ['coletor'=>$coletor, 'residuos'=>$residuos]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {
        $coletor = Coletor::find($id);
        
        $coletor->nome = $request->input('nome');
        $coletor->telefone = $request->input('telefone');
        $coletor->detalhes = $request->input('detalhes');
        
        $novaFoto = $request->file('foto');
        if ($novaFoto != null) {
            if ($coletor->foto && Storage::exists("public/" . $coletor->foto)) {
                Storage::delete("public/" . $coletor->foto);
            }
            
            $arquivo = $coletor->id . $coletor->nome . '.' . $novaFoto->getClientOriginalExtension();
            $caminho = $novaFoto->storeAs("public/coletores", $arquivo);

            $coletor->foto = str_replace("public/", "", $caminho);
        }
        
        $residuos = $request->input('residuo_id');       
        $coletor->residuos()->sync($residuos);

        $coletor->save();

        return redirect()->route('coletor.index')->with('toast', ['type' => 'success', 'message' => 'Coletor atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        $coletor = Coletor::find($id);

        $coletor->delete();

        return redirect()->route('coletor.index')->with('toast', ['type' => 'success', 'message' => 'Coletor excluído com sucesso']);
    }

    public function foto($id)
    {
        $coletor = Coletor::find($id);
    
        if (!$coletor || !$coletor->foto) {
            abort(404); 
        }
    
        $caminho = storage_path('app/public/' . $coletor->foto);
    
        if (!file_exists($caminho)) {
            abort(404); 
        }
    
        return response()->file($caminho);
    }
}
