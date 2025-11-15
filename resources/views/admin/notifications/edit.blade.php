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
            <label class="form-label" for="body">Body  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->body}}" 
                                                                                    class="form-control @error('body') is-invalid @enderror" 
                id="body" 
                name="body" 
                placeholder="Enter Body"
                required
                
            >
            @error('body')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">

    <div class="form-group">
        <label class="form-label" for="type">Type  <span>&#x002A;</span> </label>
        <select 
            class="form-select search-select @error('type') is-invalid @enderror" 
            data-live-search="true"
            id="type" 
            name="type" 
            required
            
        >
            <option value="">--Choose--</option>
                                                                
                            <option value="appointment_request" @if($data->type=="appointment_request") selected @endif >Appointment_Request</option>
                            
                            <option value="video_call" @if($data->type=="video_call") selected @endif >Video_Call</option>
                            
                            <option value="prescription" @if($data->type=="prescription") selected @endif >Prescription</option>
                                                                </select>
        @error('type')            <div class="invalid-feedback">{{ $message }}</div>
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
