<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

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
        echo "Creating a new Note";
    }

    public function editNote($id)
    {
        $id = $this->decryptId($id);
        echo "Estou editando a nota com id = $id";
    }

    public function deleteNote($id) {
        $id = $this->decryptId($id);
        echo "Estou deletando a nota com id = $id";
    }

    private function decryptId($id){
        // check if $id is encrypted
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->to('home');
        }
    }
}
