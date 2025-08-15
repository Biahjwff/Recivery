<?php

namespace App\Http\Controllers;

use App\Models\PontoColeta;
use App\Models\Residuo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class PontoColetaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PontoColeta::query();

        $tipoPesquisa = $request->input('tipoPesquisa');
        $termo = $request->input('termo');

        if ($termo && strlen($termo) > 0) {
            switch ($tipoPesquisa) {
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

        $pontosColeta = $query->get();

        // Adicionar uma flag para identificar se uma pesquisa foi realizada
        $pesquisaRealizada = $termo && strlen($termo) > 0;

        return view('pontoColeta.index', [
            'pontosColeta' => $pontosColeta,
            'pesquisaRealizada' => $pesquisaRealizada
        ]);
    }

 
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {   
        $residuos = Residuo::all();

        return view('pontoColeta.create', ['residuos'=>$residuos]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $pontoColeta = new PontoColeta();

        $pontoColeta->nome = $request->input('nome');
        $pontoColeta->detalhes = $request->input('detalhes');
        $pontoColeta->latitude = $request->input('latitude');
        $pontoColeta->longitude = $request->input('longitude');
        $pontoColeta->user_id = auth()->id();
        
        $foto = $request->file("foto");
        if($foto != null){
            try {            
                $pontoColeta->save();
                
                $arquivo = $pontoColeta->latitude . $pontoColeta->longitude .'.'. $foto->getClientOriginalExtension();
                $caminho = $foto->storeAs("public/pontoColetas", $arquivo);
                
                $pontoColeta->foto = str_replace("public/", "", $caminho);
            } catch (\Exception $e) {
                return to_route('pontoColeta.index')->with('toast', ['type' => 'warning', 'message' => 'Erro Inesperado ('.$e->getMessage().")"]);
            }
        }

        $pontoColeta->save();

        $residuos = $request->input('residuo_id');

        if (!empty($residuos)) {
            try {
                $pontoColeta->residuos()->attach($residuos);
            } catch (\Exception $e) {
                return to_route('pontoColeta.index')->with('toast', [
                    'type' => 'warning',
                    'message' => 'Erro ao associar resíduos (' . $e->getMessage() . ')'
                ]);
            }
        }

        return redirect()->route('pontoColeta.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(String $id)
    {
        $pontoColeta = PontoColeta::find($id);

        return view('pontoColeta.show', ['pontoColeta'=>$pontoColeta]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        $pontoColeta = PontoColeta::find($id);
        $residuos = Residuo::all();

        return view('pontoColeta.edit', ['pontoColeta'=>$pontoColeta, 'residuos'=>$residuos]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {
        $pontoColeta = PontoColeta::find($id);
    
        $pontoColeta->nome = $request->input('nome');
        $pontoColeta->detalhes = $request->input('detalhes');
        $pontoColeta->latitude = $request->input('latitude');
        $pontoColeta->longitude = $request->input('longitude'); 
        
        $novaFoto = $request->file('foto');
        if ($novaFoto != null) {        
            if ($pontoColeta->foto && Storage::exists("public/" . $pontoColeta->foto)) {
                Storage::delete("public/" . $pontoColeta->foto);
            }
            $arquivo = $pontoColeta->latitude . $pontoColeta->longitude . '.' . $novaFoto->getClientOriginalExtension();
            $caminho = $novaFoto->storeAs("public/pontoColetas", $arquivo);

            $pontoColeta->foto = str_replace("public/", "", $caminho);
        }
        $residuos = $request->input('residuo_id'); 
        $pontoColeta->residuos()->sync($residuos);
        
        $pontoColeta->save();

        return redirect()->route('pontoColeta.index')->with('toast', ['type' => 'success', 'message' => 'Ponto de Coleta atualizado com sucesso!']);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        $pontoColeta = PontoColeta::find($id);
        
        $pontoColeta->delete();

        return redirect()->route('pontoColeta.index')->with('toast', ['type' => 'success', 'message' => 'Ponto de Coleta deletado com sucesso!']);
    }

    public function pegarPontos()
    {    
        $pontos = PontoColeta::all();

        return response()->json($pontos);
    }

    public function foto($id)
    {
        $pontoColeta = PontoColeta::find($id);
    
        if (!$pontoColeta || !$pontoColeta->foto) {
            abort(404); 
        }
    
        $caminho = storage_path('app/public/' . $pontoColeta->foto);
    
        if (!file_exists($caminho)) {
            abort(404); 
        }
    
        return response()->file($caminho);
    }
}
