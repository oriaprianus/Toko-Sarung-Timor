@extends('dashboard.Leyout.main')

@section('container')
  <div class=" max-w-full relative   shadow-md">

    <h2>Semua Pesanan Detail</h2>
    <table
      class="min-w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 border border-gray-200 dark:border-gray-700">
      <thead
        class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b border-gray-200 dark:border-gray-600">
        <tr class="border-b border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800">
          <th class="px-2.5 py-0.5 border-r border-gray-200 dark:border-gray-600">No</th>
          <th class="px-8 py-2.5 border-r border-gray-200 dark:border-gray-600">Nama User</th>
          <th class="px-8 py-2.5 border-r border-gray-200 dark:border-gray-600">Nama Barang</th>
          <th class="px-6 py-3 border-r border-gray-200 dark:border-gray-600">Jumlah</th>
          <th class="px-6 py-3 border-r border-gray-200 dark:border-gray-600">Sub Total</th>
          <th class="px-6 py-3 border-r border-gray-200 dark:border-gray-600">Tanggal</th>
          <th class="px-6 py-3">Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($pesananDetails as $pesanan)
          <tr class="border-b border-gray-200 dark:border-gray-700  dark:hover:bg-gray-100">
            <td class="px-4 py-2 border-r border-gray-200 dark:border-gray-700">{{ $loop->iteration }}</td>
            <td class="px-4 py-2 border-r border-gray-200 dark:border-gray-700">
              {{ $pesanan->user->name }}</td>
            <td class="px-4 py-2 border-r border-gray-200 dark:border-gray-700">{{ $pesanan->nama }}</td>
            <td class="px-4 py-2 border-r border-gray-200 dark:border-gray-700">{{ $pesanan->jumlah }}</td>
            <td class="px-4 py-2 border-r border-gray-200 dark:border-gray-700">Rp. {{ $pesanan->sub_total }}</td>
            <td class="px-4 py-2 border-r border-gray-200 dark:border-gray-700">{{ $pesanan->tanggal }}</td>
            <td class="px-4 py-2">
              <form action="{{ route('pesananDetail.updateStatus', $pesanan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <select name="status" onchange="this.form.submit()"
                  class="px-8 py-2 border-r border-gray-200 rounded-3xl dark:border-gray-700 dark:text-gray-600">
                  <option value="Diproses" {{ $pesanan->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                  <option value="Dikirim" {{ $pesanan->status == 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                  <option value="Diterima" {{ $pesanan->status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                </select>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection
