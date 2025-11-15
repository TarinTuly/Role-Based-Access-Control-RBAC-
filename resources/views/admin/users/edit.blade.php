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
            <label class="form-label" for="email">Email  <span>&#x002A;</span> </label>
            <input 
                type="email" 
                 
                                                                                    value="{{ $data->email}}" 
                                                                                    class="form-control @error('email') is-invalid @enderror" 
                id="email" 
                name="email" 
                placeholder="Enter Email"
                required
                
            >
            @error('email')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="password">Password  <span>&#x002A;</span> </label>
            <input 
                type="password" 
                 
                                                                                    value="" 
                                                                                    class="form-control @error('password') is-invalid @enderror" 
                id="password" 
                name="password" 
                placeholder="Enter Password"
                required
                
            >
            @error('password')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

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
            <label class="form-label" for="phone_number">Phone Number  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->phone_number}}" 
                                                                                    class="form-control @error('phone_number') is-invalid @enderror" 
                id="phone_number" 
                name="phone_number" 
                placeholder="Enter Phone Number"
                required
                
            >
            @error('phone_number')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="otp">Otp </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->otp}}" 
                                                                                    class="form-control @error('otp') is-invalid @enderror" 
                id="otp" 
                name="otp" 
                placeholder="Enter Otp"
                
                
            >
            @error('otp')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="timezone_code">Timezone Code </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->timezone_code}}" 
                                                                                    class="form-control @error('timezone_code') is-invalid @enderror" 
                id="timezone_code" 
                name="timezone_code" 
                placeholder="Enter Timezone Code"
                
                
            >
            @error('timezone_code')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="timezone_utc">Timezone Utc </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->timezone_utc}}" 
                                                                                    class="form-control @error('timezone_utc') is-invalid @enderror" 
                id="timezone_utc" 
                name="timezone_utc" 
                placeholder="Enter Timezone Utc"
                
                
            >
            @error('timezone_utc')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="address">Address </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->address}}" 
                                                                                    class="form-control @error('address') is-invalid @enderror" 
                id="address" 
                name="address" 
                placeholder="Enter Address"
                
                
            >
            @error('address')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="area">Area </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->area}}" 
                                                                                    class="form-control @error('area') is-invalid @enderror" 
                id="area" 
                name="area" 
                placeholder="Enter Area"
                
                
            >
            @error('area')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="city">City </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->city}}" 
                                                                                    class="form-control @error('city') is-invalid @enderror" 
                id="city" 
                name="city" 
                placeholder="Enter City"
                
                
            >
            @error('city')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="country">Country </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->country}}" 
                                                                                    class="form-control @error('country') is-invalid @enderror" 
                id="country" 
                name="country" 
                placeholder="Enter Country"
                
                
            >
            @error('country')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="division">Division </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->division}}" 
                                                                                    class="form-control @error('division') is-invalid @enderror" 
                id="division" 
                name="division" 
                placeholder="Enter Division"
                
                
            >
            @error('division')                <div class="invalid-feedback">{{ $message }}</div>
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
            class="form-check-input @error('is_profile_created') is-invalid @enderror" 
            type="checkbox" 
            name="is_profile_created"
            id="is_profile_created"
             
                @if($data->is_profile_created == "1") checked @endif             
                        >
            <label class="form-check-label" for="is_profile_created">Is Profile Created </label>
            @error('is_profile_created')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <div class="form-check form-switch">
            <input 
            class="form-check-input @error('is_information_completed') is-invalid @enderror" 
            type="checkbox" 
            name="is_information_completed"
            id="is_information_completed"
             
                @if($data->is_information_completed == "1") checked @endif             
                        >
            <label class="form-check-label" for="is_information_completed">Is Information Completed </label>
            @error('is_information_completed')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <div class="form-check form-switch">
            <input 
            class="form-check-input @error('is_active') is-invalid @enderror" 
            type="checkbox" 
            name="is_active"
            id="is_active"
             
                @if($data->is_active == "1") checked @endif             
             
            required
                        >
            <label class="form-check-label" for="is_active">Is Active  <span>&#x002A;</span> </label>
            @error('is_active')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <div class="form-check form-switch">
            <input 
            class="form-check-input @error('is_verified') is-invalid @enderror" 
            type="checkbox" 
            name="is_verified"
            id="is_verified"
             
                @if($data->is_verified == "1") checked @endif             
             
            required
                        >
            <label class="form-check-label" for="is_verified">Is Verified  <span>&#x002A;</span> </label>
            @error('is_verified')                <div class="invalid-feedback">{{ $message }}</div>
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
        <label class="form-label" for="usertype">Usertype  <span>&#x002A;</span> </label>
        <select 
            class="form-select search-select @error('usertype') is-invalid @enderror" 
            data-live-search="true"
            id="usertype" 
            name="usertype" 
            required
            
        >
            <option value="">--Choose--</option>
                                                                
                            <option value="admin" @if($data->usertype=="admin") selected @endif >Admin</option>
                            
                            <option value="doctor" @if($data->usertype=="doctor") selected @endif >Doctor</option>
                            
                            <option value="patient" @if($data->usertype=="patient") selected @endif >Patient</option>
                                                                </select>
        @error('usertype')            <div class="invalid-feedback">{{ $message }}</div>
        @enderror        
    </div>

</div>
<div class="col-md-6">

    <div class="form-group">
        <label class="form-label" for="language">Language </label>
        
        <select class="multi-select form-select @error('language') is-invalid @enderror" id="language"
            name="language[]" 
             multiple>
            <option value="">--Select--</option>

            
                
                                    
                        <?php $multi_selected_array=explode(",",$data->language); ?>
                                    
                
                            <option value="english" @if(in_array("english",$multi_selected_array)) selected @endif >English</option>
                            
                            <option value="bangla" @if(in_array("bangla",$multi_selected_array)) selected @endif >Bangla</option>
                            
                            <option value="hindi" @if(in_array("hindi",$multi_selected_array)) selected @endif >Hindi</option>
                            
                            <option value="urdu" @if(in_array("urdu",$multi_selected_array)) selected @endif >Urdu</option>
                            
                            <option value="spanish" @if(in_array("spanish",$multi_selected_array)) selected @endif >Spanish</option>
                            
                            <option value="french" @if(in_array("french",$multi_selected_array)) selected @endif >French</option>
                            
                            <option value="german" @if(in_array("german",$multi_selected_array)) selected @endif >German</option>
                            
                            <option value="chinese" @if(in_array("chinese",$multi_selected_array)) selected @endif >Chinese</option>
                            
                            <option value="japanese" @if(in_array("japanese",$multi_selected_array)) selected @endif >Japanese</option>
                            
            


        </select>

        @error('language')            <div class="invalid-feedback">{{ $message }}</div>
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
