<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ArticulosController extends Controller
{
    //
    public function showArticulos(){
        $id = 1;
        $username = "MrSpaxe";
        $articles = ["articulo1", "articulo2", "articulo3"];
        return view('articulos.articulos',compact('articles','id','username'));
    }
    public function showAllArticulos(){
        $id = 1;
        $username = "MrSpaxe";
        $articles = Article::all();
        return view('articulos.articulos',compact('articles','id','username'));
    }
    public function index(){
        if(Auth::check()){
            $articles = Article::where('user_id', Auth::id())->get();
        }else{
            $articles = Article::all();
        }
        return view('articulos.index',compact('articles'));
    }
    public function show($id){
        $product = Article::where('id',$id)->first();
        $user = User::where('id',$product->user_id)->first();
        return view('articulos.show',compact('product','user'));
    }
    public function crear(){
        return view('articulos.create');
    }
    public function store(Request $request){
        $articulo = new Article;
        $user = Auth::user();
        $articulo->title = $request->input('name');
        $articulo->body = $request->input('description');
        $articulo->date = now();
        $articulo->user_id = $user->id;
        $articulo->save();
        return redirect('/articulos/index');
    }
    public function destroy($id){
        $articulo = Article::findOrFail($id);
        $articulo->delete();
        return redirect()->route('articulos.index')->with('success', '✅ Artículo borrado con éxito.');
    }
    public function edit($id){
        $article = Article::findOrFail($id);
        if (Gate::denies('update-article', $article)) {
            abort(403, 'No tienes permiso para editar este artículo.');
        }
        return view('articulos.create', compact('article'));
    }
    public function update(Request $request,$id){
        $article = Article::findOrFail($id);
        if (Gate::denies('update-article', $article)) {
            abort(403, 'No tienes permiso para modificar este artículo.');
        }
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
        ]);
        $article->title = $request->input('name');
        $article->body = $request->input('description');
        $article->update();
        return redirect()->route('articulos.index')->with('success', 'Artículo actualizado con éxito.');
    }

}
