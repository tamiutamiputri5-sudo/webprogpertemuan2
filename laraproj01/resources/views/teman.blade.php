<div class="container">

<a href="./">Home</a>
<a href="./teman">Teman</a>

</div>

<div class="container">
    <h3>Data Teman</h3>

    @if(empty($dt))
         <p>Tidak ada Data</p>
    @else
    <table border="1">
    <thead>

        <tr>
            <th>idbuku</th>
            <th>namateman</th>
            <th>alamat</th>
            <th>kota</th>
            <th>telp</th>
            <th>wa</th>
        </tr>
    </thead>
    @foreach($dt as $d)
    <tbody>
        <tr>
            <td>{{ $d['idbuku']}}</td>
            <td>{{ $d['namateman']}}</td>
            <td>Jl. Merpati No. 12</td>
            <td>Jakarta</td>
            <td>021-1234567</td>
            <td>081234567890</td>
        </tr>
       @endforeach
    </tbody>
</table>
@endif

</div>