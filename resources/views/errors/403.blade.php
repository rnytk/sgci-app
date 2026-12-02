@php
    $examUnavailable = isset($exception) && $exception instanceof \App\Exceptions\ExamUnavailableException;
@endphp

<x-errors.page
    :status="403"
    :eyebrow="$examUnavailable ? 'Evaluación no disponible' : 'Acceso restringido'"
    :title="$examUnavailable ? $exception->title : 'No tienes permiso para acceder'"
    :description="$examUnavailable ? $exception->description : 'Tu cuenta no tiene autorización para ver este contenido. Si consideras que se trata de un error, contacta al administrador de capacitación.'" />
