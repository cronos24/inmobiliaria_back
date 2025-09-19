<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActualizarInmuebleRequest;
use App\Http\Requests\GuardarInmuebleRequest;
use App\Http\Resources\InmuebleDetalleResource;
use App\Http\Resources\InmuebleResource;
use App\Models\Imagen;
use App\Models\Inmueble;
use App\Servicios\GeocodificacionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class InmuebleController extends Controller
{
    public function index(Request $request)
    {
        $q = Inmueble::with(['ciudad', 'imagenes', 'caracteristicas']);

        if ($request->filled('ciudad_id')) {
            $q->where('ciudad_id', $request->integer('ciudad_id'));
        }
        if ($request->filled('valor_min')) {
            $q->where(function ($s) use ($request) {
                $s->where('valor_arriendo', '>=', (int)$request->input('valor_min'))
                    ->orWhere('valor_venta', '>=', (int)$request->input('valor_min'));
            });
        }
        if ($request->filled('valor_max')) {
            $q->where(function ($s) use ($request) {
                $s->where('valor_arriendo', '<=', (int)$request->input('valor_max'))
                    ->orWhere('valor_venta', '<=', (int)$request->input('valor_max'));
            });
        }
        if ($request->has('habitaciones')) {
            $vals = array_filter(array_map('intval', (array)$request->input('habitaciones')));
            if (count($vals)) $q->whereIn('habitaciones', $vals);
        }
        if ($request->has('caracteristicas')) {
            $ids = array_filter(array_map('intval', (array)$request->input('caracteristicas')));
            if (count($ids)) {
                $q->whereHas('caracteristicas', function ($s) use ($ids) {
                    $s->whereIn('caracteristicas.id', $ids);
                });
            }
        }

        $q->orderByDesc('id');
        return InmuebleResource::collection($q->paginate($request->integer('per_page', 12)));
    }

    public function show(Inmueble $inmueble)
    {
        $inmueble->load(['ciudad', 'imagenes', 'caracteristicas']);
        return new InmuebleDetalleResource($inmueble);
    }

    public function store(GuardarInmuebleRequest $request, GeocodificacionService $geo)
    {
        Gate::authorize('create', Inmueble::class);
        return DB::transaction(function () use ($request, $geo) {
            $inmueble = Inmueble::create($request->safe()->except(['caracteristicas', 'imagenes']));
            $inmueble->caracteristicas()->sync($request->input('caracteristicas', []));
            if ($request->hasFile('imagenes')) {
                foreach ($request->file('imagenes') as $file) {
                    $path = $file->store('inmuebles', 'public');
                    Imagen::create(['inmueble_id' => $inmueble->id, 'ruta' => $path]);
                }
            }
            [$lat, $lon] = $geo->geocodificar($inmueble->direccion, $inmueble->ciudad->nombre);
            $inmueble->update(['latitud' => $lat, 'longitud' => $lon]);
            $inmueble->load(['ciudad', 'imagenes', 'caracteristicas']);
            return new InmuebleDetalleResource($inmueble);
        });
    }

    public function update(ActualizarInmuebleRequest $request, Inmueble $inmueble, GeocodificacionService $geo)
    {
        Gate::authorize('update', $inmueble);
        return DB::transaction(function () use ($request, $inmueble, $geo) {
            $inmueble->update($request->safe()->except(['caracteristicas', 'imagenes', 'eliminar_imagenes']));
            if ($request->has('caracteristicas')) {
                $inmueble->caracteristicas()->sync($request->input('caracteristicas', []));
            }
            if ($request->filled('eliminar_imagenes')) {
                $ids = array_map('intval', (array)$request->input('eliminar_imagenes'));
                $aBorrar = $inmueble->imagenes()->whereIn('id', $ids)->get();
                foreach ($aBorrar as $img) {
                    Storage::disk('public')->delete($img->ruta);
                    $img->delete();
                }
            }
            if ($request->hasFile('imagenes')) {
                foreach ($request->file('imagenes') as $file) {
                    $path = $file->store('inmuebles', 'public');
                    Imagen::create(['inmueble_id' => $inmueble->id, 'ruta' => $path]);
                }
            }
            if ($request->hasAny(['direccion', 'ciudad_id'])) {
                $inmueble->refresh();
                [$lat, $lon] = $geo->geocodificar($inmueble->direccion, $inmueble->ciudad->nombre);
                $inmueble->update(['latitud' => $lat, 'longitud' => $lon]);
            }
            $inmueble->load(['ciudad', 'imagenes', 'caracteristicas']);
            return new InmuebleDetalleResource($inmueble);
        });
    }

    public function destroy(Inmueble $inmueble)
    {
        Gate::authorize('delete', $inmueble);
        foreach ($inmueble->imagenes as $img) {
            Storage::disk('public')->delete($img->ruta);
        }
        $inmueble->delete();
        return response()->json(['ok' => true]);
    }
}
