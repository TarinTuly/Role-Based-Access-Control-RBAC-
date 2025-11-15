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
                    <option value="{{$row->id}}" @if($data->doctor_id==$row->id) selected @endif >{{$row->title}}</option>
                                                    @endforeach                    </select>
        @error('doctor_id')            <div class="invalid-feedback">{{ $message }}</div>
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
                    <option value="{{$row->id}}" @if($data->patient_id==$row->id) selected @endif >{{$row->user_id}}</option>
                                                    @endforeach                    </select>
        @error('patient_id')            <div class="invalid-feedback">{{ $message }}</div>
        @enderror        
    </div>

</div>
<div class="col-md-6">

    <div class="form-group">
        <label class="form-label" for="slot_id">Slot  <span>&#x002A;</span> </label>
        <select 
            class="form-select search-select @error('slot_id') is-invalid @enderror" 
            data-live-search="true"
            id="slot_id" 
            name="slot_id" 
            required
            
        >
            <option value="">--Choose--</option>
                            @foreach(activeModelData('App\Models\Slot') as $row)                                    
                    <option value="{{$row->id}}" @if($data->slot_id==$row->id) selected @endif >{{$row->doctor_id}}</option>
                                                    @endforeach                    </select>
        @error('slot_id')            <div class="invalid-feedback">{{ $message }}</div>
        @enderror        
    </div>

</div>
<div class="col-md-6">

    <div class="form-group">
        <label class="form-label" for="status">Status  <span>&#x002A;</span> </label>
        <select 
            class="form-select search-select @error('status') is-invalid @enderror" 
            data-live-search="true"
            id="status" 
            name="status" 
            required
            
        >
            <option value="">--Choose--</option>
                                                                
                            <option value="active" @if($data->status=="active") selected @endif >Active</option>
                            
                            <option value="awaiting" @if($data->status=="awaiting") selected @endif >Awaiting</option>
                            
                            <option value="accepted" @if($data->status=="accepted") selected @endif >Accepted</option>
                            
                            <option value="canceled" @if($data->status=="canceled") selected @endif >Canceled</option>
                                                                </select>
        @error('status')            <div class="invalid-feedback">{{ $message }}</div>
        @enderror        
    </div>

</div>
<div class="col-md-6">
    <div class="form-group">
        <div class="form-check form-switch">
            <input 
            class="form-check-input @error('is_prescription_written') is-invalid @enderror" 
            type="checkbox" 
            name="is_prescription_written"
            id="is_prescription_written"
             
                @if($data->is_prescription_written == "1") checked @endif             
                        >
            <label class="form-check-label" for="is_prescription_written">Is Prescription Written </label>
            @error('is_prescription_written')                <div class="invalid-feedback">{{ $message }}</div>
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
