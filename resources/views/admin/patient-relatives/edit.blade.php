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
            <label class="form-label" for="full_name">Full Name  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->full_name}}" 
                                                                                    class="form-control @error('full_name') is-invalid @enderror" 
                id="full_name" 
                name="full_name" 
                placeholder="Enter Full Name"
                required
                
            >
            @error('full_name')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="height">Height </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->height}}" 
                                                                                    class="form-control @error('height') is-invalid @enderror" 
                id="height" 
                name="height" 
                placeholder="Enter Height"
                
                
            >
            @error('height')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="bloodgroup">Bloodgroup </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->bloodgroup}}" 
                                                                                    class="form-control @error('bloodgroup') is-invalid @enderror" 
                id="bloodgroup" 
                name="bloodgroup" 
                placeholder="Enter Bloodgroup"
                
                
            >
            @error('bloodgroup')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="weight">Weight  <span>&#x002A;</span> </label>
            <input 
                type="number" 
                 
                                                                                    value="{{ $data->weight}}" 
                                                                                    class="form-control @error('weight') is-invalid @enderror" 
                id="weight" 
                name="weight" 
                placeholder="Enter Weight"
                required
                
            >
            @error('weight')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
    <div class="form-group">
        <label class="form-label" for="dob">Dob </label>
        <input 
        type="date" 
        class="form-control flatpickr @error('dob') is-invalid @enderror" 
        id="dob" 
        name="dob"
        placeholder="Select Date"
                value="{{$data->dob}}"
                
        >
        @error('dob')            <div class="invalid-feedback">{{ $message }}</div>
        @enderror    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <div class="form-check form-switch">
            <input 
            class="form-check-input @error('is_under_doctor_care') is-invalid @enderror" 
            type="checkbox" 
            name="is_under_doctor_care"
            id="is_under_doctor_care"
             
                @if($data->is_under_doctor_care == "1") checked @endif             
                        >
            <label class="form-check-label" for="is_under_doctor_care">Is Under Doctor Care </label>
            @error('is_under_doctor_care')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>
</div>
<div class="col-md-6">

    <div class="form-group">
        <label class="form-label" for="gender">Gender </label>
        <select 
            class="form-select search-select @error('gender') is-invalid @enderror" 
            data-live-search="true"
            id="gender" 
            name="gender" 
            
            
        >
            <option value="">--Choose--</option>
                                                                
                            <option value="male" @if($data->gender=="male") selected @endif >Male</option>
                            
                            <option value="female" @if($data->gender=="female") selected @endif >Female</option>
                                                                </select>
        @error('gender')            <div class="invalid-feedback">{{ $message }}</div>
        @enderror        
    </div>

</div>
<div class="col-md-6">

    <div class="form-group">
        <label class="form-label" for="patient_id">Patient  <span>&#x002A;</span> </label>
        <select 
            class="form-select search-select @error('patient_id') is-invalid @enderror" 
            data-live-search="true"
            id="patient_id" 
            name="patient_id" 
            required
            
        >
            <option value="">--Choose--</option>
                            @foreach(activeModelData('App\Models\Patient') as $row)                                    
                    <option value="{{$row->id}}" @if($data->patient_id==$row->id) selected @endif >{{$row->name}}</option>
                                                    @endforeach                    </select>
        @error('patient_id')            <div class="invalid-feedback">{{ $message }}</div>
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
