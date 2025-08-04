<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($status = null, $priority = null, $due_date = null, $project_id = null, $per_page = 10)
    {
        $query = Tarea::query();

        if ($status) {
            $query->where('status', $status);
        }
        if ($priority) {
            $query->where('priority', $priority);
        }
        if ($due_date) {
            $query->where('due_date', $due_date);
        }
        if ($project_id) {
            $query->where('proyecto_id', $project_id);
        }

        $tareas = $query->select("proyecto_id", "title", "description", "status", "priority", "due_date")->paginate($per_page);
        return response()->json($tareas);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $taskValidate = $request->validate([
            'title' => 'required|string|max:100|unique:tareas,title',
            'description' => 'nullable|string',
            'proyecto_id' => 'required|exists:proyectos,id',
            'status' => 'required|in:pending,in_progress,done',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        try {
            $tareaCreate = Tarea::create($taskValidate);
            return response()->json($tareaCreate, 201);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error al crear la tarea', "message" => $th->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tarea  $tarea
     * @return \Illuminate\Http\Response
     */
    public function show(Tarea $tarea)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tarea  $tarea
     * @return \Illuminate\Http\Response
     */
    public function edit(Tarea $tarea)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tarea  $tarea
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tarea $tarea)
    {

        $tareaValidate = $request->validate([
            'title' => 'required|string|max:100|unique:tareas,title',
            'description' => 'nullable|string',
            'proyecto_id' => 'required|exists:proyectos,id',
            'status' => 'required|in:pending,in_progress,done',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        try {
            $existTask = Tarea::find($tarea->id);

            if ($existTask) {
                $tarea->update($tareaValidate);
                return response()->json($tarea, 200);
            }
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error al actualizar la tarea', "message" => $th->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tarea  $tarea
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tarea $tarea)
    {
        //
    }
}
