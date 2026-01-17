@extends('layouts.admin.app')

@section('content')
    <section class="content-header bg-white p-3">
        <div class="container-fluid">
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1>CREATE LISTING</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('listing.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <form action="{{ route('listing.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- BASIC INFO --}}
                    <div class="row">

                        <div class="col-md-6">
                            <label>Name</label>
                            <input type="text" id="name" name="name" class="form-control mb-2">
                        </div>

                        <div class="col-md-6">
                            <input type="hidden" id="slug" name="slug">

                        </div>
                    </div>

                    {{-- LOCATION --}}
                    <div class="row">
                        <div class="col-md-4">
                            <label>Continent</label>
                            <select name="continent_id" class="form-control mb-3">
                                <option value="">Select Continent</option>
                                @foreach ($continent as $continent)
                                    <option value="{{ $continent->id }}">{{ $continent->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- CATEGORY --}}
                        <div class="col-md-4">
                            <label>Category</label>
                            <select name="category_id" class="form-control mb-3">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                    

                        {{-- COUNTRY --}}
                        <div class="col-md-4">
                            <label>Country</label>
                            <select id="country" name="country_id" class="form-control mb-3">
                                <option value="">Select Country</option>
                                @foreach ($places as $place)
                                    <option value="{{ $place->id }}" data-name="{{ $place->name }}">
                                        {{ $place->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- STATE (Dropdown for India) --}}
                        <div class="col-md-4 mb-3" id="state_select_box">
                            <label>State</label>
                            <select id="state_select" class="form-control mb-3">
                                <option value="">Select State</option>
                            </select>
                        </div>

                        {{-- STATE (Manual Input for Others) --}}
                        <div class="col-md-4 d-none" id="state_input_box">
                            <label>State</label>
                            <input type="text" id="state_input" class="form-control mb-3" placeholder="Enter State">
                        </div>

                        {{-- Hidden field to save state --}}
                        <input type="hidden" name="state" id="state_final">

                    </div>

                    <!-- <label>Destination Region</label>
                        <input type="text" name="destination_region" class="form-control mb-3">

                        <label>Departure City</label>
                        <input type="text" name="departure_city" class="form-control mb-3"> -->

                    {{-- TOUR INFO --}}
                    <div class="row">
                        <div class="col-md-4">
                            <label>Theme</label>
                            <select name="theme_id" class="form-control mb-3">
                                <option value="">Select Theme</option>
                                @foreach ($theme as $theme)
                                    <option value="{{ $theme->id }}">{{ $theme->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Sub Theme</label>
                            <select name="sub_theme_id" class="form-control mb-3">
                                <option value="">Select SubTheme</option>
                                @foreach ($subthemes as $subTheme)
                                    <option value="{{ $subTheme->id }}">{{ $subTheme->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label>Max Persons</label>
                            <input type="number" name="max_persons" class="form-control mb-3">
                        </div>
                    </div>

                    {{-- PRICING --}}
                    <div class="row">
                        <div class="col-md-4">
                            <label>Price</label>
                            <input type="number" name="price" id="price" class="form-control mb-3">
                        </div>
                        <div class="col-md-4">
                            <label>Compare Price</label>
                            <input type="number" name="compare_price" id="compare_price" class="form-control mb-3">
                        </div>
                        <div class="col-md-4">
                            <label>Discount (%)</label>
                            <input type="text" name="discount" id="discount" step="0.01" class="form-control mb-3"
                                readonly>
                        </div>
                    </div>

                    {{-- DURATION --}}
                    <div class="row">
                        <div class="col-md-4">
                            <label>Days</label>
                            <input type="number" name="number_of_days" class="form-control mb-3">
                        </div>
                        <div class="col-md-4">
                            <label>Nights</label>
                            <input type="number" name="number_of_nights" class="form-control mb-3">
                        </div>
                        <div class="col-md-4">
                            <label>Duration</label>
                            <input type="text" name="duration" class="form-control mb-3">
                        </div>
                    </div>

                    {{-- IMAGES --}}
                    <label>Main Image</label>
                    <input type="file" name="main_image" class="form-control mb-3">

                    <label>Gallery Images</label>
                    <input type="file" name="images[]" multiple class="form-control mb-3">

                    {{-- TEXT EDITORS --}}
                    <label>Description</label>
                    <textarea id="description" name="description" class="form-control editor mb-3"></textarea>

                    <label>Highlights</label>
                    <textarea id="highlights" name="highlights" class="form-control editor mb-3"></textarea>

                    <label>Inclusion</label>
                    <textarea id="inclusion" name="inclusion" class="form-control editor mb-3"></textarea>

                    <label>Exclusion</label>
                    <textarea id="exclusion" name="exclusion" class="form-control editor mb-3"></textarea>

                    <label>Policy</label>
                    <textarea id="policy" name="policy" class="form-control editor mb-3"></textarea>

                    <label>Cancellation Policy</label>
                    <textarea id="cancellation_policy" name="cancellation_policy" class="form-control editor mb-3"></textarea>

                    {{-- SEO --}}
                    <label>Meta Title</label>
                    <input type="text" name="meta_title" class="form-control mb-3">

                    <label>Meta Description</label>
                    <textarea name="meta_description" class="form-control mb-3"></textarea>

                    <button class="btn btn-primary mt-3">Create Listing</button>
                </form>
            </div>
        </div>


    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            function calculateDiscount() {
                const price = parseFloat(document.getElementById('price').value);
                const comparePrice = parseFloat(document.getElementById('compare_price').value);

                if (!isNaN(price) && !isNaN(comparePrice) && comparePrice > price) {
                    const discount = ((comparePrice - price) / comparePrice) * 100;
                    document.getElementById('discount').value = discount.toFixed(2);
                } else {
                    document.getElementById('discount').value = '';
                }
            }

            document.getElementById('price').addEventListener('input', calculateDiscount);
            document.getElementById('compare_price').addEventListener('input', calculateDiscount);

        });
    </script>

    <script>
        $(document).ready(function() {

            $('#country').select2({
                placeholder: "Select Country",
                width: '100%'
            });

            $('#state_select').select2({
                placeholder: "Select State",
                width: '100%'
            });

            $('#country').on('change', function() {

                let countryName = $('#country option:selected').data('name');

                // Reset
                $('#state_final').val('');
                $('#state_select').val(null).trigger('change');
                $('#state_input').val('');

                // INDIA CASE
                if (countryName === 'India') {

                    $('#state_select_box').removeClass('d-none');
                    $('#state_input_box').addClass('d-none');

                    $('#state_select').empty()
                        .append('<option>Loading...</option>')
                        .trigger('change');

                    $.ajax({
                        url: "https://countriesnow.space/api/v0.1/countries/states",
                        type: "POST",
                        contentType: "application/json",
                        data: JSON.stringify({
                            country: countryName
                        }),
                        success: function(response) {

                            $('#state_select').empty()
                                .append('<option value="">Select State</option>');

                            if (response.data?.states) {
                                response.data.states.forEach(function(state) {
                                    $('#state_select').append(
                                        `<option value="${state.name}">${state.name}</option>`
                                    );
                                });
                            }

                            $('#state_select').trigger('change');
                        }
                    });

                }
                // OTHER COUNTRIES
                else {

                    $('#state_select_box').addClass('d-none');
                    $('#state_input_box').removeClass('d-none');
                }
            });

            // When selecting state from dropdown (India)
            $('#state_select').on('change', function() {
                $('#state_final').val($(this).val());
            });

            // When typing state manually (Other countries)
            $('#state_input').on('keyup change', function() {
                $('#state_final').val($(this).val());
            });

        });
    </script>
@endpush
