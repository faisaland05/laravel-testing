@extends('layouts.app')

@section('content')
<main class="p-4 md:p-8">
    <div class="min-h-[800px]">
        <!-- Header -->
        @include('layouts.inc.header')

        <div class="bg-white rounded-lg shadow p-6 mt-3">   
            {{-- HEARER --}}
            <div class="flex items-center">
                <h5 class="flex-1 p-3">NEW - LISTING</h5>
                <a href="{{ route('listing.index') }}" class="ml-auto p-2 rounded-md bg-blue-500 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                        <path fill-rule="evenodd" d="M6 4.75A.75.75 0 0 1 6.75 4h10.5a.75.75 0 0 1 0 1.5H6.75A.75.75 0 0 1 6 4.75ZM6 10a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H6.75A.75.75 0 0 1 6 10Zm0 5.25a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H6.75a.75.75 0 0 1-.75-.75ZM1.99 4.75a1 1 0 0 1 1-1H3a1 1 0 0 1 1 1v.01a1 1 0 0 1-1 1h-.01a1 1 0 0 1-1-1v-.01ZM1.99 15.25a1 1 0 0 1 1-1H3a1 1 0 0 1 1 1v.01a1 1 0 0 1-1 1h-.01a1 1 0 0 1-1-1v-.01ZM1.99 10a1 1 0 0 1 1-1H3a1 1 0 0 1 1 1v.01a1 1 0 0 1-1 1h-.01a1 1 0 0 1-1-1V10Z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
            
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        
            <div class="card-body">
                <div class="row">

                    <form method="POST" action="{{ route('listing.store') }}" enctype="multipart/form-data" class="p-3" id="dataForm">
                        @csrf
                        @include('listing.form')
                        <div class="mb-3 mt-3 text-end">
                            <button type="submit" name="insert" class="bg-green-500 text-white px-6 py-3">Create</button>
                            <button type="reset" class="bg-blue-500 text-white px-6 py-3">Clear</button>
                            <a href="{{ route('users.index') }}">
                                <button type="button" class="bg-red-500 text-white px-6 py-3">Back</button> 
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>

    </div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/lib/jquery/jquery.min.js')}}"></script>
@endpush