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
                            @can('patient-relative-update')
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
    <span class="crud-view__item-title">Full Name:</span>
    <span class="crud-view__item-content">{{ $data->full_name}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Height:</span>
    <span class="crud-view__item-content">{{ $data->height}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Bloodgroup:</span>
    <span class="crud-view__item-content">{{ $data->bloodgroup}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Weight:</span>
    <span class="crud-view__item-content">{{ $data->weight}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Dob:</span>
    <span class="crud-view__item-content">{{ date('d M Y',strtotime($data->dob))}}</span>
</li>

<li class="crud-view__item">
    <span class="crud-view__item-title">Is Under Doctor Care:</span>
    <span class="crud-view__item-content">{{ $data->is_under_doctor_care}}</span>
</li>

<li class="crud-view__item">
    <span class="crud-view__item-title">Gender:</span>
    <span class="crud-view__item-content">
                    {{ $data->gender}}            </span>
</li><li class="crud-view__item">
    <span class="crud-view__item-title">Patient:</span>
    <span class="crud-view__item-content">
                                        
                {{$data->patient?->name}}            
                
            </span>
</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
