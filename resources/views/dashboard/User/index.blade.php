@extends('dashboard.Leyout.main')

@section('container')
  <div class="w-full">

    <div class="w-full shadow-md sm:rounded-lg">
      <div class="w-full  shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left border-collapse border border-gray-900  ">
          <thead
            class="text-xs text-center text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b border-gray-200 dark:border-gray-600">
            <tr class="align-middle">
              <th class="px-6 py-3 border border-gray-900">
                Nama
              </th>
              <th class="px-6 py-3 border border-gray-900">
                Email
              </th>
              <th class="px-6 py-3 border border-gray-900">
                Kontak
              </th>
              <th class="px-6 py-3 border border-gray-900">
                Alamat
              </th>
            </tr>
          </thead>
          <tbody class="bg-white text-center">
            @foreach ($users as $u)
              <tr class="bg-white border-b border-gray-900  ">
                <th scope="row" class="px-1.5 py-3 font-medium border border-gray-900">
                  {{ $u->name }}
                </th>
                <td class="px-1.5 py-0.5 border border-gray-900">
                  {{ $u->email }}
                </td>
                <td class="px-1.5 py-0.5 border border-gray-900">
                  {{ $u->phone }}
                </td>
                <td class="px-1.5 py-0.5 border border-gray-900">
                  {{ $u->address }}
                </td>
              </tr>
            @endforeach
            <!-- More rows of data here -->
          </tbody>

        </table>
      </div>
    </div>

  </div>
@endsection
