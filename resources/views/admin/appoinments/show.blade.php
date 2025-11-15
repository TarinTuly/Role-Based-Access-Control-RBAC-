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
                            @can('appoinment-update')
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
    <span class="crud-view__item-title">Doctor:</span>
    <span class="crud-view__item-content">
                                        
                {{$data->doctor?->title}}            
                
            </span>
</li><li class="crud-view__item">
    <span class="crud-view__item-title">Patient:</span>
    <span class="crud-view__item-content">
                                        
                {{$data->patient?->user_id}}            
                
            </span>
</li><li class="crud-view__item">
    <span class="crud-view__item-title">Slot:</span>
    <span class="crud-view__item-content">
                                        
                {{$data->slot?->doctor_id}}            
                
            </span>
</li><li class="crud-view__item">
    <span class="crud-view__item-title">Status:</span>
    <span class="crud-view__item-content">
                    {{ $data->status}}            </span>
</li><li class="crud-view__item">
    <span class="crud-view__item-title">Is Prescription Written:</span>
    <span class="crud-view__item-content">{{ $data->is_prescription_written}}</span>
</li>


                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
