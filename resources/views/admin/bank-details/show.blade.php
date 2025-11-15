@extends('admin.layouts.master')

@section('title')
    {{$page_title}}
@endsection

@section('container')
        <div class="row">
            <div class="col-lg-12">
                <div class="trk-card">
                    <div class="trk-card__header d-flex justify-content-between">
                        <div class="trk-card__title">
                            <h5>{{$info->title}}</h5>
                        </div>
                        <div class="float-right">
                            @can('bank-detail-update')
                                <a href="{{ route($info->first_button_route,$id)}}" class="btn btn-primary">
                                    <i class="flaticon2-add"></i>
                                    {{$info->first_button_title}}
                                </a>
                            @endcan
                            <a href="{{ route($info->second_button_route) }}" class="btn btn-warning">
                                <i class="flaticon2-add"></i>
                                {{ $info->second_button_title }}
                            </a>
                        </div>
                    </div>
                    <div class="trk-card__body">
                        <div class="trk-card__body-text">
                            <ul class="crud-view mt-4">
                                <li class="crud-view__item">
    <span class="crud-view__item-title">Bank Name:</span>
    <span class="crud-view__item-content">{{ $data->bank_name}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Mobile Account:</span>
    <span class="crud-view__item-content">{{ $data->mobile_account}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Account Holder Name:</span>
    <span class="crud-view__item-content">{{ $data->account_holder_name}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Address:</span>
    <span class="crud-view__item-content">{{ $data->address}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Branch:</span>
    <span class="crud-view__item-content">{{ $data->branch}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Swift Code:</span>
    <span class="crud-view__item-content">{{ $data->swift_code}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Name:</span>
    <span class="crud-view__item-content">{{ $data->name}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Account Number:</span>
    <span class="crud-view__item-content">{{ $data->account_number}}</span>
</li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
