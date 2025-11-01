<table style="table-layout: auto;">
    <thead>
    <tr>
        <th colspan="5" style="text-align: center;">COLEGIO DE INGENIEROS DEL PERU CONSEJO DEPARTAMENTAL PUNO</th>
    </tr>
    <tr>
        <th colspan="1"><img src="{{public_path('favicon.ico')}}" alt="" width="50" class="im"></th>
        <th colspan="4" style="text-align: center; word-wrap: break-word; white-space: pre-wrap;">{{$curso->nombre}}</th>
    </tr>
    <tr>
        <th>N°</th>
        <th>DNI</th>
        <th>Nombres y Apellidos</th>
        <th>Telefono</th>
        <th>Email</th>
    </tr>
    </thead>
    <tbody>
        <?php
        $cont=1;
        ?>
    @foreach($use as $user)
        <tr>
            <td>{{ $user->nombres }}</td>
            <td>{{ $user->nombres }}</td>
            <td>{{ $user->telefono }}</td>
            <td>{{ $user->email }}</td>
        </tr>
    @endforeach
    @foreach($person as $user)
        <tr>
            <td>{{ $cont }}</td>
            <td style="width: 80px;">{{ $user->dni }}</td>
            <td style="width: 300px;">{{ $user->nombres }} {{ $user->paterno }} {{ $user->materno }}</td>
            <td style="width: 80px;">{{ $user->telefono }}</td>
            <td style="width: 200px;">{{ $user->email }}</td>
        </tr>
        <?php
        $cont++;
        ?>
    @endforeach
    </tbody>
</table>