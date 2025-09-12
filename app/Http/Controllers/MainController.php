<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Operations;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        // load user notes
        $id = session('user.id');
        $notes = User::find($id)->notes()->get()->toArray();

        // show home view
        return view('home', ['notes' => $notes]);
    }
    public function newNote()
    {
        // show me note
        return view('new_note');
    }

    public function newNoteSubmit(Request $request){
        echo 'Im creating a new note';
    }

    public function editNote($id)
    {
        $id = Operations::decryptId($id);
        echo "Estou editando a nota com id = $id";
    }

    public function deleteNote($id) {
        $id = Operations::decryptId($id);
        echo "Estou deletando a nota com id = $id";
    }

}
