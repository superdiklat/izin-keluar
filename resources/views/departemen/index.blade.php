<!DOCTYPE html>
<html>
<head>
    <title>Data Departemen</title>

    <style>
        body{
            font-family: Arial;
            margin:40px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table,th,td{
            border:1px solid #ddd;
        }

        th,td{
            padding:10px;
        }

        th{
            background:#0d6efd;
            color:white;
        }

        a{
            text-decoration:none;
        }

        .btn{
            padding:8px 12px;
            background:#0d6efd;
            color:white;
            border-radius:5px;
        }
    </style>

</head>

<body>

<h2>Master Departemen</h2>

<a href="{{ route('departemen.create') }}" class="btn">
Tambah Departemen
</a>

<br><br>

<table>

<tr>
    <th>No</th>
    <th>Kode</th>
    <th>Nama Departemen</th>
    <th>Keterangan</th>
    <th>Aksi</th>
</tr>

@foreach($departemens as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->kode }}</td>

<td>{{ $item->nama }}</td>

<td>{{ $item->keterangan }}</td>

<td>

<a href="{{ route('departemen.edit',$item->id) }}">
Edit
</a>

|

<form action="{{ route('departemen.destroy',$item->id) }}"
method="POST"
style="display:inline;">

@csrf
@method('DELETE')

<button type="submit">
Hapus
</button>

</form>

</td>

</tr>

@endforeach

</table>

</body>
</html>