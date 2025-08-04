<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TasksController extends Controller
{
    public function store(Request $request)
    {
       Task::create([
        "nom_tache" => $request->nom_tache,
       ]);

       return redirect("/taches")->with("success", "Tache creee avec succes !");
    }

    public function create()
    {
        $tasks = Task::all();
        return view("taches", compact("tasks"));
    }


}
