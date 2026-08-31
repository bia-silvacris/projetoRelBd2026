<?php

namespace App\Http\Controllers;

use App\Models\Projeto;
use App\Models\Secretaria;
use App\Models\Bairro;
use Illuminate\Http\Request;

class ProjetoController extends Controller
{
    public function index()
    {
        $projetos = Projeto::with('secretaria')->get();
        return view('projetos.index', compact('projetos'));
    }

    public function create()
    {
        $secretarias = Secretaria::all();
        $bairros = Bairro::all();

        $secretarias = Secretaria::all();
        return view('projetos.create', compact('secretarias', 'bairros'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'secretaria_id' => 'required'
        ]);

        Projeto::create($request->all());
        $projeto = Projeto::create($request->all());
        $projeto->bairros()->sync($request->bairros);

        return redirect()->route('projetos.index')
            ->with('success', 'Projeto cadastrado!');
    }

    public function edit(Projeto $projeto)
    {
        $secretarias = Secretaria::all();
        $bairros = Bairro::all();

        return view('projetos.edit', compact('projeto', 'secretarias', 'bairros'));
    }

    public function update(Request $request, Projeto $projeto)
    {
        $request->validate([
            'nome' => 'required',
            'secretaria_id' => 'required'
        ]);

        $projeto->update($request->all());
        $projeto->bairros()->sync($request->bairros);

        return redirect()->route('projetos.index')
            ->with('success', 'Projeto atualizado!');
    }

    public function destroy(Projeto $projeto)
    {
        $projeto->delete();

        return redirect()->route('projetos.index')
            ->with('success', 'Projeto removido!');
    }
}