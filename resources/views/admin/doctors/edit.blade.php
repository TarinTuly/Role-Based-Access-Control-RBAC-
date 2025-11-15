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
            <label class="form-label" for="title">Title  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->title}}" 
                                                                                    class="form-control @error('title') is-invalid @enderror" 
                id="title" 
                name="title" 
                placeholder="Enter Title"
                required
                
            >
            @error('title')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="degree">Degree  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->degree}}" 
                                                                                    class="form-control @error('degree') is-invalid @enderror" 
                id="degree" 
                name="degree" 
                placeholder="Enter Degree"
                required
                
            >
            @error('degree')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="institute">Institute  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->institute}}" 
                                                                                    class="form-control @error('institute') is-invalid @enderror" 
                id="institute" 
                name="institute" 
                placeholder="Enter Institute"
                required
                
            >
            @error('institute')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="medical_field">Medical Field  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->medical_field}}" 
                                                                                    class="form-control @error('medical_field') is-invalid @enderror" 
                id="medical_field" 
                name="medical_field" 
                placeholder="Enter Medical Field"
                required
                
            >
            @error('medical_field')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="chamber_address">Chamber Address  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->chamber_address}}" 
                                                                                    class="form-control @error('chamber_address') is-invalid @enderror" 
                id="chamber_address" 
                name="chamber_address" 
                placeholder="Enter Chamber Address"
                required
                
            >
            @error('chamber_address')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="experience_year">Experience Year  <span>&#x002A;</span> </label>
            <input 
                type="number" 
                 
                                                                                    value="{{ $data->experience_year}}" 
                                                                                    class="form-control @error('experience_year') is-invalid @enderror" 
                id="experience_year" 
                name="experience_year" 
                placeholder="Enter Experience Year"
                required
                
            >
            @error('experience_year')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="consultation_fee">Consultation Fee  <span>&#x002A;</span> </label>
            <input 
                type="number" 
                 
                                                                                    value="{{ $data->consultation_fee}}" 
                                                                                    class="form-control @error('consultation_fee') is-invalid @enderror" 
                id="consultation_fee" 
                name="consultation_fee" 
                placeholder="Enter Consultation Fee"
                required
                
            >
            @error('consultation_fee')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="followup_fee">Followup Fee  <span>&#x002A;</span> </label>
            <input 
                type="number" 
                 
                                                                                    value="{{ $data->followup_fee}}" 
                                                                                    class="form-control @error('followup_fee') is-invalid @enderror" 
                id="followup_fee" 
                name="followup_fee" 
                placeholder="Enter Followup Fee"
                required
                
            >
            @error('followup_fee')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
    <div class="form-group">
        <div class="form-check form-switch">
            <input 
            class="form-check-input @error('is_24_7') is-invalid @enderror" 
            type="checkbox" 
            name="is_24_7"
            id="is_24_7"
             
                @if($data->is_24_7 == "1") checked @endif             
             
            required
                        >
            <label class="form-check-label" for="is_24_7">Is 24 7  <span>&#x002A;</span> </label>
            @error('is_24_7')                <div class="invalid-feedback">{{ $message }}</div>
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
        <label class="form-label" for="user_id">User  <span>&#x002A;</span> </label>
        <select 
            class="form-select search-select @error('user_id') is-invalid @enderror" 
            data-live-search="true"
            id="user_id" 
            name="user_id" 
            required
            
        >
            <option value="">--Choose--</option>
                            @foreach(activeModelData('App\Models\User') as $row)                                    
                    <option value="{{$row->id}}" @if($data->user_id==$row->id) selected @endif >{{$row->name}}</option>
                                                    @endforeach                    </select>
        @error('user_id')            <div class="invalid-feedback">{{ $message }}</div>
        @enderror        
    </div>

</div>
<div class="col-md-12">

    <div class="form-group">
        
        <label class="form-label" for="about">About  <span>&#x002A;</span> </label>
        {!!renderCKEditorHtml('about',1,$data->about)!!}        @error('about')            <div class="invalid-feedback">{{ $message }}</div>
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

    
        {!!renderCKEditorScript('about')!!}
        
        {{--SCRIPT--}}'
        
@endsection
