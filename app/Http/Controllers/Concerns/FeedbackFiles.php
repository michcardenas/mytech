<?php

namespace App\Http\Controllers\Concerns;

use App\Models\ProjectFeedback;
use App\Models\ProjectFeedbackFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Lógica compartida (portal del cliente y admin) para adjuntar/borrar
 * archivos de evidencia (imágenes, PDF, video) a un detalle de entrega.
 */
trait FeedbackFiles
{
    /** Reglas de validación de los archivos de evidencia. */
    protected function reglasFeedbackFiles(): array
    {
        return [
            'archivos' => 'nullable|array|max:8',
            'archivos.*' => 'file|max:51200|mimes:jpg,jpeg,png,gif,webp,pdf,mp4,webm,mov,m4v,doc,docx,xls,xlsx',
        ];
    }

    protected function guardarFeedbackFiles(Request $request, ProjectFeedback $feedback): int
    {
        if (! $request->hasFile('archivos')) {
            return 0;
        }

        $n = 0;
        foreach ($request->file('archivos') as $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }

            $path = $file->store('internal-projects/'.$feedback->internal_project_id.'/feedback/'.$feedback->id, 'public');

            $feedback->files()->create([
                'nombre' => $file->getClientOriginalName(),
                'archivo' => $path,
                'tipo' => $file->getMimeType(),
                'tamano' => $file->getSize(),
            ]);
            $n++;
        }

        return $n;
    }

    protected function borrarFeedbackFile(ProjectFeedbackFile $file): void
    {
        Storage::disk('public')->delete($file->archivo);
        $file->delete();
    }

    /** Borra del disco los archivos de un detalle (antes de eliminarlo). */
    protected function borrarArchivosDeFeedback(ProjectFeedback $feedback): void
    {
        foreach ($feedback->files as $file) {
            Storage::disk('public')->delete($file->archivo);
        }
    }
}
