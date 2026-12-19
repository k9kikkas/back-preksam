@extends('layouts.site')

@section('title', 'Admin · Programmid')

@section('content')
    <div class="admin-heading">
        <div><p class="eyebrow">Haldus</p><h1>Programmid</h1></div>
        <a class="button" href="{{ route('admin.programs.create') }}">Tee uus programm</a>
    </div>
    @if ($programs->isEmpty())
        <div class="panel"><p>Programme pole veel lisatud.</p></div>
    @else
        <div class="table-wrap"><table>
            <thead><tr><th>Nimi</th><th>Kuupäev</th><th>Hind</th><th>Tegevused</th></tr></thead>
            <tbody>
                @foreach ($programs as $program)
                    <tr>
                        <td>{{ $program->name }}</td><td>{{ $program->date->format('d.m.Y') }}</td><td>{{ number_format((float) $program->price, 2, ',', ' ') }} €</td>
                        <td class="actions"><a class="button button-small button-secondary" href="{{ route('admin.programs.edit', $program) }}">Muuda</a>
                            <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" onsubmit="return confirm('Kas kustutada programm?')">
                                @csrf @method('DELETE')<button class="button button-small button-danger" type="submit">Kustuta</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <div class="pagination">{{ $programs->links() }}</div>
    @endif
@endsection
