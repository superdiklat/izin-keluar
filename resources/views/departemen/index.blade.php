<x-app-layout>

<div class="max-w-7xl mx-auto py-8">

<div class="bg-white shadow rounded-lg p-6">

<div class="flex justify-between mb-6">

<h2 class="text-2xl font-bold">
Master Departemen
</h2>

<a href="{{ route('admin.departemen.create') }}"
class="bg-blue-600 text-white px-4 py-2 rounded">

Tambah Departemen

</a>

</div>

@if(session('success'))

<div class="bg-green-100 text-green-700 p-4 rounded mb-4">

{{ session('success') }}

</div>

@endif

<table class="min-w-full border">

<thead class="bg-gray-100">

<tr>

<th class="border p-2">No</th>
<th class="border p-2">Kode</th>
<th class="border p-2">Nama</th>
<th class="border p-2">Keterangan</th>
<th class="border p-2">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($departemens as $item)

<tr>

<td class="border p-2">{{ $loop->iteration }}</td>

<td class="border p-2">{{ $item->kode }}</td>

<td class="border p-2">{{ $item->nama }}</td>

<td class="border p-2">{{ $item->keterangan }}</td>

<td class="border p-2">

<a href="{{ route('admin.departemen.edit',$item) }}"
class="text-blue-600">

Edit

</a>

<form
action="{{ route('admin.departemen.destroy',$item) }}"
method="POST"
class="inline">

@csrf
@method('DELETE')

<button
onclick="return confirm('Yakin ingin menghapus?')"
class="text-red-600 ml-3">

Hapus

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="5"
class="text-center p-4">

Belum ada data.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</x-app-layout>