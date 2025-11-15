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
                            @can('medicine-update')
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
    <span class="crud-view__item-title">Generic Name:</span>
    <span class="crud-view__item-content">{{ $data->generic_name}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Brand Name:</span>
    <span class="crud-view__item-content">{{ $data->brand_name}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Dose Frequency:</span>
    <span class="crud-view__item-content">{{ $data->dose_frequency}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Dose Duration:</span>
    <span class="crud-view__item-content">{{ $data->dose_duration}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Instruction:</span>
    <span class="crud-view__item-content">{{ $data->instruction}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Duration Unit:</span>
    <span class="crud-view__item-content">
                    {{ $data->duration_unit}}            </span>
</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
