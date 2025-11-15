{{-- Extends layout --}}
@extends('admin.layouts.master')

@section('title')
{{ $info->title }}
@endsection

{{-- Content --}}
@section('container')
    <div class="row">
        <div class="col-lg-12">
            <div class="trk-card">
                <div class="trk-card__wrapper">
                    {{-- Card Header Start --}}
                    <div class=" trk-table__header d-flex justify-content-between">
                        <div class="trk-table__title">
                            <h5>{{ $info->title }}</h5>
                        </div>
                        <div class="float-right">
                            <a href="{{ route($info->first_button_route) }}" class="btn btn-primary">

                                <i class="flaticon2-add"></i>

                                {{ $info->first_button_title }}
                            </a>
                            <a href="{{ route($info->second_button_route) }}" class="btn btn-warning">

                                <i class="flaticon2-add"></i>

                                {{ $info->second_button_title }}
                            </a>
                        </div>
                    </div>
                    {{-- Card Header End --}}

                    {{-- Card Body Start --}}
                    <div class="trk-card__body">
                        <form class="form" action="{{ route($info->form_route, $id) }}" method="post" enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                            <div class="row g-4">

                                    <div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="generic_name">Generic Name  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->generic_name}}" 
                                                                                    class="form-control @error('generic_name') is-invalid @enderror" 
                id="generic_name" 
                name="generic_name" 
                placeholder="Enter Generic Name"
                required
                
            >
            @error('generic_name')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="brand_name">Brand Name  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->brand_name}}" 
                                                                                    class="form-control @error('brand_name') is-invalid @enderror" 
                id="brand_name" 
                name="brand_name" 
                placeholder="Enter Brand Name"
                required
                
            >
            @error('brand_name')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="dose_frequency">Dose Frequency  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->dose_frequency}}" 
                                                                                    class="form-control @error('dose_frequency') is-invalid @enderror" 
                id="dose_frequency" 
                name="dose_frequency" 
                placeholder="Enter Dose Frequency"
                required
                
            >
            @error('dose_frequency')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="dose_duration">Dose Duration  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->dose_duration}}" 
                                                                                    class="form-control @error('dose_duration') is-invalid @enderror" 
                id="dose_duration" 
                name="dose_duration" 
                placeholder="Enter Dose Duration"
                required
                
            >
            @error('dose_duration')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="instruction">Instruction  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->instruction}}" 
                                                                                    class="form-control @error('instruction') is-invalid @enderror" 
                id="instruction" 
                name="instruction" 
                placeholder="Enter Instruction"
                required
                
            >
            @error('instruction')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">

    <div class="form-group">
        <label class="form-label" for="duration_unit">Duration Unit  <span>&#x002A;</span> </label>
        <select 
            class="form-select search-select @error('duration_unit') is-invalid @enderror" 
            data-live-search="true"
            id="duration_unit" 
            name="duration_unit" 
            required
            
        >
            <option value="">--Choose--</option>
                                                                
                            <option value="days" @if($data->duration_unit=="days") selected @endif >Days</option>
                            
                            <option value="months" @if($data->duration_unit=="months") selected @endif >Months</option>
                            
                            <option value="years" @if($data->duration_unit=="years") selected @endif >Years</option>
                            
                            <option value="once" @if($data->duration_unit=="once") selected @endif >Once</option>
                                                                </select>
        @error('duration_unit')            <div class="invalid-feedback">{{ $message }}</div>
        @enderror        
    </div>

</div>


                            </div>
                            <div class="row">
                                <div class="col-lg-10">
                                    <button type="submit" class="btn btn-primary mt-4">{{ __('button.update') }}</button>
                                    <button type="reset" class="btn btn-danger mt-4">{{ __('button.reset') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    {{-- Card Body End --}}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')

    @parent

@endsection

@section('js')

    @parent

    
        {{--SCRIPT--}}'
        
@endsection
