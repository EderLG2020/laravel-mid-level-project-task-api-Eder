<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Exception;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($per_page = 10)
    {
        $proyectos = Proyecto::with('tareas')->paginate($per_page);
        return response()->json($proyectos);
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
        $proyectoValidate = $request->validate([
            'name' => 'required|string|max:100|unique:proyectos,name',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'tareas' => 'nullable|array',
            'tareas.*.title' => 'nullable|string|max:255',
            'tareas.*.description' => 'nullable|string',
            'tareas.*.status' => 'nullable|in:pending,in_progress,done',
            'tareas.*.priority' => 'nullable|in:low,medium,high',
            'tareas.*.due_date' => 'nullable|date',
        ]);

        // DB::beginTransaction();

        try {
            $proyecto = Proyecto::create($proyectoValidate);

            if (isset($proyectoValidate['tareas']) && is_array($proyectoValidate['tareas'])) {
                foreach ($proyectoValidate['tareas'] as $tareaData) {
                    $tareaData['id'] = $proyecto->id;
                    $tareaData['title'] = $tareaData['title'] ?? '';
                    $tareaData['description'] = $tareaData['description'] ?? '';
                    $tareaData['status'] = $tareaData['status'] ?? '';
                    $tareaData['priority'] = $tareaData['priority'] ?? '';
                    $tareaData['due_date'] = $tareaData['due_date'] ?? '';
                    $proyecto->tareas()->create($tareaData);
                }
            }
            return response()->json([
                'message' => 'Proyecto y tareas creados exitosamente',
                'data' => $proyecto,
            ], 201);

            // DB::commit();
        } catch (Exception $th) {
            // DB::rollBack();
            return response()->json([
                'message' => 'Error al crear el proyecto',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Proyecto  $proyecto
     * @return \Illuminate\Http\Response
     */
    public function show($idProyecto)
    {
        $proyecto = Proyecto::with('tareas')->find($idProyecto);
        if (!$proyecto) {
            return response()->json([
                'message' => 'Proyecto no encontrado',
            ], 404);
        }
        return response()->json($proyecto);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Proyecto  $proyecto
     * @return \Illuminate\Http\Response
     */
    public function edit(Proyecto $proyecto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Proyecto  $proyecto
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $idProyecto)
    {
        $proyecto = Proyecto::find($idProyecto);
        if (!$proyecto) {
            return response()->json([
                'message' => 'Proyecto no encontrado',
            ], 404);
        }

        $proyectoValidate = $request->validate([
            'name' => 'required|string|max:100|unique:proyectos,name,' . $idProyecto,
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            $proyecto->update($proyectoValidate);
            return response()->json([
                'message' => 'Proyecto y tareas actualizados exitosamente',
                'data' => $proyecto,
            ], 200);
        } catch (Exception $th) {
            return response()->json([
                'message' => 'Error al actualizar el proyecto',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Proyecto  $proyecto
     * @return \Illuminate\Http\Response
     */
    public function destroy($idproyecto)
    {
        try {
            $proyecto = Proyecto::find($idproyecto);
            if (!$proyecto) {
                return response()->json([
                    'message' => 'Proyecto no encontrado',
                ], 404);
            }

            $proyecto->delete();
            return response()->json([
                'message' => 'Proyecto y sus tareas eliminados exitosamente',
                'data' => $proyecto,
            ], 200);
        } catch (Exception $th) {
            return response()->json([
                'message' => 'Error al eliminar el proyecto',
                'error' => $th->getMessage(),
            ], 500);
        }
    }
}
