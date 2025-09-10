@extends('layouts.app')
@section('content')
    
    <main class="p-2 md:p-2">
        <div class="p-6 min-h-[800px]">
            <!-- Header -->
            @include('layouts.inc.header')
        
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 mt-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500">Total Sample</p>
                            <h2 class="text-3xl font-bold text-gray-800">5,483</h2>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-box text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500">Today Sample</p>
                            <h2 class="text-3xl font-bold text-gray-800">2,859</h2>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500">Active Users</p>
                            <h2 class="text-3xl font-bold text-gray-800">5,483</h2>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <i class="fas fa-warehouse text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500">In-Active Users</p>
                            <h2 class="text-3xl font-bold text-gray-800">38</h2>
                        </div>
                        <div class="bg-red-100 p-3 rounded-full">
                            <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Inventory Values -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Inventory Values</h3>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-32 h-32 rounded-full flex items-center justify-center bg-blue-100 border-8 border-blue-500">
                            <span class="text-2xl font-bold text-blue-800">32%</span>
                        </div>
                        <div class="ml-6">
                            <div class="mb-2">
                                <p class="text-gray-600">Sold units:</p>
                                <p class="text-xl font-bold text-green-600">65%</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Total units:</p>
                                <p class="text-xl font-bold text-blue-600">5,483</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Expense vs Profit -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Expense vs Profit</h3>
                    <p class="text-gray-600 mb-4">Last 6 months</p>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <div class="w-3/4 bg-blue-500 h-6 rounded-l-full" style="width: 40%"></div>
                            <span class="ml-2 font-medium">40%</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3/4 bg-green-500 h-6 rounded-l-full" style="width: 30%"></div>
                            <span class="ml-2 font-medium">30%</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3/4 bg-yellow-500 h-6 rounded-l-full" style="width: 20%"></div>
                            <span class="ml-2 font-medium">20%</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3/4 bg-red-500 h-6 rounded-l-full" style="width: 10%"></div>
                            <span class="ml-2 font-medium">10%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Stores Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 10 Stores by sales</h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>Gateway up</span>
                            <span class="font-bold">87.4%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: 87.4%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>The Resort Fee</span>
                            <span class="font-bold">72.1%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-green-600 h-2.5 rounded-full" style="width: 72.1%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>Wheat View</span>
                            <span class="font-bold">50%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-yellow-600 h-2.5 rounded-full" style="width: 50%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>Blue Harbor</span>
                            <span class="font-bold">50%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-purple-600 h-2.5 rounded-full" style="width: 50%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>Helical Mountain</span>
                            <span class="font-bold">39%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-pink-600 h-2.5 rounded-full" style="width: 39%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>Corman Culture</span>
                            <span class="font-bold">34%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-indigo-600 h-2.5 rounded-full" style="width: 34%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>Tashi Treasurer</span>
                            <span class="font-bold">27%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-red-600 h-2.5 rounded-full" style="width: 27%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>Whomey Way</span>
                            <span class="font-bold">21%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-teal-600 h-2.5 rounded-full" style="width: 21%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>Metropolis</span>
                            <span class="font-bold">10%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-gray-600 h-2.5 rounded-full" style="width: 10%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>Ecosystem</span>
                            <span class="font-bold">17%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-blue-400 h-2.5 rounded-full" style="width: 17%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
        
@endsection

@push('scripts')
    
@endpush