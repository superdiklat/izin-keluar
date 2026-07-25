<x-app-layout>

    <div class="max-w-3xl mx-auto py-8">

        <div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-2xl font-bold mb-6">
                Tambah Departemen
            </h2>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.departemen.store') }}" method="POST">

                @csrf

                <div class="mb-4">
                    <label class="block mb-2">Kode</label>

                    <input
                        type="text"
                        name="kode"
                        value="{{ old('kode') }}"
                        class="w-full border rounded p-2">
                </div>

                <div class="mb-4">
                    <label class="block mb-2">Nama Departemen</label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        class="w-full border rounded p-2">
                </div>

                <div class="mb-4">
                    <label class="block mb-2">Keterangan</label>

                    <textarea
                        name="keterangan"
                        class="w-full border rounded p-2">{{ old('keterangan') }}</textarea>
                </div>

                <button
                    class="bg-blue-600 text-white px-4 py-2 rounded">

                    Simpan

                </button>

                <a href="{{ route('admin.departemen.index') }}"
                   class="ml-2">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</x-app-layout>