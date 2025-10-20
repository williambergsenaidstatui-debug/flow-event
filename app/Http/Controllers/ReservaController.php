<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservaController extends Controller
    {
    public function Reserva(Request $request)
    {
        return view('Reserva');
    }

    public function salva_Reserva(Request $request)
    {
        $reserva = new Reserva();
        $reserva->nome = $request->input('nome');
        $reserva->evento = $request->input('evento');
        $reserva->local = $request->input('local');
        $reserva->valor = $request->input('valor');
        $reserva->horario = $request->input('horario');
        $reserva->save();

        return redirect('/Reserva')->with('success', 'Reserva cadastrada com sucesso!');
    }

    public function visualiza_Reserva($id)
    {
        $reserva = Reserva::find($id);

        return view('ver_reserva')->with('reserva', $reserva);
    }

    public function Reserva_alterar($id)
    {
        $reserva = Reserva::find($id);
    

        return view('altera_Reserva')->with('reserva', $reserva);
    }

    public function muda_Reserva(Request $request)
    {
        $reserva = Reserva::find($request->id);
        $reserva->nome = $request->input('nome');
        $reserva->evento = $request->input('evento');
        $reserva->local = $request->input('local');
        $reserva->valor = $request->input('valor');
        $reserva->horario = $request->input('horario');
        $reserva->save();

        
        return redirect('/reserva')->with('success', 'Reserva atualizada com sucesso!');
    }
   

    public function deletar_reserva(Request $request)
    {
        $reserva = Reserva::find($request->id);

        return view('deleta_reserva')->with('reserva', $reserva);

    }

    public function apaga_reserva($id){

        $reserva = Reserva::find($id);

        
        if ($reserva) {
            $reserva->delete();
            return redirect()->route('Reserva')->with('success', 'Reserva apagada com sucesso!');
        } else {
            return redirect()->route('Reserva')->with('error', 'Reserva não encontrada.');
        }
    }

    }

