<?php

namespace App\Http\Controllers;

use App\Models\Produtor;
use Illuminate\Http\Request;

class ProdutorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produtores = Produtor::all();
        return view('produtores/index')->with('produtores', $produtores);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Produtor::create([
            'nome' => $request->nome,
            'CPF' => $request->cpf,
            'dataNascimento' => $request->dataNascimento,
            'sexo' => $request->sexo,
            'email' => $request->email,
            'telefone' => $request->telefone,
            'logradouro' => $request->logradouro,
            'numero' => $request->numero,
            'bairro' => $request->bairro,
            'cidade' => $request->cidade,
            'estado' => $request->estado,
            'cep' => $request->cep,
            'login' => $request->login,
            'senha' => $request->senha,
            'produtor_status' => $request->has('ativo') ? 1 : 0
        ]);

        return redirect()->route('produtores.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produtores = Produtor::find($id);
        return view('produtores/show')->with('produtores', $produtores);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produtor = Produtor::findOrFail($id);

        $produtor->update([
            'nome' => $request->nome,
            'CPF' => $request->CPF,
            'dataNascimento' => $request->dataNascimento,
            'sexo' => $request->sexo,
            'email' => $request->email,
            'telefone' => $request->telefone,
            'logradouro' => $request->logradouro,
            'numero' => $request->numero,
            'bairro' => $request->bairro,
            'cidade' => $request->cidade,
            'estado' => $request->estado,
            'cep' => $request->cep,
            'login' => $request->login,
            'senha' => $request->senha,
            'produtor_status' => $request->produtor_status,
        ]);

        return redirect()->route('produtores.index')
            ->with('success', 'Produtor atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produtor = Produtor::findOrFail($id);
        $produtor->delete();
        return redirect()->route('produtores.index');
    }
}
