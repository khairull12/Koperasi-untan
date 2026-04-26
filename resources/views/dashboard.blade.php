<h1>Dashboard Koperasi</h1>
<p>Selamat datang di sistem koperasi</p>

<h1>Data Anggota</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No HP</th>
    </tr>

    @foreach($anggota as $a)
    <tr>
        <td>{{ $a->nama }}</td>
        <td>{{ $a->alamat }}</td>
        <td>{{ $a->no_hp }}</td>
    </tr>
    @endforeach

</table>