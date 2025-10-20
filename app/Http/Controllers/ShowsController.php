<?php

namespace App\Http\Controllers;

use App\Models\shows;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShowsController extends Controller
{
    public function shows(Request $request)
    {
        return view('shows');
    }

   public function salva_shows(Request $request)
{
    $shows = new shows();
    $shows->nomeimg = $request->input('nomeimg');
    $shows->evento = $request->input('evento');
    $shows->local = $request->input('local');
    $shows->endereco = $request->input('endereco');
    $shows->data = $request->input('data');
    $shows->horario = $request->input('horario');
    $shows->entrada = $request->input('entrada');
    $shows->save();

    return redirect('/shows')->with('success', 'Show cadastrado com sucesso!');
}
    public function visualiza_shows($id)
    {
        $shows = shows::find($id);
        return view('shows')->with('shows', $shows);
    }

    public function shows_alterar($id)
    {
        $shows = shows::find($id);
        return view('alterar_shows')->with('shows', $shows);
    }

    public function muda_shows(Request $request)
    {
        $shows = shows::find($request->id);
        $shows->nome = $request->input('nome');
        $shows->evento = $request->input('evento');
        $shows->local = $request->input('local');
        $shows->valor = $request->input('valor');
        $shows->horario = $request->input('horario');
        $shows->save();

        return redirect('/shows')->with('success', 'Show atualizado com sucesso!');
    }

    public function deletar_shows($id)
    {
        $shows = shows::find($id);
        return view('shows')->with('shows', $shows);
    }

    public function apaga_shows($id)
    {
        $shows = shows::find($id);
        
        if ($shows) {
            $shows->delete();
            return redirect('/shows')->with('success', 'Show apagado com sucesso!');
        } else {
            return redirect('/shows')->with('error', 'Show não encontrado.');
        }
    }

    public function ver_home(Request $request)
    {

        $shows = shows::get()->all();
        return view('home')->with('shows', $shows);
        
    }
}