@extends('layouts.app')

@section('content')
    <main class="p-4 md:p-8">
        <div class="min-h-[800px]">
            <!-- Header -->
            @include('layouts.inc.header')

            <div class="bg-white rounded-lg shadow p-6 mt-3">   
                {{-- HEARER --}}
                <div class="flex items-center">
                    <h5 class="flex-1 p-3">LISTING - LIST</h5>
                    <a href="{{ route('listing.create') }}" class="ml-auto p-2 rounded-md bg-blue-500 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                            <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                        </svg>
                    </a>
                </div>  

                {{-- LIST TABLE --}}
                @if(isset($records))
                    <div class="relative overflow-x-auto border p-3 mt-3">
                        <table class="w-full text-left border-1 border-gray-200">
                            <thead>
                            <tr>
                                <th class="bg-gray-300 p-3">SL</th>
                                <th class="bg-gray-300 p-3"> পিএসইউ </th>
                                <th class="bg-gray-300 p-3"> বিভাগ </th>
                                <th class="bg-gray-300 p-3"> জেলা </th>
                                <th class="bg-gray-300 p-3"> উপজেলা </th>
                                {{-- <th class="bg-gray-300 p-3"> City Corporation </th>
                                <th class="bg-gray-300 p-3"> Municipality </th>
                                <th class="bg-gray-300 p-3"> Union_or_ward </th>
                                <th class="bg-gray-300 p-3"> Mouza </th>
                                <th class="bg-gray-300 p-3"> Village </th> --}}
                                <th class="bg-gray-300 p-3">&nbsp;৬০&nbsp;বছর&nbsp;বা&nbsp;তদূর্ধ্ব&nbsp;&nbsp;&nbsp;</th>
                                <th class="bg-gray-300 p-3 remove">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach ($records as $val)
                                    <tr>
                                        <td class="border-b p-2" scope="row">1</td>
                                        <td class="border-b p-2">{{ $val->psu_number }} </td>
                                        <td class="border-b p-2">
                                            {{ $val->psudata->division_name }}
                                        </td>
                                        <td class="border-b p-2">
                                            {{ $val->psudata->district_name }} 
                                        </td>
                                        <td class="border-b p-2">
                                            {{ $val->psudata->upazila_name }}
                                        </td>

                                        {{-- 
                                        <td class="border-b p-2">
                                            {{ $val->psudata->city_corporation_name }}
                                        </td>
                                        <td class="border-b p-2">
                                            {{ $val->psudata->municipality_name }}
                                        </td>
                                        <td class="border-b p-2">
                                            {{ $val->psudata->union_or_ward_name }}
                                        </td>
                                        <td class="border-b p-2">
                                            {{ $val->psudata->mouza_name }} 
                                        </td>
                                        <td class="border-b p-2">
                                            {{ $val->psudata->village_name }} 
                                        </td> 
                                        --}}
                                        <td class="border-b p-2 text-sm text-blue-500 w-[200px]">
                                            @php
                                                $hh_elderlyName = json_decode($val->hh_elderly_name,true);
                                                $hh_elderlyage = json_decode($val->hh_elderly_age,true);
                                                // dump($hh_elderlyName);
                                            @endphp

                                            @if ($hh_elderlyName)
                                                <table class="w-full">
                                                @foreach ($hh_elderlyName as $e => $eVal)
                                                    <tr class="border-b">
                                                        <td class="p-2">{{(int)$e + 1}}</td>
                                                        <td class="p-2 w-[150px]">{{$eVal}}</td>
                                                        <td class="p-2">{{ $hh_elderlyage[$e] ? $hh_elderlyage[$e] : '' }}</td>
                                                    </tr>
                                                @endforeach
                                                </table>
                                            @endif
                                        </td>

                                        <td class="border-b p-2 remove">

                                            <div class=" flex gap-2 justify-center">
                                                <form method="POST" action="{{ route('listing.destroy',$val->id) }}" class="d-inline-flex m-0">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="btndelete">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                            <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                </form>

                                                <a href="{{ route('listing.edit', $val->id) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                        <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                                                        <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                                                    </svg>
                                                </a>                                                
                                                
                                                @if( $val->is_active)
                                                    <a href="{{ route('usr.isactive', ['status' => 0, 'id' => $val->id]) }}" class="btnDeactive">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                                                        </svg>
                                                    </a>
                                                @else
                                                    <a href="{{ route('usr.isactive', ['status' => 1, 'id' => $val->id]) }}" class="btnActive">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                            <path fill-rule="evenodd" d="m5.965 4.904 9.131 9.131a6.5 6.5 0 0 0-9.131-9.131Zm8.07 10.192L4.904 5.965a6.5 6.5 0 0 0 9.131 9.131ZM4.343 4.343a8 8 0 1 1 11.314 11.314A8 8 0 0 1 4.343 4.343Z" clip-rule="evenodd" />
                                                        </svg>
                                                    </a>
                                                @endif
                                            </div>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                        

                {{-- FOOTER --}}
                <div class="pt-4">
                    {{ $records->links() }}
                </div>

            </div>

        </div>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/lib/jquery/jquery.min.js')}}"></script>
        <script src="{{ asset('assets/lib/sweetalert2.js')}}"></script>
        <script type="text/javascript">

            $('.btndelete').click(function(e){
                e.preventDefault();
                var form = $(this).parents('form');

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "danger",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });        
            });


            $('.btnActive').click(function(e){
                e.preventDefault();
                let url = this.getAttribute("href");
                
                Swal.fire({
                title: "Are you sure?",
                text: "This row will be deactivated !",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
                
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
            
            $('.btnDeactive').click(function(e){
                e.preventDefault();
                let url = this.getAttribute("href");

                Swal.fire({
                title: "Are you sure?",
                text: "This row will be Activated !",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
                
                }).then((result) => {
                    // if (result.isConfirmed) {
                    //     Swal.fire({
                    //     title: "Deleted!",
                    //     text: "Your file has been deleted.",
                    //     icon: "success"
                    //     });
                    // }
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });

        </script>
@endpush
