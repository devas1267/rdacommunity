@extends('layouts.app')

@section('content')
<h3>Network Tree (3 Levels)</h3>

@foreach ($level1 as $l1)
<div class="card p-3 mb-3">
    <strong>Level 1:</strong> {{ $l1->name }} ({{ $l1->email }})

    @if ($l1->downlines->count())
        <ul class="mt-2">
            @foreach ($l1->downlines as $l2)
                <li>
                    Level 2: {{ $l2->name }} ({{ $l2->email }})

                    @if ($l2->downlines->count())
                        <ul>
                            @foreach ($l2->downlines as $l3)
                                <li>Level 3: {{ $l3->name }} ({{ $l3->email }})</li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endforeach

@endsection
