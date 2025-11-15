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
            <label class="form-label" for="bank_name">Bank Name  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->bank_name}}" 
                                                                                    class="form-control @error('bank_name') is-invalid @enderror" 
                id="bank_name" 
                name="bank_name" 
                placeholder="Enter Bank Name"
                required
                
            >
            @error('bank_name')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="mobile_account">Mobile Account </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->mobile_account}}" 
                                                                                    class="form-control @error('mobile_account') is-invalid @enderror" 
                id="mobile_account" 
                name="mobile_account" 
                placeholder="Enter Mobile Account"
                
                
            >
            @error('mobile_account')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="account_holder_name">Account Holder Name  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->account_holder_name}}" 
                                                                                    class="form-control @error('account_holder_name') is-invalid @enderror" 
                id="account_holder_name" 
                name="account_holder_name" 
                placeholder="Enter Account Holder Name"
                required
                
            >
            @error('account_holder_name')                <div class="invalid-feedback">{{ $message }}</div>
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
            <label class="form-label" for="branch">Branch </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->branch}}" 
                                                                                    class="form-control @error('branch') is-invalid @enderror" 
                id="branch" 
                name="branch" 
                placeholder="Enter Branch"
                
                
            >
            @error('branch')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="swift_code">Swift Code </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->swift_code}}" 
                                                                                    class="form-control @error('swift_code') is-invalid @enderror" 
                id="swift_code" 
                name="swift_code" 
                placeholder="Enter Swift Code"
                
                
            >
            @error('swift_code')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="name">Name  <span>&#x002A;</span> </label>
            <input 
                type="text" 
                 
                                                                                    value="{{ $data->name}}" 
                                                                                    class="form-control @error('name') is-invalid @enderror" 
                id="name" 
                name="name" 
                placeholder="Enter Name"
                required
                
            >
            @error('name')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
    </div>

<div class="col-md-6">
            <div class="form-group">
            <label class="form-label" for="account_number">Account Number  <span>&#x002A;</span> </label>
            <input 
                type="number" 
                 
                                                                                    value="{{ $data->account_number}}" 
                                                                                    class="form-control @error('account_number') is-invalid @enderror" 
                id="account_number" 
                name="account_number" 
                placeholder="Enter Account Number"
                required
                
            >
            @error('account_number')                <div class="invalid-feedback">{{ $message }}</div>
            @enderror        </div>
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
