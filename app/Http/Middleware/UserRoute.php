<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserRoute
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $tipoUsuario = Auth::user()->tipo;

            // Default: Apenas visualizar e filtrar pontos de coleta e coletores
            if ($tipoUsuario === 'Default') {
                if (!in_array($request->route()->getName(), [
                    'pontoColeta.index', 'pontoColeta.show', 'pontoColeta.PegarPontos', 'pontoColeta.fotoPonto',
                    'coletor.index', 'coletor.show', 'coletor.fotoColetor'
                ])) {
                    return to_route('dashboard')->with('toast', [
                        'type' => 'danger',
                        'message' => 'Você não tem permissão para acessar essa funcionalidade!',
                    ]);
                }
            }

            // Ponto de Coleta: Visualizar/filtrar e editar/excluir pontos de coleta do próprio usuário
            elseif ($tipoUsuario === 'Ponto de Coleta') {
                if (!in_array($request->route()->getName(), [
                    'pontoColeta.index', 'pontoColeta.show', 'pontoColeta.PegarPontos', 'pontoColeta.fotoPonto',
                    'pontoColeta.edit', 'pontoColeta.update', 'pontoColeta.destroy',
                    'coletor.index', 'coletor.show', 'coletor.fotoColetor'
                ])) {
                    return to_route('dashboard')->with('toast', [
                        'type' => 'danger',
                        'message' => 'Você não tem permissão para acessar essa funcionalidade!',
                    ]);
                }

                // Verifica se está tentando modificar um ponto de coleta que não pertence ao usuário
                if (in_array($request->getMethod(), ['PUT', 'DELETE'])) {
                    $pontoColeta = $request->route('pontoColeta');
                    
                    if (!$pontoColeta || $pontoColeta->user_id !== Auth::user()->id) {
                        return to_route('dashboard')->with('toast', [
                            'type' => 'danger',
                            'message' => 'Você só pode modificar os pontos de coleta associados ao seu usuário!',
                        ]);
                    }
                }
            }

            // Coletor: Visualizar/filtrar e editar/excluir coletores do próprio usuário
            elseif ($tipoUsuario === 'Coletor') {
                if (!in_array($request->route()->getName(), [
                    'pontoColeta.index', 'pontoColeta.show', 'pontoColeta.PegarPontos', 'pontoColeta.fotoPonto',
                    'coletor.index', 'coletor.show', 'coletor.edit', 'coletor.update', 'coletor.destroy', 'coletor.fotoColetor'
                ])) {
                    return to_route('dashboard')->with('toast', [
                        'type' => 'danger',
                        'message' => 'Você não tem permissão para acessar essa funcionalidade!',
                    ]);
                }

                // Verifica se está tentando modificar um coletor que não pertence ao usuário
                if (in_array($request->getMethod(), ['PUT', 'DELETE'])) {
                    $coletor = $request->route('coletor');
                    
                    if (!$coletor || $coletor->user_id !== Auth::user()->id) {
                        return to_route('dashboard')->with('toast', [
                            'type' => 'danger',
                            'message' => 'Você só pode modificar os coletores associados ao seu usuário!',
                        ]);
                    }
                }
            }

            // Administrador: Acesso total
            elseif ($tipoUsuario === 'Administrador') {
                // Sem restrições
            }

            // Caso o tipo de usuário não seja reconhecido
            else {
                return to_route('dashboard')->with('toast', [
                    'type' => 'danger',
                    'message' => 'Tipo de usuário inválido!',
                ]);
            }
        }

        return $next($request);
    }
}
