@extends('layouts.app')

@section('content')
    <h1 class="h3">Productes</h1>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>Sku</th>
            <th>Nom</th>
            <th>Plataforma</th>
            <th>Categoria</th>
            <th class="text-end">Preu</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($productes as $producte)
            <tr>
                <td>{{ $producte->sku }}</td>
                <td>{{ $producte->nom }}</td>
                <td>
                    <a class="btn btn-outline-secondary btn-sm"
                       href="{{ route('productes.plataforma', $producte->plataforma->value) }}">
                        {{ $producte->plataforma->value }}
                    </a>
                </td>

                    @if($producte->categoria)
                    <td>
                        <a class="btn btn-outline-secondary btn-sm text-decoration-none"
                           href="{{ route('productes.categoria', $producte->categoria ) }}">
                            {{ $producte->categoria->nom }}
                        </a>
                    </td>
                    @endif


                <td class="text-end">{{ number_format($producte->preu_venda, 2, ',', '.') }} €</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-muted">No hi ha cap producte.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
