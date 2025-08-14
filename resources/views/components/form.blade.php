@props([
    "action",
    "method" => "POST",
    "button_text" => "Guardar"
])

<form action="{{$action}}" method="POST" class="shadow p-4 rounded bg-light">
    @csrf
    @if (strtoupper($method) !== "POST")
        @method($method)
    @endif

    {{$slot}}

    <div class="mt-3 text-end">
        <button type="submit" class="btn btn-primary"> {{$button_text}}</button>
    </div>
</form>
