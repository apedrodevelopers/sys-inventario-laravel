<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Exception;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produtos = Produto::all()->toArray();

        return view("produtos.lista", ["produtos" => $produtos]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("produtos.form");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //try {
        // pegar dados
        $dados = $request->all();

        // validar
        $request->validate([
            "nome" => "required|min:3|max:100",
            "preco" => "required|numeric|min:0",
        ],);

        // salvar
        Produto::create($dados);

        // redirecionar
        return redirect("/produtos");
        //} catch (\Exception $e) {
        // return redirect("/erro");
        //var_dump($e->getMessage());
        //}
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        echo "Mostrar Detalhes de um Produto";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $produto = Produto::find($id)->toArray();

        return view("produtos.edit", ["produto" => $produto]);
    }

    public function delete(string $id)
    {
        $produto = Produto::find($id)->toArray();

        return view("produtos.apagar", ["produto" => $produto]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $dados = $request->all();

        $produto = Produto::find($id);

        // $produto->nome = $dados["nome"];
        // $produto->preco = $dados["preco"];

        // ou
        $produto->fill($dados);
        // 

        $produto->save();

        return redirect("/produtos");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produto = Produto::find($id);

        $produto->delete();

        return redirect("/produtos");
    }
}
