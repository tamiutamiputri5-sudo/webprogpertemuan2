@extends('layouts.app')
@section('judulpage','Welcome Page')

@section('konten')
<div class="container">
    <h3>Data Teman</h3>

    @if(empty($dt))
         <p>Tidak ada Data</p>
    @else
   <table class="table table-hover">
        <tr>
        <th>ID Buku</th>
        <th>namateman</th>
        <th>alamat</th>
        <th>kota</th>
        <th>telp</th>
        <th>wa</th>
    </tr>
    @foreach($dt as $d)
    <tr>
        <td>{{ $d['idbuku'] }}</td>
        <td>{{ $d['namateman'] }}</td>
        <td>Jl. Merpati No. 12</td>
        <td>Jakarta</td>
        <td>0211234567</td>
        <td>081234567890</td>
    </tr>
    @endforeach
    </table>
    @endif

</div>
@endsection