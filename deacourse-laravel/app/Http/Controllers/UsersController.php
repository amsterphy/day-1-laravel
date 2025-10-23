<?php

namespace App\Http\Controllers;

use App\Models\Users;
use App\Models\Articles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class UsersController extends Controller
{
    public function login_form()
    {
        return view('login');
    }

    public function login_action(Request $request)
    {
        $users = Users::where('username', $request->username)->first();
        if ($users == null) {
            return redirect()->back()->with('error', 'maaf username tidak ditemukan😁');
        }
        $db_password = $users->password;
        $hashed_password = Hash::check($request->password, $db_password);

        if ($hashed_password) {
            $users->token = Str::random(20);
            $users->save();
            $request->session()->put('token', $users->token);
            return to_route('dashboard_index');
        } else {
            return redirect()->back()->with('error', 'maaf data anda tidak sesuai😢');
        }
    }

    public function dashboard_index()
    {
        if (Session::has('token')) {
            $users = Users::where('token', Session::get('token'))->first();
            $articles = Articles::get();
            return view('Dashboard/index', [
                "title" => "DASHBOARD ADMIN",
                "users" => $users,
                "articles" => $articles
            ]);
        } else {
            return redirect()->back();
        }
    }

    public function dashboard_logout(Request $request)
    {
        Users::where('token', $request->token)->update(['token' => NULL]);
        Session::pull('token');
        return to_route('login_form');
    }

    public function article_add_action(Request $request)
    {
        $created = Articles::create([
            'title' => $request->title,
            'description' => $request->description,
            'tag' => $request->tag
        ]);
        if ($created) {
            return redirect()->back()->with('message', 'artikel berhasil dibuat');
        } else {
            return redirect()->back()->with('message', 'artikel gagal dibuat');
        }
    }

    public function article_delete_action(Request $request)
    {
        Articles::find($request->id)->delete();
        return redirect()->back()->with('message', 'artikel berhasil dihapus');
    }

    public function article_edit_form($id)
    {
        if (!Session::has('token')) {
            return redirect()->route('login_form');
        }

        $users = Users::where('token', Session::get('token'))->first();
        $article = Articles::find($id);

        return view('/edit', [
            'title' => 'Edit Artikel',
            'users' => $users,
            'article' => $article
        ]);
    }

    public function article_edit_action(Request $request)
    {
        $article = Articles::find($request->id);
        $article->title = $request->title;
        $article->description = $request->description;
        $article->tag = $request->tag;
        $article->save();

        return redirect()->route('dashboard_index')->with('message', 'Artikel berhasil diperbarui!');
    }
}
