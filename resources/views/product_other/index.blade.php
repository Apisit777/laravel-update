@extends('layouts.layout')
@section('title', '')

<!DOCTYPE html>
<!-- <html lang="en" class="dark"> -->
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Product Other</title>
    </head>
    <body class="bg-gray-100 dark:bg-[#202020]">

        <style>
            .select2-container .select2-dropdown .select2-results__options {
                max-height: 360px !important;
            }
            .select2 {
                width: 100%!important; /* force fluid responsive */
            }
            .swal2-select option {
                background-color: #303030;
            }
            .select2-container--open {
                z-index: 99999999999999;
            }
            .select2-container--default .select2-selection--single .select2-selection__clear {
                float: right;
                cursor: pointer;
                --tw-text-opacity: 1;
                color: rgb(200 30 30 / var(--tw-text-opacity));
                margin-right: 24px!important;
                margin-top: -1px!important;
                font-size: 20px!important;
            }
            .select2-container {
                margin-bottom: 0rem!important;
            }
            .select2-container--default .select2-selection--single {
                height: 2rem!important;
                border-width: 1px;
                padding: 0.1rem!important;
            }
            .select2-container--default .select2-selection--single .select2-selection__arrow b {
                position: absolute;
                margin-top: -5px!important;
            }
            .h-10 {
                height: 2rem!important;
            }
            .select2-container--default .select2-selection--single .select2-selection__rendered {
                font-size: small!important;
            }

            .show {display:block;}
            span.dt-column-order {
                display: none;
            }
            .dt-length  {
                color: #818181!important;
            }
            .table td, .table th {
                padding: 0.55rem !important;
            }
        </style>

        <link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/select2@4.1.0.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/dataTables.bootstrap.css') }}" />

        @section('content')
            <div class="mt-4 bg-white rounded shadow-lg dark:bg-[#232323] duration-500 md:p-1">
                <div class="flex justify-center items-center">
                    <p class="inline-block space-y-2 border-b-2 border-gray-200 dark:border-gray-700 text-xl font-bold text-gray-900 dark:text-gray-100">Other</p>
                </div>
                <div class="grid gap-4 gap-y-2 text-sm text-gray-900 dark:text-gray-100 grid-cols-1 lg:grid-cols-2 xl:grid-cols-4">
                    <div class="lg:col-span-4 xl:grid-cols-4">
                        <div class="grid gap-4 gap-y-2 text-sm grid-cols-1 md:grid-cols-6">
                            <div class="md:col-span-3">
                                <label for="BRAND" class="mt-1 mb- text-sm font-medium text-gray-900 dark:text-white">Brand</label>
                                <select class="js-example-basic-single w-full rounded-sm text-xs" id="brand_id" name="BRAND" onchange="brandSearch()">
                                    <option value=""> --- กรุณาเลือก ---</option>
                                    @foreach ($brands as $key => $brand)
                                        <option value={{ $brand }}>{{ $brand }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-3" >
                                <label for="">ค้นหา</label>
                                <input type="text" name="search" id="search" class="h-10 border-[#303030] dark:border focus:border-blue-500 mt-1 rounded-sm px-4 w-full bg-gray-50 dark:bg-[#303030] text-center" placeholder="รหัสสินค้า, ชื่อสินค้า, Barcode ..." value="" onkeyup="searchTable()" />
                            </div>
                            <div class="md:col-span-6 text-center">
                                <div class="inline-flex items-center">
                                    <button  id="" class="text-gray-100 bg-[#303030] hover:bg-[#404040] font-bold py-1 px-2 mr-2 rounded group cursor-pointer btn-rotate" type="reset">
                                        <svg class="hidden h-4 w-4 md:inline-block rotate"
                                            viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" version="1.1">
                                            <path style="fill:#6597BB;stroke:#041E31;stroke-width:3;" d="M 93,62 C 83,82 65,96 48,96 32,96 19,89 15,79 L 5,90 5,53 40,53 29,63 c 0,0 5,14 26,14 16,0 38,-15 38,-15 z"/>
                                            <path style="fill:#6597BB;stroke:#041E31;stroke-width:3;" d="M 5,38 C 11,18 32,4 49,4 65,4 78,11 85,21 L 95,10 95,47 57,47 68,37 C 68,37 63,23 42,23 26,23 5,38 5,38 z"/>
                                        </svg>
                                            Clear
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 bg-white rounded shadow-lg dark:bg-[#232323] duration-500 md:p-1">
                <div class="flex justify-center items-center">
                    <p class="inline-block space-y-2 border-b-2 border-gray-200 dark:border-gray-700 text-xl font-bold text-gray-900 dark:text-gray-100">Product Other</p>
                </div>

                <div class="grid gap-4 gap-y-2 text-sm text-gray-900 dark:text-gray-100 grid-cols-1 lg:grid-cols-2 xl:grid-cols-4">
                    <div class="lg:col-span-4 xl:grid-cols-4">
                        <div class="grid gap-4 gap-y-2 text-sm grid-cols-1 md:grid-cols-6">
                            <div class="md:col-span-2">
                                <label for="name">Category Name</label>
                                <select class="js-example-basic-single w-full rounded-sm text-xs" name="CATEGORY_DESCRIPTION" id="CATEGORY_ID" onchange="getajaxLine(this)">
                                    <option value=""> --- กรุณาเลือก ---</option>
                                    @foreach ($categorys as $category)
                                        <option value="{{ $category->ID }}">{{ $category->ID. ' - '.$category->DESCRIPTION }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label for="name">Product Line</label>
                                <select class="js-example-basic-single w-full rounded-sm text-xs" name="LINE_DESCRIPTION" id="LINE_ID" onchange="getajaxType(this)">
                                    <option value=""> --- กรุณาเลือก ---</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label for="name">Product Type</label>
                                <select class="js-example-basic-single w-full rounded-sm text-xs" name="TYPE_DESCRIPTION" id="TYPE_ID">
                                    <option value=""> --- กรุณาเลือก ---</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <svg viewBox="0 0 24 24" fill="currentColor" class="size-7 mt-0.5 ml-0 text-black dark:text-white">
                        <path d="M17.004 10.407c.138.435-.216.842-.672.842h-3.465a.75.75 0 0 1-.65-.375l-1.732-3c-.229-.396-.053-.907.393-1.004a5.252 5.252 0 0 1 6.126 3.537ZM8.12 8.464c.307-.338.838-.235 1.066.16l1.732 3a.75.75 0 0 1 0 .75l-1.732 3c-.229.397-.76.5-1.067.161A5.23 5.23 0 0 1 6.75 12a5.23 5.23 0 0 1 1.37-3.536ZM10.878 17.13c-.447-.098-.623-.608-.394-1.004l1.733-3.002a.75.75 0 0 1 .65-.375h3.465c.457 0 .81.407.672.842a5.252 5.252 0 0 1-6.126 3.539Z" />
                        <path fill-rule="evenodd" d="M21 12.75a.75.75 0 1 0 0-1.5h-.783a8.22 8.22 0 0 0-.237-1.357l.734-.267a.75.75 0 1 0-.513-1.41l-.735.268a8.24 8.24 0 0 0-.689-1.192l.6-.503a.75.75 0 1 0-.964-1.149l-.6.504a8.3 8.3 0 0 0-1.054-.885l.391-.678a.75.75 0 1 0-1.299-.75l-.39.676a8.188 8.188 0 0 0-1.295-.47l.136-.77a.75.75 0 0 0-1.477-.26l-.136.77a8.36 8.36 0 0 0-1.377 0l-.136-.77a.75.75 0 1 0-1.477.26l.136.77c-.448.121-.88.28-1.294.47l-.39-.676a.75.75 0 0 0-1.3.75l.392.678a8.29 8.29 0 0 0-1.054.885l-.6-.504a.75.75 0 1 0-.965 1.149l.6.503a8.243 8.243 0 0 0-.689 1.192L3.8 8.216a.75.75 0 1 0-.513 1.41l.735.267a8.222 8.222 0 0 0-.238 1.356h-.783a.75.75 0 0 0 0 1.5h.783c.042.464.122.917.238 1.356l-.735.268a.75.75 0 0 0 .513 1.41l.735-.268c.197.417.428.816.69 1.191l-.6.504a.75.75 0 0 0 .963 1.15l.601-.505c.326.323.679.62 1.054.885l-.392.68a.75.75 0 0 0 1.3.75l.39-.679c.414.192.847.35 1.294.471l-.136.77a.75.75 0 0 0 1.477.261l.137-.772a8.332 8.332 0 0 0 1.376 0l.136.772a.75.75 0 1 0 1.477-.26l-.136-.771a8.19 8.19 0 0 0 1.294-.47l.391.677a.75.75 0 0 0 1.3-.75l-.393-.679a8.29 8.29 0 0 0 1.054-.885l.601.504a.75.75 0 0 0 .964-1.15l-.6-.503c.261-.375.492-.774.69-1.191l.735.267a.75.75 0 1 0 .512-1.41l-.734-.267c.115-.439.195-.892.237-1.356h.784Zm-2.657-3.06a6.744 6.744 0 0 0-1.19-2.053 6.784 6.784 0 0 0-1.82-1.51A6.705 6.705 0 0 0 12 5.25a6.8 6.8 0 0 0-1.225.11 6.7 6.7 0 0 0-2.15.793 6.784 6.784 0 0 0-2.952 3.489.76.76 0 0 1-.036.098A6.74 6.74 0 0 0 5.251 12a6.74 6.74 0 0 0 3.366 5.842l.009.005a6.704 6.704 0 0 0 2.18.798l.022.003a6.792 6.792 0 0 0 2.368-.004 6.704 6.704 0 0 0 2.205-.811 6.785 6.785 0 0 0 1.762-1.484l.009-.01.009-.01a6.743 6.743 0 0 0 1.18-2.066c.253-.707.39-1.469.39-2.263a6.74 6.74 0 0 0-.408-2.309Z" clip-rule="evenodd" />
                    </svg>

                </div>     

                <ul class="pt-2.5 mt-5 space-y-2 font-medium border-t-2 border-gray-300 dark:border-gray-500"></ul>

            </div>

            <script src="{{ asset('js/jquery-3.7.1.js') }}"></script>
            <script src="{{ asset('js/flowbite-2.3.0.min.js') }}"></script>
            <script src="{{ asset('js/3.10.1-jszip.min.js') }}"></script>
            <script src="{{ asset('js/2.0.5-dataTables.js') }}"></script>
            <script src="{{ asset('js/3.0.2-dataTables.buttons.js') }}"></script>
            <script src="{{ asset('js/3.0.2-buttons.bootstrap5.js') }}"></script>
            <script src="{{ asset('js/dataTables.bootstrap5.js') }}"></script>
            <script src="{{ asset('js/buttons-html5.min.js') }}"></script>
            <script src="{{ asset('js/buttons-print.min.js') }}"></script>
            <script src="{{ asset('js/buttons-colVis.min.js') }}"></script>
            <script src="{{ asset('js/toastr.min.js') }}"></script>
            <script src="{{ asset('js/select2@4.1.0.min.js') }}"></script>
            <script src="{{ asset('js/sweetalert2@11.min.js') }}"></script>

            <script>
                $(document).ready(function() {
                            $('.js-example-basic-single').select2();
                });

                function brandSearch() {
                    $("#loader").removeClass("hidden").fadeIn(100);
                }

                // ฟังก์ชันดึง Line ตาม Category ที่เลือก
                function getajaxLine(e) {
                    console.log("Value :", e.value)
                    const lineSelect = jQuery('#LINE_ID');
                    lineSelect.find("option").remove();
                    lineSelect.empty().append(new Option("--- กรุณาเลือก ---", ""));
                    const typeSelect = jQuery('#TYPE_ID');
                    typeSelect.find("option").remove();
                    typeSelect.empty().append(new Option("--- กรุณาเลือก ---", ""));

                    jQuery.ajax({
                        type: "GET",
                        url: '{{ route('product_line') }}?category_id=' + e.value,
                        beforeSend: function () {
                            lineSelect.find("option").remove();
                            lineSelect.append(new Option("LOADING...", ""));
                        },
                        success: function(data) {
                            console.log("Line Data:", data);
                            lineSelect.find("option[value='']").remove();
                            lineSelect.append(new Option("--- กรุณาเลือก ---", ""));
                            
                            if (data.length > 0) {
                                data.forEach(item => {
                                    let displayText = `${item.ID} - ${item.DESCRIPTION}`;
                                    lineSelect.append(new Option(displayText, item.ID));
                                });
                            } else {
                                console.warn("No Line Found");
                            }
                        },
                        error: function(xhr) {
                            console.error("Error fetching Line:", xhr.responseText);
                        }
                    });
                }

                // ฟังก์ชันดึง Type ตาม Line ที่เลือก
                function getajaxType(e) {
                    console.log("Value :", e.value)
                    const typeSelect = jQuery('#TYPE_ID');
                    typeSelect.find("option").remove();
                    typeSelect.empty().append(new Option("--- กรุณาเลือก ---", ""));

                    jQuery.ajax({
                        type: "GET",
                        url: '{{ route('product_type') }}?line_id=' + e.value,
                        beforeSend: function () {
                            typeSelect.find("option").remove();
                            typeSelect.append(new Option("LOADING...", ""));
                        },
                        success: function(data) {
                            console.log("Sub Categories Data:", data);
                            typeSelect.find("option[value='']").remove();
                            typeSelect.append(new Option("--- กรุณาเลือก ---", ""));
                            
                            if (data.length > 0) {
                                data.forEach(item => {
                                    let displayText = `${item.ID} - ${item.DESCRIPTION}`;
                                    typeSelect.append(new Option(displayText, item.ID));
                                });
                            } else {
                                console.warn("No Sub Categories Found");
                            }
                        },
                        error: function(xhr) {
                            console.error("Error fetching subcategories:", xhr.responseText);
                        }
                    });
                    console.log("Value :", typeSelect)
                }

            </script>
        @endsection
    </body>
</html>