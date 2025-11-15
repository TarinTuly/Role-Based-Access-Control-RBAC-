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
        <label class="form-label" for="doctor_id">Doctor  <span>&#x002A;</span> </label>
        <select 
            class="form-select search-select @error('doctor_id') is-invalid @enderror" 
            data-live-search="true"
            id="doctor_id" 
            name="doctor_id" 
            required
            
        >
            <option value="">--Choose--</option>
                            @foreach(activeModelData('App\Models\Doctor') as $row)                                    
                    <option value="{{$row->id}}" @if($data->doctor_id==$row->id) selected @endif >{{$row->name}}</option>
                                                    @endforeach                    </select>
        @error('doctor_id')            <div class="invalid-feedback">{{ $message }}</div>
        @enderror        
    </div>

</div>
<div class="col-md-6">
    <div class="form-group">
        <div class="form-check form-switch">
            <input 
            class="form-check-input @error('is_personal_profile_created') is-invalid @enderror" 
            type="checkbox" 
            name="is_personal_profile_created"
            id="is_personal_profile_created"
             
                @if($data->is_personal_profile_created == "1") checked @endif             
             
            required
                        >
            <label class="form-check-label" for="is_personal_profile_created">Is Personal Profile Created  <span>&#x002A;</span> </label>
            @error('is_personal_profile_created')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <div class="form-check form-switch">
            <input 
            class="form-check-input @error('is_professional_profile_created') is-invalid @enderror" 
            type="checkbox" 
            name="is_professional_profile_created"
            id="is_professional_profile_created"
             
                @if($data->is_professional_profile_created == "1") checked @endif             
             
            required
                        >
            <label class="form-check-label" for="is_professional_profile_created">Is Professional Profile Created  <span>&#x002A;</span> </label>
            @error('is_professional_profile_created')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <div class="form-check form-switch">
            <input 
            class="form-check-input @error('is_availability_details_completed') is-invalid @enderror" 
            type="checkbox" 
            name="is_availability_details_completed"
            id="is_availability_details_completed"
             
                @if($data->is_availability_details_completed == "1") checked @endif             
             
            required
                        >
            <label class="form-check-label" for="is_availability_details_completed">Is Availability Details Completed  <span>&#x002A;</span> </label>
            @error('is_availability_details_completed')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <div class="form-check form-switch">
            <input 
            class="form-check-input @error('is_bank_details_completed') is-invalid @enderror" 
            type="checkbox" 
            name="is_bank_details_completed"
            id="is_bank_details_completed"
             
                @if($data->is_bank_details_completed == "1") checked @endif             
             
            required
                        >
            <label class="form-check-label" for="is_bank_details_completed">Is Bank Details Completed  <span>&#x002A;</span> </label>
            @error('is_bank_details_completed')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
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
