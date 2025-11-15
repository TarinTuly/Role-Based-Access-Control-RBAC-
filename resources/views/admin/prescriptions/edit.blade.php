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
            <label class="form-label" for="advice">Advice  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->advice}}" 
                                                                                    class="form-control @error('advice') is-invalid @enderror" 
                id="advice" 
                name="advice" 
                placeholder="Enter Advice"
                required
                
            >
            @error('advice')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="investigation">Investigation </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->investigation}}" 
                                                                                    class="form-control @error('investigation') is-invalid @enderror" 
                id="investigation" 
                name="investigation" 
                placeholder="Enter Investigation"
                
                
            >
            @error('investigation')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
    <div class="form-group">
        <div class="form-check form-switch">
            <input 
            class="form-check-input @error('need_follow_up_consultation') is-invalid @enderror" 
            type="checkbox" 
            name="need_follow_up_consultation"
            id="need_follow_up_consultation"
             
                @if($data->need_follow_up_consultation == "1") checked @endif             
             
            required
                        >
            <label class="form-check-label" for="need_follow_up_consultation">Need Follow Up Consultation  <span>&#x002A;</span> </label>
            @error('need_follow_up_consultation')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>
</div>
<div class="col-md-6">

    <div class="form-group">
        <label class="form-label" for="appointment_id">Appointment  <span>&#x002A;</span> </label>
        <select 
            class="form-select search-select @error('appointment_id') is-invalid @enderror" 
            data-live-search="true"
            id="appointment_id" 
            name="appointment_id" 
            required
            
        >
            <option value="">--Choose--</option>
                            @foreach(activeModelData('App\Models\Appointment') as $row)                                    
                    <option value="{{$row->id}}" @if($data->appointment_id==$row->id) selected @endif >{{$row->id}}</option>
                                                    @endforeach                    </select>
        @error('appointment_id')            <div class="invalid-feedback">{{ $message }}</div>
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
